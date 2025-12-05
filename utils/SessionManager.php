<?php

/**
 * SessionManager - Gestión completa de sesiones en Redis
 * 
 * Maneja:
 * - Creación de sesiones con tokens seguros
 * - Validación de tokens
 * - Detección de sesiones duplicadas
 * - Renovación automática de TTL
 * - Logout y limpieza
 * 
 * @author Sistema de Seguridad
 * @version 1.0
 * @date 2025-11-21
 */

require_once __DIR__ . '/RedisConnection.php';
require_once __DIR__ . '/SecurityLogger.php';
require_once __DIR__ . '/../common/config.php';

class SessionManager 
{
    private $redis;
    private $logger;
    private $sessionTimeout;
    private $allowMultiple;
    
    /**
     * Constructor
     * 
     * @param object $redis Instancia de Redis (Predis Client)
     * @param SecurityLogger $logger Logger de seguridad
     */
    public function __construct($redis = null, $logger = null) 
    {
        $this->redis = $redis ?? RedisConnection::getInstance();
        $this->logger = $logger ?? new SecurityLogger();
        $this->sessionTimeout = SESSION_TIMEOUT_SECONDS ?? 1800; // 30 minutos
        $this->allowMultiple = SESSION_ALLOW_MULTIPLE ?? false;
    }
    
    /**
     * Generar token seguro
     * 
     * @param int $length Longitud en bytes (32 = 64 caracteres hex)
     * @return string Token hexadecimal
     */
    public function generateToken($length = 32) 
    {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Crear nueva sesión en Redis
     * 
     * @param int $userId ID del usuario
     * @param array $userData Datos del usuario (email, rol, permisos, etc)
     * @param string $ipAddress IP del cliente
     * @param bool $forceLogout Si true, cierra sesión anterior
     * @return array ['success' => bool, 'token' => string, 'reason' => string]
     */
    public function createSession($userId, $userData, $ipAddress = null, $forceLogout = false) 
    {
        $ipAddress = $ipAddress ?? ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        
        // Si Redis no está disponible, usar PHP sessions tradicionales
        if (!$this->redis) {
            error_log("SessionManager: Redis no disponible, usando PHP sessions como fallback");
            
            // Generar token para compatibilidad
            $token = $this->generateToken(32);
            
            // Guardar en PHP session (ya está iniciada en index.php)
            $_SESSION['session_token_fallback'] = $token;
            $_SESSION['redis_disabled'] = true;
            
            return [
                'success' => true,
                'token' => $token,
                'message' => 'Sesión creada (PHP sessions)',
                'fallback' => true
            ];
        }
        
        try {
            // Verificar si ya tiene sesión activa
            if (!$this->allowMultiple && $this->hasActiveSession($userId)) {
                $existingSession = $this->getActiveSessionInfo($userId);
                
                if (!$forceLogout) {
                    // Log del conflicto
                    $this->logger->logSessionConflict(
                        $userId,
                        $userData['email'] ?? '',
                        $existingSession
                    );
                    
                    return [
                        'success' => false,
                        'reason' => 'session_exists',
                        'message' => 'Ya existe una sesión activa',
                        'existing_session' => $existingSession
                    ];
                } else {
                    // Forzar cierre de sesión anterior
                    $this->destroySession($userId);
                    
                    // Log del cierre forzado
                    $this->logger->logSessionForcedLogout(
                        $userId,
                        $userData['email'] ?? '',
                        'new_token_pending',
                        $existingSession
                    );
                }
            }
            
            // Generar token único
            $token = $this->generateToken(32);
            
            // Preparar datos de sesión
            $sessionData = [
                'session_token' => $token,
                'user_id' => $userId,
                'email' => $userData['email'] ?? '',
                'nombre' => $userData['nombre'] ?? '',
                'idRol' => $userData['idRol'] ?? '',
                'rol' => $userData['rol'] ?? '',
                'foto' => $userData['foto'] ?? '',
                'ip_address' => $ipAddress,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
                'created' => time(),
                'last_activity' => time()
            ];
            
            // Guardar en Redis: session:user:{userId}
            $this->redis->hmset("session:user:{$userId}", $sessionData);
            $this->redis->expire("session:user:{$userId}", $this->sessionTimeout);
            
            // Índice inverso: session:token:{token} -> userId
            $this->redis->set("session:token:{$token}", $userId);
            $this->redis->expire("session:token:{$token}", $this->sessionTimeout);
            
            return [
                'success' => true,
                'token' => $token,
                'message' => 'Sesión creada exitosamente'
            ];
            
        } catch (Exception $e) {
            error_log("SessionManager::createSession Error: " . $e->getMessage());
            
            // Fallback a PHP sessions
            $token = $this->generateToken(32);
            $_SESSION['session_token_fallback'] = $token;
            $_SESSION['redis_error'] = true;
            
            return [
                'success' => true,
                'token' => $token,
                'reason' => 'redis_error_fallback',
                'message' => 'Sesión creada (fallback debido a error Redis)',
                'fallback' => true
            ];
        }
    }
    
    /**
     * Verificar si un usuario tiene sesión activa
     * 
     * @param int $userId ID del usuario
     * @return bool True si tiene sesión activa
     */
    public function hasActiveSession($userId) 
    {
        if (!$this->redis) return false;
        
        return (bool) $this->redis->exists("session:user:{$userId}");
    }
    
    /**
     * Obtener información de la sesión activa de un usuario
     * 
     * @param int $userId ID del usuario
     * @return array|null Datos de la sesión o null
     */
    public function getActiveSessionInfo($userId) 
    {
        if (!$this->redis || !$this->hasActiveSession($userId)) {
            return null;
        }
        
        try {
            $data = $this->redis->hgetall("session:user:{$userId}");
            return $data ?: null;
        } catch (Exception $e) {
            error_log("SessionManager::getActiveSessionInfo Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Validar token de sesión
     * 
     * @param string $token Token a validar
     * @return array ['valid' => bool, 'userId' => int|null, 'data' => array|null]
     */
    public function validateToken($token, $expectedUserId = null) 
    {
        if (!$this->redis) {
            return ['valid' => false, 'userId' => null, 'data' => null, 'reason' => 'redis_unavailable'];
        }
        
        try {
            // Buscar userId por token
            $userId = $this->redis->get("session:token:{$token}");
            
            if (!$userId) {
                // Token no existe o expiró
                $this->logger->logSessionInvalid($token, 'Token not found in Redis');
                return ['valid' => false, 'userId' => null, 'data' => null, 'reason' => 'token_not_found'];
            }
            
            // Verificar que el userId coincida si se proporcionó
            if ($expectedUserId !== null && (int)$userId !== (int)$expectedUserId) {
                $this->logger->logSessionInvalid($token, 'User ID mismatch');
                return ['valid' => false, 'userId' => null, 'data' => null, 'reason' => 'user_id_mismatch'];
            }
            
            // Obtener datos de sesión
            $sessionData = $this->redis->hgetall("session:user:{$userId}");
            
            if (!$sessionData || empty($sessionData)) {
                $this->logger->logSessionInvalid($token, 'Session data not found');
                return ['valid' => false, 'userId' => null, 'data' => null, 'reason' => 'session_data_not_found'];
            }
            
            // Verificar que el token coincida
            if (($sessionData['session_token'] ?? '') !== $token) {
                $this->logger->logSessionInvalid($token, 'Token mismatch');
                return ['valid' => false, 'userId' => null, 'data' => null, 'reason' => 'token_mismatch'];
            }
            
            return [
                'valid' => true,
                'userId' => (int) $userId,
                'data' => $sessionData
            ];
            
        } catch (Exception $e) {
            error_log("SessionManager::validateToken Error: " . $e->getMessage());
            return ['valid' => false, 'userId' => null, 'data' => null, 'reason' => 'exception'];
        }
    }
    
    /**
     * Actualizar última actividad y renovar TTL
     * 
     * @param int $userId ID del usuario
     * @return bool True si se actualizó correctamente
     */
    public function updateActivity($userId) 
    {
        if (!$this->redis || !$this->hasActiveSession($userId)) {
            return false;
        }
        
        try {
            // Actualizar timestamp de última actividad
            $this->redis->hset("session:user:{$userId}", 'last_activity', time());
            
            // Renovar TTL (sliding window)
            $this->redis->expire("session:user:{$userId}", $this->sessionTimeout);
            
            // Renovar TTL del índice token también
            $token = $this->redis->hget("session:user:{$userId}", 'session_token');
            if ($token) {
                $this->redis->expire("session:token:{$token}", $this->sessionTimeout);
            }
            
            return true;
            
        } catch (Exception $e) {
            error_log("SessionManager::updateActivity Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Renovar actividad (alias de updateActivity)
     * 
     * @param int $userId ID del usuario
     * @return bool True si se renovó correctamente
     */
    public function renewActivity($userId) 
    {
        return $this->updateActivity($userId);
    }
    
    /**
     * Forzar cierre de sesión anterior y crear nueva
     * 
     * @param int $userId ID del usuario
     * @param array $userData Datos del nuevo login
     * @return array Resultado de createSession
     */
    public function forceLogoutPrevious($userId, $userData) 
    {
        if (!$this->redis) {
            return ['success' => false, 'message' => 'Redis no disponible'];
        }
        
        try {
            // Obtener datos de sesión anterior
            $oldSessionData = $this->getActiveSessionInfo($userId);
            $oldToken = $oldSessionData['session_token'] ?? null;
            
            // Eliminar sesión anterior
            if ($oldToken) {
                $this->redis->del("session:token:{$oldToken}");
            }
            $this->redis->del("session:user:{$userId}");
            
            // Crear nueva sesión
            $result = $this->createSession($userId, $userData);
            
            // Log del forzado
            if ($result['success'] && $oldSessionData) {
                $this->logger->logSessionForcedLogout(
                    $userId,
                    $userData['email'] ?? '',
                    $result['token'],
                    $oldSessionData
                );
            }
            
            return $result;
            
        } catch (Exception $e) {
            error_log("SessionManager::forceLogoutPrevious Error: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
    
    /**
     * Destruir sesión (logout)
     * 
     * @param int $userId ID del usuario
     * @param string $token Token de sesión
     * @param bool $logEvent Si debe registrar en log (default true)
     * @return bool True si se eliminó correctamente
     */
    public function destroySession($userId, $token = null, $logEvent = true) 
    {
        if (!$this->redis) return false;
        
        try {
            // Obtener datos antes de eliminar (para log)
            $sessionData = null;
            $sessionDuration = 0;
            
            if ($logEvent && $this->hasActiveSession($userId)) {
                $sessionData = $this->redis->hgetall("session:user:{$userId}");
                
                // Usar 'created' en lugar de 'login_time'
                if (isset($sessionData['created'])) {
                    $sessionDuration = time() - (int)$sessionData['created'];
                }
            }
            
            // Si no se proporcionó token, obtenerlo de Redis
            if (!$token && $this->hasActiveSession($userId)) {
                $token = $this->redis->hget("session:user:{$userId}", 'session_token');
            }
            
            // Eliminar de Redis
            if ($token) {
                $this->redis->del("session:token:{$token}");
            }
            $this->redis->del("session:user:{$userId}");
            
            // Log del logout
            if ($logEvent && $sessionData) {
                $this->logger->logSessionDestroyed(
                    $userId,
                    $sessionData['email'] ?? '',
                    $sessionDuration,
                    $token ?? ''
                );
            }
            
            return true;
            
        } catch (Exception $e) {
            error_log("SessionManager::destroySession Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtener todas las sesiones activas (para panel admin)
     * 
     * @return array Lista de sesiones activas
     */
    public function getAllActiveSessions() 
    {
        if (!$this->redis) return [];
        
        try {
            $sessions = [];
            $keys = $this->redis->keys("session:user:*");
            
            foreach ($keys as $key) {
                $userId = str_replace('session:user:', '', $key);
                $data = $this->redis->hgetall($key);
                
                if ($data) {
                    $data['user_id'] = $userId;
                    $data['ttl'] = $this->redis->ttl($key);
                    $sessions[] = $data;
                }
            }
            
            return $sessions;
            
        } catch (Exception $e) {
            error_log("SessionManager::getAllActiveSessions Error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Forzar logout por administrador
     * 
     * @param int $userId ID del usuario a desloguear
     * @param int $adminId ID del admin que fuerza el logout
     * @return bool True si se eliminó correctamente
     */
    public function forceLogoutByAdmin($userId, $adminId) 
    {
        if (!$this->redis || !$this->hasActiveSession($userId)) {
            return false;
        }
        
        try {
            $sessionData = $this->getActiveSessionInfo($userId);
            $token = $sessionData['session_token'] ?? null;
            
            // Eliminar sesión
            $this->destroySession($userId, $token, false);
            
            // Log especial para admin
            $this->logger->log('session_forced_by_admin', 'warning', [
                'user_id' => $userId,
                'email' => $sessionData['email'] ?? '',
                'admin_id' => $adminId,
                'details' => [
                    'message' => 'Session forcibly closed by administrator',
                    'admin_action' => true
                ]
            ]);
            
            return true;
            
        } catch (Exception $e) {
            error_log("SessionManager::forceLogoutByAdmin Error: " . $e->getMessage());
            return false;
        }
    }
}

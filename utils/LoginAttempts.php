<?php

/**
 * LoginAttempts - Control de intentos fallidos de login con Redis
 * 
 * ESTRATEGIA:
 * - Redis: Contador total persistente (24h) → login:total:{email}
 * - Redis: Bloqueo temporal (15min) → login:block:{email}
 * - MySQL: Bloqueo permanente → usuarios_bloqueados
 * 
 * FLUJO:
 * 1-4 intentos: Advertencia
 * 5 intentos: Bloqueo temporal 15 min (contador continúa)
 * 6-9 intentos: Advertencias después del bloqueo
 * 10 intentos: Bloqueo permanente en MySQL
 * 
 * @author Sistema de Seguridad
 * @version 2.0
 * @date 2025-11-22
 */

require_once __DIR__ . '/RedisConnection.php';
require_once __DIR__ . '/SecurityLogger.php';
require_once __DIR__ . '/../common/config.php';
require_once __DIR__ . '/../database/conexion.php';

class LoginAttempts 
{
    private $redis;
    private $pdo;
    private $logger;
    private $maxAttemptsTemp;
    private $maxAttemptsPerm;
    private $blockTimeMinutes;
    
    public function __construct($redis = null, $pdo = null, $logger = null) 
    {
        $this->redis = $redis ?? RedisConnection::getInstance();
        
        if ($pdo === null) {
            try {
                $this->pdo = Conexion::conectar();
            } catch (Exception $e) {
                error_log("LoginAttempts: Error MySQL: " . $e->getMessage());
                $this->pdo = null;
            }
        } else {
            $this->pdo = $pdo;
        }
        
        $this->logger = $logger ?? new SecurityLogger();
        $this->maxAttemptsTemp = LOGIN_MAX_ATTEMPTS_TEMP ?? 5;
        $this->maxAttemptsPerm = LOGIN_MAX_ATTEMPTS_PERM ?? 10;
        $this->blockTimeMinutes = LOGIN_BLOCK_TIME_MINUTES ?? 15;
    }
    
    /**
     * Registrar intento fallido
     * 
     * @param string $email Email del usuario
     * @param string $ipAddress IP del cliente
     * @return array ['blocked' => bool, 'type' => string, 'attempts' => int, ...]
     */
    public function recordFailedAttempt($email, $ipAddress = null) 
    {
        $ipAddress = $ipAddress ?? ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        
        // Verificar Redis
        if (!$this->redis || !RedisConnection::isConnected()) {
            error_log("LoginAttempts: Redis no disponible");
            return ['blocked' => false, 'type' => 'none', 'attempts' => 0];
        }
        
        try {
            // 1. INCREMENTAR CONTADOR TOTAL (persiste 24 horas)
            $totalKey = "login:total:{$email}";
            $totalAttempts = $this->redis->incr($totalKey);
            
            // Establecer TTL solo en el primer intento
            if ($totalAttempts == 1) {
                $this->redis->expire($totalKey, 86400); // 24 horas
            }
            
            // 2. GUARDAR METADATA
            $this->redis->hmset("login:meta:{$email}", [
                'count' => $totalAttempts,
                'last_ip' => $ipAddress,
                'last_attempt' => time()
            ]);
            $this->redis->expire("login:meta:{$email}", 86400);
            
            error_log("LoginAttempts: {$email} - Intento #{$totalAttempts}");
            
            // 3. VERIFICAR BLOQUEO TEMPORAL (5 intentos)
            if ($totalAttempts == $this->maxAttemptsTemp) {
                $blockKey = "login:block:{$email}";
                $blockDuration = $this->blockTimeMinutes * 60;
                
                $this->redis->setex($blockKey, $blockDuration, json_encode([
                    'type' => 'temporary',
                    'attempts' => $totalAttempts,
                    'blocked_at' => time(),
                    'blocked_until' => time() + $blockDuration,
                    'ip' => $ipAddress
                ]));
                
                error_log("LoginAttempts: {$email} - BLOQUEO TEMPORAL ({$this->blockTimeMinutes} min)");
                
                return [
                    'blocked' => true,
                    'type' => 'temporary',
                    'attempts' => $totalAttempts,
                    'block_duration' => $blockDuration,
                    'blocked_until' => date('Y-m-d H:i:s', time() + $blockDuration),
                    'message' => "Cuenta bloqueada temporalmente por {$this->blockTimeMinutes} minutos"
                ];
            }
            
            // 4. VERIFICAR BLOQUEO PERMANENTE (10 intentos)
            if ($totalAttempts >= $this->maxAttemptsPerm) {
                // Buscar idUsuario si existe
                $userId = null;
                if ($this->pdo) {
                    try {
                        $stmtUser = $this->pdo->prepare("SELECT idUsuario FROM usuarios WHERE email = :email LIMIT 1");
                        $stmtUser->execute([':email' => $email]);
                        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
                        if ($user) {
                            $userId = $user['idUsuario'];
                        }
                    } catch (PDOException $e) {
                        error_log("LoginAttempts: Error buscando usuario: " . $e->getMessage());
                    }
                }
                
                // Insertar en MySQL
                $mysqlBlockId = null;
                if ($this->pdo && $userId) {
                    try {
                        $stmt = $this->pdo->prepare("
                            INSERT INTO usuarios_bloqueados 
                            (idUsuario, email, ipAddress, motivoBloqueo, totalIntentos, fechaBloqueo, bloqueadoPor, activo)
                            VALUES (:idUsuario, :email, :ip, :motivo, :total, NOW(), 'sistema', 1)
                            ON DUPLICATE KEY UPDATE 
                                ipAddress = :ip,
                                totalIntentos = :total,
                                fechaBloqueo = NOW(),
                                activo = 1
                        ");
                        $stmt->execute([
                            ':idUsuario' => $userId,
                            ':email' => $email,
                            ':ip' => $ipAddress,
                            ':motivo' => "Exceso de intentos fallidos de login",
                            ':total' => $totalAttempts
                        ]);
                        
                        $mysqlBlockId = $this->pdo->lastInsertId();
                        error_log("LoginAttempts: {$email} - BLOQUEO PERMANENTE (MySQL ID: {$mysqlBlockId})");
                        
                        // OPCIÓN 1: Limpiar completamente bloqueo temporal (Redis + MySQL)
                        // Redis: Eliminar intentos y bloqueo temporal
                        if ($this->redis && RedisConnection::isConnected()) {
                            try {
                                $this->redis->del($totalKey);
                                $this->redis->del("login:meta:{$email}");
                                $this->redis->del("login:block:{$email}");
                                error_log("LoginAttempts: Redis limpiado para {$email}");
                            } catch (Exception $e) {
                                error_log("LoginAttempts: Error limpiando Redis: " . $e->getMessage());
                            }
                        }
                        
                        // MySQL: Eliminar registros de login_attempts (bloqueos temporales)
                        try {
                            $stmtClean = $this->pdo->prepare("DELETE FROM login_attempts WHERE email = :email");
                            $stmtClean->execute([':email' => $email]);
                            error_log("LoginAttempts: login_attempts limpiado para {$email}");
                        } catch (PDOException $e) {
                            error_log("LoginAttempts: Error limpiando login_attempts: " . $e->getMessage());
                        }
                        
                    } catch (PDOException $e) {
                        error_log("LoginAttempts: Error MySQL bloqueo permanente: " . $e->getMessage());
                    }
                }
                
                return [
                    'blocked' => true,
                    'type' => 'permanent',
                    'attempts' => $totalAttempts,
                    'mysql_block_id' => $mysqlBlockId,
                    'message' => 'Cuenta bloqueada permanentemente. Contacte al administrador.'
                ];
            }
            
            // 5. RETORNAR ESTADO NORMAL
            return [
                'blocked' => false,
                'type' => 'none',
                'attempts' => $totalAttempts,
                'remaining' => $this->maxAttemptsTemp - $totalAttempts,
                'message' => "Intento {$totalAttempts} de {$this->maxAttemptsTemp}"
            ];
            
        } catch (Exception $e) {
            error_log("LoginAttempts: Error: " . $e->getMessage());
            return ['blocked' => false, 'type' => 'none', 'attempts' => 0];
        }
    }
    
    /**
     * Verificar si un usuario está bloqueado
     * 
     * @param string $email Email del usuario
     * @return array ['blocked' => bool, 'type' => string, 'info' => array]
     */
    public function isBlocked($email) 
    {
        // 1. Verificar bloqueo permanente en MySQL
        $permanentBlock = $this->checkPermanentBlock($email);
        if ($permanentBlock) {
            return [
                'blocked' => true,
                'type' => 'permanent',
                'info' => $permanentBlock
            ];
        }
        
        // 2. Verificar bloqueo temporal en Redis
        if ($this->redis && RedisConnection::isConnected()) {
            try {
                $blockKey = "login:block:{$email}";
                $blockData = $this->redis->get($blockKey);
                
                if ($blockData) {
                    $block = json_decode($blockData, true);
                    $ttl = $this->redis->ttl($blockKey);
                    
                    return [
                        'blocked' => true,
                        'type' => 'temporary',
                        'seconds_remaining' => $ttl,
                        'minutes_remaining' => ceil($ttl / 60),
                        'info' => [
                            'attempts' => $block['attempts'] ?? 0,
                            'minutes_remaining' => ceil($ttl / 60),
                            'blocked_until' => date('Y-m-d H:i:s', $block['blocked_until'] ?? time())
                        ]
                    ];
                }
            } catch (Exception $e) {
                error_log("LoginAttempts::isBlocked Error: " . $e->getMessage());
            }
        }
        
        // 3. No bloqueado
        return [
            'blocked' => false,
            'type' => 'none',
            'info' => []
        ];
    }
    
    /**
     * Verificar bloqueo permanente en MySQL
     * 
     * @param string $email Email del usuario
     * @return array|null Datos del bloqueo o null
     */
    public function checkPermanentBlock($email) 
    {
        if (!$this->pdo) {
            return null;
        }
        
        try {
            $sql = "SELECT idBloqueo, email, motivoBloqueo, fechaBloqueo, bloqueadoPor, totalIntentos FROM usuarios_bloqueados WHERE email = :email AND activo = 1 LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $block = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($block) {
                return [
                    'id' => $block['idBloqueo'],
                    'email' => $block['email'],
                    'motivo' => $block['motivoBloqueo'],
                    'fecha_bloqueo' => $block['fechaBloqueo'],
                    'bloqueado_por' => $block['bloqueadoPor'],
                    'total_intentos' => $block['totalIntentos']
                ];
            }
            
            return null;
            
        } catch (PDOException $e) {
            error_log("LoginAttempts::checkPermanentBlock Error: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Obtener número de intentos actual
     * 
     * @param string $email Email del usuario
     * @return int Número de intentos
     */
    public function getAttemptCount($email) 
    {
        if (!$this->redis || !RedisConnection::isConnected()) {
            return 0;
        }
        
        try {
            $totalKey = "login:total:{$email}";
            $count = $this->redis->get($totalKey);
            return $count ? (int)$count : 0;
        } catch (Exception $e) {
            error_log("LoginAttempts::getAttemptCount Error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Limpiar intentos después de login exitoso
     * 
     * @param string $email Email del usuario
     * @return bool True si se limpió exitosamente
     */
    public function clearAttempts($email) 
    {
        if (!$this->redis || !RedisConnection::isConnected()) {
            return false;
        }
        
        try {
            $this->redis->del("login:total:{$email}");
            $this->redis->del("login:meta:{$email}");
            $this->redis->del("login:block:{$email}");
            
            error_log("LoginAttempts: Intentos limpiados para {$email}");
            return true;
        } catch (Exception $e) {
            error_log("LoginAttempts::clearAttempts Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Desbloquear usuario (admin)
     * 
     * @param string $email Email del usuario
     * @param string $type Tipo: 'temporary' o 'permanent'
     * @return bool True si se desbloqueó
     */
    public function unblockUser($email, $type = 'temporary') 
    {
        try {
            if ($type === 'temporary') {
                // Limpiar Redis
                if ($this->redis && RedisConnection::isConnected()) {
                    $this->redis->del("login:block:{$email}");
                    $this->redis->del("login:total:{$email}");
                    $this->redis->del("login:meta:{$email}");
                }
                return true;
                
            } elseif ($type === 'permanent') {
                // Marcar como inactivo en MySQL (mantener historial)
                if ($this->pdo) {
                    $stmt = $this->pdo->prepare("
                        UPDATE usuarios_bloqueados 
                        SET activo = 0, fechaDesbloqueo = NOW() 
                        WHERE email = :email AND activo = 1
                    ");
                    $stmt->execute([':email' => $email]);
                    
                    // Limpiar también Redis por si acaso
                    if ($this->redis && RedisConnection::isConnected()) {
                        $this->redis->del("login:block:{$email}");
                        $this->redis->del("login:total:{$email}");
                        $this->redis->del("login:meta:{$email}");
                    }
                    
                    return true;
                }
            }
            
            return false;
        } catch (Exception $e) {
            error_log("LoginAttempts::unblockUser Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtener información de bloqueo para panel de admin
     * 
     * @param string $email Email del usuario
     * @return array Información completa
     */
    public function getBlockInfo($email) 
    {
        $info = [
            'email' => $email,
            'blocked' => false,
            'type' => 'none',
            'attempts' => 0,
            'details' => []
        ];
        
        // Verificar bloqueos
        $blockStatus = $this->isBlocked($email);
        $info['blocked'] = $blockStatus['blocked'];
        $info['type'] = $blockStatus['type'];
        $info['details'] = $blockStatus['info'] ?? [];
        
        // Obtener intentos actuales
        $info['attempts'] = $this->getAttemptCount($email);
        
        return $info;
    }
    
    /**
     * Rate limiting por IP (anti DDoS)
     * 
     * @param string $ip IP address
     * @param int $maxRequests Máximo de requests
     * @param int $windowSeconds Ventana de tiempo en segundos
     * @return bool True si excede el límite
     */
    public function checkRateLimit($ip, $maxRequests = 20, $windowSeconds = 60) 
    {
        if (!$this->redis || !RedisConnection::isConnected()) {
            return false;
        }
        
        try {
            $key = "ratelimit:ip:{$ip}";
            $current = $this->redis->incr($key);
            
            if ($current == 1) {
                $this->redis->expire($key, $windowSeconds);
            }
            
            if ($current > $maxRequests) {
                error_log("LoginAttempts: Rate limit exceeded for IP {$ip}");
                return true;
            }
            
            return false;
        } catch (Exception $e) {
            error_log("LoginAttempts::checkRateLimit Error: " . $e->getMessage());
            return false;
        }
    }
}

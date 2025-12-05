<?php

/**
 * SeguridadController - Controlador para gestión de seguridad
 * 
 * Maneja la administración de usuarios bloqueados, sesiones activas,
 * logs de seguridad y métricas del sistema
 * 
 * @author Sistema de Seguridad
 * @version 1.0
 * @date 2025-11-21
 */

require_once __DIR__ . '/../database/conexion.php';
require_once __DIR__ . '/../utils/RedisConnection.php';
require_once __DIR__ . '/../utils/SessionManager.php';
require_once __DIR__ . '/../utils/SecurityLogger.php';

class SeguridadController 
{
    private $db;
    private $sessionManager;
    private $securityLogger;
    
    public function __construct() 
    {
        $this->db = Conexion::conectar();
        $this->sessionManager = new SessionManager();
        $this->securityLogger = new SecurityLogger();
    }
    
    /**
     * Listar usuarios bloqueados (temporales y permanentes)
     * 
     * @return array Lista de usuarios bloqueados
     */
    public function listarBloqueados() 
    {
        try {
            error_log("SeguridadController::listarBloqueados - Iniciando consulta");
            
            // Bloqueos temporales (de login_attempts)
            $sqlTemp = "
                SELECT 
                    'temporal' as tipo_bloqueo,
                    la.id,
                    la.email,
                    la.ip_address,
                    la.attempt_count as intentos,
                    la.last_attempt as fecha_bloqueo,
                    la.blocked_until as expira,
                    TIMESTAMPDIFF(MINUTE, NOW(), la.blocked_until) as minutos_restantes,
                    NULL as motivo,
                    NULL as bloqueado_por
                FROM login_attempts la
                WHERE la.blocked_until IS NOT NULL 
                    AND la.blocked_until > NOW()
                ORDER BY la.blocked_until DESC
            ";
            
            error_log("SeguridadController::listarBloqueados - Ejecutando query temporal");
            $stmtTemp = $this->db->prepare($sqlTemp);
            $stmtTemp->execute();
            $temporales = $stmtTemp->fetchAll(PDO::FETCH_ASSOC);
            error_log("SeguridadController::listarBloqueados - Temporales encontrados: " . count($temporales));
            
            // Bloqueos permanentes (de usuarios_bloqueados)
            // Usar DISTINCT por email para evitar duplicados
            $sqlPerm = "
                SELECT 
                    'permanente' as tipo_bloqueo,
                    ub.idBloqueo as id,
                    ub.email,
                    ub.ipAddress as ip_address,
                    ub.totalIntentos as intentos,
                    ub.fechaBloqueo as fecha_bloqueo,
                    NULL as expira,
                    NULL as minutos_restantes,
                    ub.motivoBloqueo as motivo,
                    ub.bloqueadoPor as bloqueado_por
                FROM usuarios_bloqueados ub
                WHERE ub.activo = 1
                GROUP BY ub.email
                HAVING ub.idBloqueo = MAX(ub.idBloqueo)
                ORDER BY ub.fechaBloqueo DESC
            ";
            
            $stmtPerm = $this->db->prepare($sqlPerm);
            $stmtPerm->execute();
            $permanentes = $stmtPerm->fetchAll(PDO::FETCH_ASSOC);
            error_log("SeguridadController::listarBloqueados - Permanentes encontrados: " . count($permanentes));
            
            // Combinar ambos arrays
            $bloqueados = array_merge($temporales, $permanentes);
            
            error_log("SeguridadController::listarBloqueados - Total bloqueados: " . count($bloqueados));
            error_log("SeguridadController::listarBloqueados - JSON: " . json_encode($bloqueados));
            
            return [
                'success' => true,
                'data' => $bloqueados,
                'total' => count($bloqueados),
                'temporales' => count($temporales),
                'permanentes' => count($permanentes)
            ];
            
        } catch (PDOException $e) {
            error_log("SeguridadController::listarBloqueados Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener usuarios bloqueados'
            ];
        }
    }
    
    /**
     * Desbloquear usuario
     * 
     * @param string $email Email del usuario
     * @param string $tipo Tipo de bloqueo: 'temporal' o 'permanente'
     * @param int $adminId ID del administrador que desbloquea
     * @return array Resultado de la operación
     */
    public function desbloquearUsuario($email, $tipo, $adminId) 
    {
        try {
            $this->db->beginTransaction();
            
            if ($tipo === 'temporal') {
                // Eliminar de login_attempts (MySQL)
                $sql = "DELETE FROM login_attempts WHERE email = :email";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':email' => $email]);
                
                // Limpiar también Redis
                if (RedisConnection::isConnected()) {
                    $redis = RedisConnection::getInstance();
                    $redis->del("login:block:{$email}");
                    $redis->del("login:total:{$email}");
                    $redis->del("login:meta:{$email}");
                }
                
            } elseif ($tipo === 'permanente') {
                // Marcar como inactivo en usuarios_bloqueados (mantener historial)
                $sql = "UPDATE usuarios_bloqueados 
                        SET activo = 0, 
                            fechaDesbloqueo = NOW(), 
                            desbloqueadoPor = :adminId 
                        WHERE email = :email AND activo = 1";
                $stmt = $this->db->prepare($sql);
                $stmt->execute([':email' => $email, ':adminId' => $adminId]);
                
                // Limpiar también login_attempts y Redis por si acaso
                $sqlClean = "DELETE FROM login_attempts WHERE email = :email";
                $stmtClean = $this->db->prepare($sqlClean);
                $stmtClean->execute([':email' => $email]);
                
                if (RedisConnection::isConnected()) {
                    $redis = RedisConnection::getInstance();
                    $redis->del("login:block:{$email}");
                    $redis->del("login:total:{$email}");
                    $redis->del("login:meta:{$email}");
                }
            }
            
            $this->db->commit();
            
            // Log del evento
            $this->securityLogger->log(
                'account_unblocked',
                'info',
                $adminId,
                $email,
                $_SERVER['REMOTE_ADDR'],
                null,
                [
                    'unblocked_by' => $adminId,
                    'block_type' => $tipo
                ]
            );
            
            return [
                'success' => true,
                'message' => 'Usuario desbloqueado exitosamente'
            ];
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            error_log("SeguridadController::desbloquearUsuario Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al desbloquear usuario'
            ];
        }
    }
    
    /**
     * Listar sesiones activas
     * 
     * @return array Lista de sesiones activas
     */
    public function listarSesionesActivas() 
    {
        try {
            // Primero intentamos obtener de Redis si está disponible
            $redis = RedisConnection::getInstance();
            $sesiones = [];
            
            if ($redis && RedisConnection::isConnected()) {
                // Obtener todas las keys de sesiones de usuarios
                $keys = $redis->keys('session:user:*');
                
                error_log("SeguridadController::listarSesionesActivas - Keys encontradas: " . count($keys));
                
                foreach ($keys as $key) {
                    $sessionData = $redis->hgetall($key);
                    if (!empty($sessionData)) {
                        // Extraer user_id de la key (session:user:123)
                        $userId = str_replace('session:user:', '', $key);
                        
                        // Obtener TTL restante
                        $ttl = $redis->ttl($key);
                        $created = isset($sessionData['created']) ? (int)$sessionData['created'] : time();
                        $lastActivity = isset($sessionData['last_activity']) ? (int)$sessionData['last_activity'] : time();
                        
                        // Parsear user agent para navegador
                        $userAgent = $sessionData['user_agent'] ?? 'unknown';
                        $browser = $this->parseUserAgent($userAgent);
                        
                        $sesiones[] = [
                            'user_id' => $userId,
                            'email' => $sessionData['email'] ?? 'N/A',
                            'nombre' => $sessionData['nombre'] ?? 'N/A',
                            'session_token' => $sessionData['session_token'] ?? 'N/A',
                            'ip_address' => $sessionData['ip_address'] ?? 'N/A',
                            'user_agent' => $browser,
                            'created_at' => date('Y-m-d H:i:s', $created),
                            'last_activity' => date('Y-m-d H:i:s', $lastActivity),
                            'tiempo_activo_segundos' => time() - $created,
                            'tiempo_activo' => $this->formatDuration(time() - $created),
                            'ttl_segundos' => $ttl,
                            'ttl_minutos' => ceil($ttl / 60)
                        ];
                    }
                }
                
                error_log("SeguridadController::listarSesionesActivas - Sesiones procesadas: " . count($sesiones));
            } else {
                error_log("SeguridadController::listarSesionesActivas - Redis no disponible");
                $sesiones = [];
            }
            
            return [
                'success' => true,
                'data' => $sesiones,
                'total' => count($sesiones)
            ];
            
        } catch (Exception $e) {
            error_log("SeguridadController::listarSesionesActivas Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener sesiones activas',
                'data' => []
            ];
        }
    }
    
    /**
     * Cerrar sesión de usuario (force logout)
     * 
     * @param int $userId ID del usuario
     * @param string $token Token de sesión
     * @param int $adminId ID del administrador que cierra la sesión
     * @return array Resultado de la operación
     */
    public function cerrarSesionUsuario($userId, $token, $adminId) 
    {
        try {
            $result = $this->sessionManager->destroySession($userId, $token, false);
            
            if ($result) {
                // Log del evento
                $this->securityLogger->log(
                    'session_force_closed',
                    'warning',
                    $adminId,
                    null,
                    $_SERVER['REMOTE_ADDR'],
                    null,
                    [
                        'target_user_id' => $userId,
                        'closed_by_admin' => $adminId
                    ]
                );
                
                return [
                    'success' => true,
                    'message' => 'Sesión cerrada exitosamente'
                ];
            }
            
            return [
                'success' => false,
                'message' => 'No se pudo cerrar la sesión'
            ];
            
        } catch (Exception $e) {
            error_log("SeguridadController::cerrarSesionUsuario Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al cerrar sesión'
            ];
        }
    }
    
    /**
     * Obtener logs de seguridad con filtros
     * 
     * @param array $filtros Filtros: fecha_inicio, fecha_fin, tipo_evento, email, ip
     * @param int $limit Cantidad de registros
     * @param int $offset Offset para paginación
     * @return array Logs de seguridad
     */
    public function obtenerLogs($filtros = [], $limit = 100, $offset = 0) 
    {
        try {
            $logs = $this->securityLogger->query($filtros, $limit, $offset);
            
            return [
                'success' => true,
                'data' => $logs,
                'total' => count($logs)
            ];
            
        } catch (Exception $e) {
            error_log("SeguridadController::obtenerLogs Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener logs de seguridad'
            ];
        }
    }
    
    /**
     * Obtener métricas de seguridad
     * 
     * @param string $periodo Periodo: 'today', 'week', 'month'
     * @return array Métricas del sistema
     */
    public function obtenerMetricas($periodo = 'today') 
    {
        try {
            $fechaInicio = $this->calcularFechaInicio($periodo);
            
            // 1. Logs de seguridad del periodo (primero para usarlos en las métricas)
            $logs = $this->securityLogger->query([
                'fecha_inicio' => $fechaInicio
            ], 10000);
            
            // Contar por tipo de evento
            $eventosPorTipo = [];
            foreach ($logs as $log) {
                $tipo = $log['event_type'];
                $eventosPorTipo[$tipo] = ($eventosPorTipo[$tipo] ?? 0) + 1;
            }
            
            // 2. Intentos fallidos del periodo (basado en logs)
            $intentosFallidos = $eventosPorTipo['login_failed'] ?? 0;
            
            // 3. Bloqueos temporales del periodo (basado en logs)
            $bloqueosTemporales = $eventosPorTipo['blocked_temporary'] ?? 0;
            
            // 4. Bloqueos permanentes del periodo (basado en logs)
            $bloqueosPermanentes = $eventosPorTipo['blocked_permanent'] ?? 0;
            
            // 5. Sesiones activas
            $sesionesResult = $this->listarSesionesActivas();
            $sesionesActivas = $sesionesResult['total'];
            
            // 6. IPs más activas
            $ipsActivas = [];
            foreach ($logs as $log) {
                $ip = $log['ip_address'];
                if ($ip) {
                    $ipsActivas[$ip] = ($ipsActivas[$ip] ?? 0) + 1;
                }
            }
            arsort($ipsActivas);
            $ipsActivas = array_slice($ipsActivas, 0, 10, true);
            
            return [
                'success' => true,
                'data' => [
                    'periodo' => $periodo,
                    'fecha_inicio' => $fechaInicio,
                    'intentos_fallidos' => $intentosFallidos,
                    'bloqueos_temporales' => $bloqueosTemporales,
                    'bloqueos_permanentes' => $bloqueosPermanentes,
                    'sesiones_activas' => $sesionesActivas,
                    'total_logs' => count($logs),
                    'eventos_por_tipo' => $eventosPorTipo,
                    'ips_mas_activas' => $ipsActivas
                ]
            ];
            
        } catch (Exception $e) {
            error_log("SeguridadController::obtenerMetricas Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al obtener métricas'
            ];
        }
    }
    
    /**
     * Calcular fecha de inicio según el periodo
     * 
     * @param string $periodo 'today', 'week', 'month'
     * @return string Fecha en formato Y-m-d H:i:s
     */
    private function calcularFechaInicio($periodo) 
    {
        $fecha = new DateTime();
        
        switch ($periodo) {
            case 'today':
                $fecha->setTime(0, 0, 0);
                break;
            case 'week':
                $fecha->modify('-7 days');
                break;
            case 'month':
                $fecha->modify('-30 days');
                break;
            default:
                $fecha->setTime(0, 0, 0);
        }
        
        return $fecha->format('Y-m-d H:i:s');
    }
    
    /**
     * Limpiar registros antiguos de login_attempts
     * (Opcional: ejecutar en cron job)
     * 
     * @param int $dias Días de antigüedad
     * @return array Resultado
     */
    public function limpiarRegistrosAntiguos($dias = 30) 
    {
        try {
            $fecha = date('Y-m-d H:i:s', strtotime("-{$dias} days"));
            
            $sql = "
                DELETE FROM login_attempts 
                WHERE last_attempt < :fecha 
                    AND (blocked_until IS NULL OR blocked_until < NOW())
            ";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':fecha' => $fecha]);
            
            $eliminados = $stmt->rowCount();
            
            return [
                'success' => true,
                'message' => "Se eliminaron {$eliminados} registros antiguos"
            ];
            
        } catch (PDOException $e) {
            error_log("SeguridadController::limpiarRegistrosAntiguos Error: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al limpiar registros'
            ];
        }
    }
    
    /**
     * Formatear duración en formato legible
     * 
     * @param int $seconds Segundos
     * @return string Formato: "2h 15m" o "45m" o "30s"
     */
    private function formatDuration($seconds) 
    {
        if ($seconds < 60) {
            return $seconds . 's';
        }
        
        $minutes = floor($seconds / 60);
        if ($minutes < 60) {
            return $minutes . 'm';
        }
        
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        
        if ($remainingMinutes > 0) {
            return $hours . 'h ' . $remainingMinutes . 'm';
        }
        
        return $hours . 'h';
    }
    
    /**
     * Parsear user agent para obtener navegador
     * 
     * @param string $userAgent User agent string
     * @return string Nombre del navegador
     */
    private function parseUserAgent($userAgent) 
    {
        if (strpos($userAgent, 'Chrome') !== false) {
            return 'Chrome';
        } elseif (strpos($userAgent, 'Firefox') !== false) {
            return 'Firefox';
        } elseif (strpos($userAgent, 'Safari') !== false) {
            return 'Safari';
        } elseif (strpos($userAgent, 'Edge') !== false) {
            return 'Edge';
        } elseif (strpos($userAgent, 'Opera') !== false || strpos($userAgent, 'OPR') !== false) {
            return 'Opera';
        } elseif (strpos($userAgent, 'MSIE') !== false || strpos($userAgent, 'Trident') !== false) {
            return 'Internet Explorer';
        }
        
        return 'Desconocido';
    }
}


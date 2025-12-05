<?php

/**
 * SecurityLogger - Clase para registrar eventos de seguridad en CSV
 * 
 * Registra todos los eventos relacionados con autenticación, sesiones y bloqueos
 * Los archivos se rotan mensualmente: security_events_YYYY-MM.csv
 * 
 * @author Sistema de Seguridad
 * @version 1.0
 * @date 2025-11-21
 */

class SecurityLogger 
{
    private $logDir;
    private $currentFile;
    
    /**
     * Constructor
     * Crea el directorio de logs si no existe y prepara el archivo del mes actual
     */
    public function __construct() 
    {
        // Ruta relativa desde donde se use la clase
        $this->logDir = __DIR__ . '/../logs/security/';
        
        // Crear directorio si no existe
        if (!file_exists($this->logDir)) {
            mkdir($this->logDir, 0755, true);
        }
        
        // Archivo del mes actual
        $this->currentFile = $this->logDir . 'security_events_' . date('Y-m') . '.csv';
        
        // Crear archivo con headers si no existe
        if (!file_exists($this->currentFile)) {
            $this->createFileWithHeaders();
        }
    }
    
    /**
     * Crear archivo CSV con encabezados
     */
    private function createFileWithHeaders() 
    {
        $headers = [
            'timestamp',
            'event_type',
            'severity',
            'user_id',
            'email',
            'ip_address',
            'user_agent',
            'session_token',
            'details',
            'admin_id'
        ];
        
        file_put_contents(
            $this->currentFile, 
            implode(',', $headers) . PHP_EOL
        );
    }
    
    /**
     * Método genérico para registrar eventos
     * 
     * @param string $eventType Tipo de evento (login_success, session_conflict, etc)
     * @param string $severity Severidad (info, warning, critical)
     * @param array $data Datos del evento
     */
    public function log($eventType, $severity, $data = []) 
    {
        $row = [
            date('Y-m-d H:i:s'),
            $eventType,
            $severity,
            $data['user_id'] ?? '',
            $data['email'] ?? '',
            $data['ip_address'] ?? $_SERVER['REMOTE_ADDR'] ?? '',
            $this->getUserAgent(),
            isset($data['session_token']) ? substr($data['session_token'], 0, 16) . '...' : '',
            json_encode($data['details'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $data['admin_id'] ?? ''
        ];
        
        // Escapar campos para CSV (comillas dobles y comas)
        $row = array_map(function($field) {
            // Convertir a string y escapar comillas
            $field = str_replace('"', '""', (string)$field);
            // Envolver en comillas si contiene comas, saltos de línea o comillas
            if (strpos($field, ',') !== false || strpos($field, "\n") !== false || strpos($field, '"') !== false) {
                return '"' . $field . '"';
            }
            return $field;
        }, $row);
        
        // Escribir al archivo con lock exclusivo
        file_put_contents(
            $this->currentFile,
            implode(',', $row) . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );
    }
    
    /**
     * Obtener y simplificar el user agent
     */
    private function getUserAgent() 
    {
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
        
        // Simplificar user agent para el log
        $ua = substr($ua, 0, 100);
        
        // Detectar navegador y sistema operativo
        if (preg_match('/Chrome\/(\d+)/', $ua, $matches)) {
            $browser = 'Chrome/' . $matches[1];
        } elseif (preg_match('/Firefox\/(\d+)/', $ua, $matches)) {
            $browser = 'Firefox/' . $matches[1];
        } elseif (preg_match('/Safari\/(\d+)/', $ua, $matches) && !preg_match('/Chrome/', $ua)) {
            $browser = 'Safari/' . $matches[1];
        } elseif (preg_match('/Edge\/(\d+)/', $ua, $matches)) {
            $browser = 'Edge/' . $matches[1];
        } else {
            $browser = 'Other';
        }
        
        if (preg_match('/Windows NT/', $ua)) {
            $os = 'Windows';
        } elseif (preg_match('/Mac OS X/', $ua)) {
            $os = 'macOS';
        } elseif (preg_match('/Linux/', $ua)) {
            $os = 'Linux';
        } elseif (preg_match('/Android/', $ua)) {
            $os = 'Android';
        } elseif (preg_match('/iPhone|iPad/', $ua)) {
            $os = 'iOS';
        } else {
            $os = 'Other';
        }
        
        return $browser . ' ' . $os;
    }
    
    // ============================================================================
    // MÉTODOS HELPER PARA EVENTOS COMUNES
    // ============================================================================
    
    /**
     * Registrar login exitoso
     */
    public function logLoginSuccess($userId, $email, $sessionToken) 
    {
        $this->log('login_success', 'info', [
            'user_id' => $userId,
            'email' => $email,
            'session_token' => $sessionToken,
            'details' => [
                'message' => 'Login successful'
            ]
        ]);
    }
    
    /**
     * Registrar intento de login fallido
     */
    public function logLoginFailed($email, $attemptNumber, $remainingAttempts, $userId = null) 
    {
        $this->log('login_failed', 'warning', [
            'user_id' => $userId,
            'email' => $email,
            'details' => [
                'attempt_number' => $attemptNumber,
                'remaining_attempts' => $remainingAttempts,
                'message' => 'Incorrect password'
            ]
        ]);
    }
    
    /**
     * Registrar bloqueo temporal (15 minutos)
     */
    public function logBlockedTemporary($userId, $email, $blockedUntil) 
    {
        $this->log('blocked_temporary', 'warning', [
            'user_id' => $userId,
            'email' => $email,
            'details' => [
                'total_attempts' => LOGIN_MAX_ATTEMPTS_TEMP ?? 5,
                'blocked_until' => $blockedUntil,
                'block_duration_minutes' => LOGIN_BLOCK_TIME_MINUTES ?? 15,
                'message' => 'Account temporarily blocked due to multiple failed login attempts'
            ]
        ]);
    }
    
    /**
     * Registrar bloqueo permanente
     */
    public function logBlockedPermanent($userId, $email, $mysqlBlockId) 
    {
        $this->log('blocked_permanent', 'critical', [
            'user_id' => $userId,
            'email' => $email,
            'details' => [
                'total_attempts' => LOGIN_MAX_ATTEMPTS_PERM ?? 10,
                'reason' => 'too_many_failed_attempts',
                'mysql_block_id' => $mysqlBlockId,
                'message' => 'Account permanently blocked. Admin intervention required'
            ]
        ]);
    }
    
    /**
     * Registrar conflicto de sesión (sesión duplicada detectada)
     */
    public function logSessionConflict($userId, $email, $existingSessionData) 
    {
        $this->log('session_conflict', 'warning', [
            'user_id' => $userId,
            'email' => $email,
            'details' => [
                'existing_session_ip' => $existingSessionData['ip_address'] ?? 'unknown',
                'existing_session_device' => $existingSessionData['user_agent'] ?? 'unknown',
                'existing_session_since' => $existingSessionData['login_time'] ?? 'unknown',
                'message' => 'Login attempt while session is active from another device'
            ]
        ]);
    }
    
    /**
     * Registrar cierre forzado de sesión anterior
     */
    public function logSessionForcedLogout($userId, $email, $newToken, $oldSessionData) 
    {
        $this->log('session_forced_logout', 'warning', [
            'user_id' => $userId,
            'email' => $email,
            'session_token' => $newToken,
            'details' => [
                'old_session_ip' => $oldSessionData['ip_address'] ?? 'unknown',
                'old_session_token' => isset($oldSessionData['session_token']) ? substr($oldSessionData['session_token'], 0, 16) . '...' : 'unknown',
                'reason' => 'user_requested',
                'message' => 'Previous session forcibly closed by user'
            ]
        ]);
    }
    
    /**
     * Registrar desbloqueo por administrador
     */
    public function logUnblockedByAdmin($userId, $email, $adminId, $blockData) 
    {
        $blockedSince = $blockData['fechaBloqueo'] ?? null;
        $durationHours = 0;
        
        if ($blockedSince) {
            $durationHours = round((time() - strtotime($blockedSince)) / 3600, 2);
        }
        
        $this->log('unblocked_by_admin', 'info', [
            'user_id' => $userId,
            'email' => $email,
            'admin_id' => $adminId,
            'details' => [
                'blocked_since' => $blockedSince,
                'block_duration_hours' => $durationHours,
                'mysql_block_id' => $blockData['idBloqueo'] ?? null,
                'message' => 'Account unblocked by administrator'
            ]
        ]);
    }
    
    /**
     * Registrar intento de login en cuenta bloqueada permanentemente
     */
    public function logUnblockAttemptFailed($userId, $email, $blockData) 
    {
        $this->log('unblock_attempt_failed', 'critical', [
            'user_id' => $userId,
            'email' => $email,
            'details' => [
                'blocked_since' => $blockData['fechaBloqueo'] ?? 'unknown',
                'block_type' => 'permanent',
                'mysql_block_id' => $blockData['idBloqueo'] ?? null,
                'message' => 'Login attempt on permanently blocked account'
            ]
        ]);
    }
    
    /**
     * Registrar sesión expirada por inactividad
     */
    public function logSessionExpired($userId, $email, $lastActivity, $token) 
    {
        $inactiveMinutes = 0;
        if ($lastActivity) {
            $inactiveMinutes = round((time() - strtotime($lastActivity)) / 60, 1);
        }
        
        $this->log('session_expired', 'info', [
            'user_id' => $userId,
            'email' => $email,
            'session_token' => $token,
            'details' => [
                'last_activity' => $lastActivity,
                'inactive_minutes' => $inactiveMinutes,
                'message' => 'Session expired due to inactivity'
            ]
        ]);
    }
    
    /**
     * Registrar logout normal
     */
    public function logSessionDestroyed($userId, $email, $sessionDuration, $token) 
    {
        $this->log('session_destroyed', 'info', [
            'user_id' => $userId,
            'email' => $email,
            'session_token' => $token,
            'details' => [
                'session_duration_hours' => round($sessionDuration / 3600, 2),
                'logout_type' => 'user_initiated',
                'message' => 'User logged out'
            ]
        ]);
    }
    
    /**
     * Registrar token de sesión inválido
     */
    public function logSessionInvalid($token, $reason = 'Token not found in Redis') 
    {
        $this->log('session_invalid', 'warning', [
            'session_token' => $token,
            'details' => [
                'reason' => $reason,
                'message' => 'Invalid session token detected'
            ]
        ]);
    }
    
    /**
     * Registrar cambio de contraseña
     */
    public function logPasswordChanged($userId, $email, $changedBy = 'user') 
    {
        $this->log('password_changed', 'info', [
            'user_id' => $userId,
            'email' => $email,
            'details' => [
                'changed_by' => $changedBy,
                'message' => 'Password successfully changed'
            ]
        ]);
    }
    
    /**
     * Registrar rate limit excedido (demasiados intentos desde una IP)
     */
    public function logRateLimitExceeded($email, $ip, $totalAttempts, $windowSeconds) 
    {
        $this->log('rate_limit_exceeded', 'warning', [
            'email' => $email,
            'ip_address' => $ip,
            'details' => [
                'total_attempts' => $totalAttempts,
                'time_window_seconds' => $windowSeconds,
                'message' => 'Too many login attempts from this IP'
            ]
        ]);
    }
    
    /**
     * Registrar intento de login mientras está bloqueado
     */
    public function logLoginAttemptWhileBlocked($email, $ip, $blockType = 'permanent') 
    {
        $this->log('login_attempt_while_blocked', 'warning', [
            'email' => $email,
            'ip_address' => $ip,
            'details' => [
                'block_type' => $blockType,
                'message' => 'Login attempt on blocked account'
            ]
        ]);
    }
    
    /**
     * Consultar logs con filtros
     * 
     * @param array $filtros Filtros: fecha_inicio, fecha_fin, tipo_evento, email, ip
     * @param int $limit Límite de registros
     * @param int $offset Offset para paginación
     * @return array Array de logs
     */
    public function query($filtros = [], $limit = 100, $offset = 0) 
    {
        $logs = [];
        
        // Determinar qué archivos leer según el rango de fechas
        $archivos = $this->getFilesToRead($filtros);
        
        foreach ($archivos as $archivo) {
            if (!file_exists($archivo)) continue;
            
            $handle = fopen($archivo, 'r');
            if (!$handle) continue;
            
            // Leer headers
            $headers = fgetcsv($handle);
            
            // Leer registros
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) !== count($headers)) continue;
                
                $log = array_combine($headers, $row);
                
                // Aplicar filtros
                if (!$this->matchesFilters($log, $filtros)) {
                    continue;
                }
                
                $logs[] = $log;
            }
            
            fclose($handle);
        }
        
        // Ordenar por timestamp descendente
        usort($logs, function($a, $b) {
            return strcmp($b['timestamp'], $a['timestamp']);
        });
        
        // Aplicar limit y offset
        return array_slice($logs, $offset, $limit);
    }
    
    /**
     * Obtener archivos CSV a leer según filtros de fecha
     */
    private function getFilesToRead($filtros) 
    {
        $archivos = [];
        
        $fechaInicio = $filtros['fecha_inicio'] ?? null;
        $fechaFin = $filtros['fecha_fin'] ?? null;
        
        // Si no hay filtro de fecha, solo leer el mes actual
        if (!$fechaInicio && !$fechaFin) {
            return [$this->currentFile];
        }
        
        // Convertir fechas
        $inicio = $fechaInicio ? new DateTime($fechaInicio) : new DateTime('first day of this month');
        $fin = $fechaFin ? new DateTime($fechaFin) : new DateTime();
        
        // Generar lista de meses entre inicio y fin
        $periodo = new DatePeriod(
            $inicio->modify('first day of this month'),
            new DateInterval('P1M'),
            $fin->modify('first day of next month')
        );
        
        foreach ($periodo as $mes) {
            $archivo = $this->logDir . 'security_events_' . $mes->format('Y-m') . '.csv';
            if (file_exists($archivo)) {
                $archivos[] = $archivo;
            }
        }
        
        return $archivos ?: [$this->currentFile];
    }
    
    /**
     * Verificar si un log coincide con los filtros
     */
    private function matchesFilters($log, $filtros) 
    {
        // Filtro por fecha inicio
        if (isset($filtros['fecha_inicio']) && $log['timestamp'] < $filtros['fecha_inicio']) {
            return false;
        }
        
        // Filtro por fecha fin
        if (isset($filtros['fecha_fin']) && $log['timestamp'] > $filtros['fecha_fin'] . ' 23:59:59') {
            return false;
        }
        
        // Filtro por tipo de evento
        if (isset($filtros['tipo_evento']) && $filtros['tipo_evento'] !== '' && $log['event_type'] !== $filtros['tipo_evento']) {
            return false;
        }
        
        // Filtro por email
        if (isset($filtros['email']) && $filtros['email'] !== '' && stripos($log['email'], $filtros['email']) === false) {
            return false;
        }
        
        // Filtro por IP
        if (isset($filtros['ip']) && $filtros['ip'] !== '' && stripos($log['ip_address'], $filtros['ip']) === false) {
            return false;
        }
        
        return true;
    }
}

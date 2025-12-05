<?php

/**
 * SessionMiddleware - Validación automática de sesiones en cada request
 * 
 * Este middleware debe ejecutarse en TODAS las páginas protegidas
 * para verificar que:
 * 1. La sesión PHP existe
 * 2. El token en Redis aún es válido
 * 3. Renovar el TTL (sliding window)
 * 4. Hacer logout automático si la sesión expiró en Redis
 * 
 * @author Sistema de Seguridad
 * @version 1.0
 * @date 2025-11-22
 */

require_once __DIR__ . '/SessionManager.php';
require_once __DIR__ . '/SecurityLogger.php';

class SessionMiddleware 
{
    private $sessionManager;
    private $logger;
    
    public function __construct() 
    {
        $this->sessionManager = new SessionManager();
        $this->logger = new SecurityLogger();
    }
    
    /**
     * Validar sesión actual
     * 
     * Verifica que:
     * - Existe $_SESSION['session_token']
     * - El token existe en Redis
     * - Renueva el TTL (sliding window)
     * 
     * @return array ['valid' => bool, 'reason' => string]
     */
    public function validateSession() 
    {
        // Verificar que la sesión PHP está iniciada
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return [
                'valid' => false,
                'reason' => 'no_php_session',
                'message' => 'Sesión PHP no iniciada'
            ];
        }
        
        // Verificar que existe el token
        if (!isset($_SESSION['session_token'])) {
            return [
                'valid' => false,
                'reason' => 'no_token',
                'message' => 'No hay token de sesión'
            ];
        }
        
        $token = $_SESSION['session_token'];
        $userId = $_SESSION['id'] ?? null;
        
        if (!$userId) {
            return [
                'valid' => false,
                'reason' => 'no_user_id',
                'message' => 'No hay ID de usuario'
            ];
        }
        
        // Validar con SessionManager (verifica Redis)
        $validation = $this->sessionManager->validateToken($token, $userId);
        
        if (!$validation['valid']) {
            // Token inválido o expirado
            return [
                'valid' => false,
                'reason' => $validation['reason'] ?? 'token_invalid',
                'message' => 'Sesión expirada o inválida'
            ];
        }
        
        // Token válido - renovar actividad
        $this->sessionManager->renewActivity($userId);
        
        return [
            'valid' => true,
            'message' => 'Sesión válida'
        ];
    }
    
    /**
     * Middleware automático
     * 
     * Ejecuta validación y redirige a login si es inválida
     * Uso: SessionMiddleware::autoValidate();
     * 
     * @param string $loginUrl URL de login (default: 'login')
     * @return void
     */
    public static function autoValidate($loginUrl = 'login') 
    {
        $middleware = new self();
        $validation = $middleware->validateSession();
        
        if (!$validation['valid']) {
            // Log del evento
            $email = $_SESSION['email'] ?? 'unknown';
            $userId = $_SESSION['id'] ?? null;
            
            $middleware->logger->log(
                'session_expired',
                'warning',
                $userId,
                $email,
                $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                null,
                [
                    'reason' => $validation['reason'],
                    'message' => $validation['message']
                ]
            );
            
            // Limpiar sesión PHP
            session_unset();
            session_destroy();
            
            // Redirigir a login
            header("Location: {$loginUrl}?session_expired=1");
            exit;
        }
    }
    
    /**
     * Verificar sin redirigir (para AJAX)
     * 
     * @return array ['valid' => bool, 'reason' => string]
     */
    public static function checkOnly() 
    {
        $middleware = new self();
        return $middleware->validateSession();
    }
}

<?php

/**
 * Logout - Cerrar sesión del usuario
 * Limpia la sesión de Redis y PHP
 */

// Usar rutas absolutas para evitar problemas de include
require_once __DIR__ . '/../../utils/SessionManager.php';
require_once __DIR__ . '/../../utils/SecurityLogger.php';

// Solo iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Obtener datos antes de destruir
$userId = $_SESSION['id'] ?? null;
$email = $_SESSION['email'] ?? null;
$token = $_SESSION['session_token'] ?? null;

// Inicializar logger
$logger = new SecurityLogger();

// Destruir sesión en Redis
if ($userId && $token) {
    try {
        $sessionManager = new SessionManager();
        
        // Destruir sesión (el método internamente hace el log)
        $result = $sessionManager->destroySession($userId, $token);
        
        if (!$result) {
            // Si falla Redis, log manual
            $logger->logSessionDestroyed($userId, $email, 0, $token);
        }
        
    } catch (Exception $e) {
        error_log("Error al destruir sesión Redis: " . $e->getMessage());
        
        // Log del logout aunque falle Redis
        $logger->logSessionDestroyed($userId, $email, 0, $token ?? 'unknown');
    }
} else {
    // Log de logout sin datos de sesión Redis
    if ($userId && $email) {
        $logger->logSessionDestroyed($userId, $email, 0, 'no_token');
    }
}

// Limpiar todas las variables de sesión
$_SESSION = array();

// Destruir la cookie de sesión si existe
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destruir sesión
session_destroy();

// Redirigir al login usando JavaScript (evita problemas con headers)
echo "<script>window.location.href='login';</script>";
exit;
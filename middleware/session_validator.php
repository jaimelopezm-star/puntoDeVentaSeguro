<?php

/**
 * Session Validator Middleware
 * 
 * Este archivo debe incluirse en TODAS las páginas protegidas
 * Valida que:
 * 1. Existe una sesión PHP activa
 * 2. El token de sesión es válido en Redis
 * 3. Actualiza la última actividad
 * 4. Carga los datos del usuario en $_SESSION
 * 
 * Uso:
 * require_once __DIR__ . '/../middleware/session_validator.php';
 * 
 * @author Sistema de Seguridad
 * @version 1.0
 * @date 2025-11-21
 */

// Solo ejecutar si no estamos en login
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$publicPages = ['login', 'index'];

if (!in_array($currentPage, $publicPages)) {
    
    require_once __DIR__ . '/../utils/SessionManager.php';
    require_once __DIR__ . '/../utils/RedisConnection.php';
    
    // Iniciar sesión PHP si no está activa
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Verificar que existe sesión PHP básica
    if (!isset($_SESSION['iniciarSesion']) || $_SESSION['iniciarSesion'] !== 'ok') {
        session_destroy();
        header('Location: login?error=no_session');
        exit;
    }
    
    // Verificar que existe token en sesión
    if (!isset($_SESSION['session_token']) || !isset($_SESSION['id'])) {
        session_destroy();
        header('Location: login?error=invalid_session');
        exit;
    }
    
    // Verificar si Redis está disponible
    if (!RedisConnection::isConnected()) {
        // Redis no disponible - permitir acceso pero log error
        error_log("WARNING: Redis no disponible - sesión no validada para user ID: " . $_SESSION['id']);
        
        // En producción podrías querer bloquear el acceso:
        // session_destroy();
        // header('Location: login?error=redis_unavailable');
        // exit;
    } else {
        // Validar token en Redis
        $sessionManager = new SessionManager();
        $validation = $sessionManager->validateToken($_SESSION['session_token']);
        
        if (!$validation['valid']) {
            // Token inválido o expirado
            session_destroy();
            header('Location: login?error=session_expired');
            exit;
        }
        
        // Token válido - Actualizar actividad y renovar TTL
        $sessionManager->updateActivity($_SESSION['id']);
        
        // Cargar/actualizar datos de sesión desde Redis
        $sessionData = $validation['data'];
        
        if ($sessionData) {
            // Actualizar datos en $_SESSION por si cambiaron en Redis
            $_SESSION['nombre'] = $sessionData['nombre'] ?? $_SESSION['nombre'];
            $_SESSION['email'] = $sessionData['email'] ?? $_SESSION['email'];
            $_SESSION['rol'] = $sessionData['rol_nombre'] ?? $_SESSION['rol'];
            $_SESSION['idRol'] = $sessionData['rol_id'] ?? $_SESSION['idRol'];
            
            // Permisos (si están definidos)
            if (isset($sessionData['permisos']) && !empty($sessionData['permisos'])) {
                $_SESSION['permisos'] = json_decode($sessionData['permisos'], true);
            }
            
            // Verificar tiempo absoluto máximo (si está configurado)
            if (defined('SESSION_MAX_ABSOLUTE_TIME') && SESSION_MAX_ABSOLUTE_TIME > 0) {
                $loginTime = strtotime($sessionData['login_time'] ?? '');
                $currentTime = time();
                
                if ($loginTime && ($currentTime - $loginTime) > SESSION_MAX_ABSOLUTE_TIME) {
                    // Sesión excedió tiempo máximo absoluto
                    $sessionManager->destroySession($_SESSION['id'], $_SESSION['session_token']);
                    session_destroy();
                    header('Location: login?error=session_max_time');
                    exit;
                }
            }
        }
    }
}

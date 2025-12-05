<?php
/**
 * ========================================================================
 * CONFIGURACIÓN DEL SISTEMA DE SEGURIDAD
 * ========================================================================
 * 
 * Constantes necesarias para el funcionamiento del sistema de seguridad
 * Agregar al archivo: common/config.php
 * 
 * @version 2.0
 * @date 2025-12-02
 */

// ========================================================================
// BASE DE DATOS
// ========================================================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'puntodeventa_cp');  // ← NOMBRE CORRECTO DE LA BD
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');


// ========================================================================
// REDIS (Sistema de Sesiones y Contadores)
// ========================================================================
define('REDIS_HOST', 'localhost');
define('REDIS_PORT', 6380);  // ← IMPORTANTE: Puerto 6380 (NO 6379 por conflicto en Windows)
define('REDIS_PASSWORD', null);
define('REDIS_TIMEOUT', 5.0);
define('REDIS_READ_TIMEOUT', 30.0);


// ========================================================================
// INTENTOS DE LOGIN
// ========================================================================
define('LOGIN_MAX_ATTEMPTS_TEMP', 5);   // Intentos antes de bloqueo temporal
define('LOGIN_MAX_ATTEMPTS_PERM', 10);  // Intentos antes de bloqueo permanente
define('LOGIN_BLOCK_TIME_MINUTES', 15); // Duración del bloqueo temporal (minutos)


// ========================================================================
// SESIONES
// ========================================================================
define('SESSION_TIMEOUT_SECONDS', 1800);    // 30 minutos (sliding window)
define('SESSION_ALLOW_MULTIPLE', false);    // false = 1 sesión por usuario
define('SESSION_NAME', 'PUNTO_VENTA_SID');  // Nombre de la cookie de sesión


// ========================================================================
// RATE LIMITING (Anti DDoS)
// ========================================================================
define('RATE_LIMIT_IP_MAX_REQUESTS', 20);       // Máximo de requests por IP
define('RATE_LIMIT_IP_WINDOW_SECONDS', 60);     // Ventana de tiempo (segundos)


// ========================================================================
// SECURITY LOGGING
// ========================================================================
define('SECURITY_LOG_DIR', __DIR__ . '/../logs/security/');
define('SECURITY_LOG_ENABLED', true);
define('SECURITY_LOG_RETENTION_DAYS', 90);  // Días para mantener logs


// ========================================================================
// ENCRIPTACIÓN DE CONTRASEÑAS
// ========================================================================
define('PASSWORD_ALGORITHM', PASSWORD_ARGON2ID);
define('PASSWORD_ARGON2_MEMORY', 65536);   // 64 MB
define('PASSWORD_ARGON2_TIME', 4);         // 4 iteraciones
define('PASSWORD_ARGON2_THREADS', 2);      // 2 threads


// ========================================================================
// RUTAS DEL SISTEMA
// ========================================================================
define('BASE_URL', 'http://localhost/proyectos/puntoDeVentaProgramacionSeguraServidor/public_html/');
define('LOGIN_URL', BASE_URL . 'login');
define('ADMIN_URL', BASE_URL . 'admin/');


// ========================================================================
// ZONA HORARIA
// ========================================================================
date_default_timezone_set('America/Mexico_City');


// ========================================================================
// DESARROLLO VS PRODUCCIÓN
// ========================================================================
define('ENVIRONMENT', 'development'); // 'development' o 'production'

if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    define('DEBUG_MODE', true);
} else {
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
    ini_set('display_errors', 0);
    define('DEBUG_MODE', false);
}


// ========================================================================
// DOCKER REDIS (Comando para iniciar)
// ========================================================================
/*
docker run -d \
  --name punto_venta_redis \
  -p 6380:6379 \
  --restart unless-stopped \
  redis:7-alpine

Verificar:
docker ps
docker exec -it punto_venta_redis redis-cli PING
→ Respuesta: PONG
*/


// ========================================================================
// EJEMPLO DE USO EN CÓDIGO
// ========================================================================
/*
// En cualquier archivo PHP:
require_once __DIR__ . '/common/config.php';

// Usar constantes:
$maxAttempts = LOGIN_MAX_ATTEMPTS_TEMP; // 5
$redisPort = REDIS_PORT; // 6380
$dbName = DB_NAME; // puntodeventa_cp
*/

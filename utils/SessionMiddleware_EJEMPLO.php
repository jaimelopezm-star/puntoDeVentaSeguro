<?php
/**
 * EJEMPLO: Cómo agregar validación automática de sesión
 * 
 * Agrega estas líneas al INICIO de cada archivo PHP protegido
 * (después de session_start() pero antes de cualquier HTML)
 */

// ============================================
// OPCIÓN 1: Agregar en plantilla.php (RECOMENDADO)
// ============================================
// En admin/plantilla.php, después de session_start():

/*
session_start();

// Validar sesión automáticamente
require_once __DIR__ . '/../utils/SessionMiddleware.php';
SessionMiddleware::autoValidate('login');

// ... resto del código
*/

// ============================================
// OPCIÓN 2: Agregar en cada módulo individual
// ============================================
// Al inicio de cada archivo en admin/modulos/*.php:

/*
<?php
session_start();
require_once __DIR__ . '/../../utils/SessionMiddleware.php';
SessionMiddleware::autoValidate('../login');
?>
*/

// ============================================
// OPCIÓN 3: Para AJAX (sin redirección)
// ============================================
// Al inicio de archivos AJAX en ajaxcall/*.php:

/*
<?php
session_start();
require_once __DIR__ . '/../utils/SessionMiddleware.php';

$validation = SessionMiddleware::checkOnly();

if (!$validation['valid']) {
    echo json_encode([
        'success' => false,
        'session_expired' => true,
        'message' => 'Sesión expirada'
    ]);
    exit;
}

// ... resto del código AJAX
?>
*/

// ============================================
// CARACTERÍSTICAS
// ============================================
/*
1. Valida que el token en Redis aún existe
2. Renueva automáticamente el TTL (sliding window de 30 min)
3. Hace logout automático si Redis expiró la sesión
4. Registra eventos en security logs
5. Redirige a login con parámetro ?session_expired=1
*/

// ============================================
// CONFIGURACIÓN EN common/config.php
// ============================================
/*
// Tiempo de expiración de sesión (segundos)
define('SESSION_TIMEOUT_SECONDS', 1800); // 30 minutos

// Permitir múltiples sesiones simultáneas
define('SESSION_ALLOW_MULTIPLE', false); // false = 1 sesión por usuario
*/

<?php

/**
 * AJAX Handler para el Panel de Seguridad
 * 
 * Maneja todas las peticiones AJAX del módulo de seguridad
 * 
 * @author Sistema de Seguridad
 * @version 1.0
 * @date 2025-11-21
 */

// Iniciar sesión solo si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar que el usuario esté autenticado y sea administrador
if (!isset($_SESSION['id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'No autenticado'
    ]);
    exit;
}

// Permitir SuperAdmin y Administrador
$perfil = $_SESSION['perfil'] ?? $_SESSION['rol'] ?? '';
if (!in_array($perfil, ['Administrador', 'SuperAdmin'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Acceso denegado. Perfil actual: ' . $perfil
    ]);
    exit;
}

require_once __DIR__ . '/../brules/seguridad.controller.php';

// Obtener la acción solicitada
$action = $_POST['action'] ?? $_GET['action'] ?? null;

if (!$action) {
    echo json_encode([
        'success' => false,
        'message' => 'Acción no especificada'
    ]);
    exit;
}

$controller = new SeguridadController();
$response = [];

try {
    switch ($action) {
        
        case 'listarBloqueados':
            $response = $controller->listarBloqueados();
            break;
            
        case 'desbloquearUsuario':
            $email = $_POST['email'] ?? null;
            $tipo = $_POST['tipo'] ?? null;
            
            if (!$email || !$tipo) {
                $response = [
                    'success' => false,
                    'message' => 'Datos incompletos'
                ];
            } else {
                $adminId = $_SESSION['id'];
                $response = $controller->desbloquearUsuario($email, $tipo, $adminId);
            }
            break;
            
        case 'listarSesiones':
            $response = $controller->listarSesionesActivas();
            break;
            
        case 'cerrarSesion':
            $userId = $_POST['user_id'] ?? null;
            $token = $_POST['token'] ?? null;
            
            if (!$userId || !$token) {
                $response = [
                    'success' => false,
                    'message' => 'Datos incompletos'
                ];
            } else {
                $adminId = $_SESSION['id'];
                $response = $controller->cerrarSesionUsuario($userId, $token, $adminId);
            }
            break;
            
        case 'obtenerLogs':
            $filtros = [
                'fecha_inicio' => $_POST['fecha_inicio'] ?? $_GET['fecha_inicio'] ?? null,
                'fecha_fin' => $_POST['fecha_fin'] ?? $_GET['fecha_fin'] ?? null,
                'tipo_evento' => $_POST['tipo_evento'] ?? $_GET['tipo_evento'] ?? null,
                'email' => $_POST['email'] ?? $_GET['email'] ?? null,
                'ip' => $_POST['ip'] ?? $_GET['ip'] ?? null
            ];
            
            // Eliminar filtros vacíos
            $filtros = array_filter($filtros, function($value) {
                return $value !== null && $value !== '';
            });
            
            $limit = intval($_POST['limit'] ?? $_GET['limit'] ?? 100);
            $offset = intval($_POST['offset'] ?? $_GET['offset'] ?? 0);
            
            $response = $controller->obtenerLogs($filtros, $limit, $offset);
            break;
            
        case 'obtenerMetricas':
            $periodo = $_POST['periodo'] ?? $_GET['periodo'] ?? 'today';
            $response = $controller->obtenerMetricas($periodo);
            break;
            
        case 'limpiarRegistros':
            $dias = intval($_POST['dias'] ?? 30);
            $response = $controller->limpiarRegistrosAntiguos($dias);
            break;
            
        default:
            $response = [
                'success' => false,
                'message' => 'Acción no válida'
            ];
    }
    
} catch (Exception $e) {
    error_log("seguridad.ajax.php Error: " . $e->getMessage());
    $response = [
        'success' => false,
        'message' => 'Error en el servidor: ' . $e->getMessage()
    ];
}

// Enviar respuesta JSON
header('Content-Type: application/json');
echo json_encode($response);


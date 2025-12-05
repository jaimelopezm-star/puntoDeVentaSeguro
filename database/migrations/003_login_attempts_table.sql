-- =====================================================
-- Migración: Tabla de intentos de login
-- Descripción: Almacena intentos fallidos de login para bloqueo de cuentas
-- Autor: Sistema de Seguridad
-- Fecha: 2025-11-21
-- Base de datos: puntodeventa_cp
-- =====================================================

USE puntodeventa_cp;

-- Tabla para rastrear intentos de login fallidos
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    attempt_count INT DEFAULT 1,
    last_attempt DATETIME NOT NULL,
    blocked_until DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_ip (ip_address),
    INDEX idx_last_attempt (last_attempt),
    INDEX idx_blocked_until (blocked_until)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla para bloqueos permanentes (ya existe usuarios_bloqueados, pero la validamos)
CREATE TABLE IF NOT EXISTS usuarios_bloqueados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT DEFAULT NULL,
    email VARCHAR(255) NOT NULL,
    motivo VARCHAR(255) DEFAULT 'Exceso de intentos fallidos',
    ip_address VARCHAR(45) DEFAULT NULL,
    fecha_bloqueo DATETIME DEFAULT CURRENT_TIMESTAMP,
    bloqueado_por INT DEFAULT NULL,
    notas TEXT DEFAULT NULL,
    
    INDEX idx_email (email),
    INDEX idx_usuario_id (usuario_id),
    UNIQUE KEY unique_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comentarios de las tablas
ALTER TABLE login_attempts 
    COMMENT = 'Rastreo de intentos de login fallidos para prevención de fuerza bruta';

ALTER TABLE usuarios_bloqueados 
    COMMENT = 'Lista de usuarios con bloqueo permanente por seguridad';

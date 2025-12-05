-- =====================================================
-- Migración: Tabla de sesiones activas
-- Descripción: Almacena sesiones activas para control de sesión única
-- Autor: Sistema de Seguridad
-- Fecha: 2025-11-21
-- Base de datos: puntodeventa_cp
-- =====================================================

USE puntodeventa_cp;

-- Tabla para sesiones activas
CREATE TABLE IF NOT EXISTS user_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_token VARCHAR(64) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL,
    nombre VARCHAR(255) DEFAULT NULL,
    id_rol INT DEFAULT NULL,
    rol VARCHAR(50) DEFAULT NULL,
    foto VARCHAR(500) DEFAULT NULL,
    ip_address VARCHAR(45) NOT NULL,
    user_agent TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    last_activity DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    
    INDEX idx_user_id (user_id),
    INDEX idx_session_token (session_token),
    INDEX idx_expires_at (expires_at),
    INDEX idx_last_activity (last_activity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Comentario de la tabla
ALTER TABLE user_sessions 
    COMMENT = 'Sesiones activas de usuarios para control de sesión única';

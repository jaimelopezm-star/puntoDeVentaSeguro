-- =====================================================
-- Migración: Crear tabla para intentos de login
-- Propósito: Rastrear intentos fallidos de login con MySQL
-- Fecha: 2025-11-21
-- =====================================================

CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(255) NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `last_attempt` DATETIME NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `expires_at` DATETIME NOT NULL,
    INDEX `idx_email` (`email`),
    INDEX `idx_email_ip` (`email`, `ip_address`),
    INDEX `idx_expires` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Agregar evento para limpiar intentos expirados automáticamente
CREATE EVENT IF NOT EXISTS `cleanup_expired_login_attempts`
ON SCHEDULE EVERY 5 MINUTE
DO
    DELETE FROM `login_attempts` WHERE `expires_at` < NOW();

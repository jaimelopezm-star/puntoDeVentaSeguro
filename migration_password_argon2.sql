-- ========================================================================
-- MIGRATION: Actualizar campo password para soportar Argon2ID
-- Fecha: 2025-11-14
-- Descripción: Cambia el campo password de VARCHAR(50) a VARCHAR(255)
--              para soportar hashes Argon2ID que requieren más espacio
-- ========================================================================

-- IMPORTANTE: Este script modificará la estructura de la tabla usuarios
-- Las contraseñas existentes quedarán inválidas y necesitarán ser reseteadas

USE playa_del_carmenbd;

-- Paso 1: Modificar la longitud del campo password
ALTER TABLE usuarios 
MODIFY COLUMN password VARCHAR(255) DEFAULT NULL;

-- Paso 2: (OPCIONAL) Resetear contraseñas de usuarios de prueba
-- Descomenta las siguientes líneas si deseas establecer contraseñas por defecto
-- NOTA: Las contraseñas se cifrarán automáticamente desde la aplicación PHP

-- UPDATE usuarios 
-- SET password = NULL 
-- WHERE idUsuario > 1; -- Mantener la del superadmin si quieres

-- Paso 3: Verificar el cambio
SELECT 
    COLUMN_NAME,
    DATA_TYPE,
    CHARACTER_MAXIMUM_LENGTH
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_NAME = 'usuarios' 
  AND COLUMN_NAME = 'password'
  AND TABLE_SCHEMA = 'playa_del_carmenbd';

-- ========================================================================
-- NOTAS POST-MIGRACIÓN:
-- ========================================================================
-- 1. Todas las contraseñas existentes en texto plano NO funcionarán
-- 2. Necesitarás resetear las contraseñas de todos los usuarios
-- 3. Puedes crear contraseñas temporales desde el panel de administración
-- 4. Se recomienda implementar un sistema de "Restablecer contraseña"
-- ========================================================================

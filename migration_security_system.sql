-- ========================================================================
-- MIGRATION: Sistema de Seguridad - Bloqueos y Sesiones
-- Fecha: 2025-11-21
-- Descripción: Tabla para gestionar bloqueos permanentes de usuarios
-- ========================================================================

-- IMPORTANTE: Esta migración es SEGURA y no afecta datos existentes
-- Solo crea una nueva tabla para el sistema de seguridad

USE playa_del_carmenbd;

-- ========================================================================
-- 1. TABLA: usuarios_bloqueados
-- ========================================================================

CREATE TABLE IF NOT EXISTS usuarios_bloqueados (
    idBloqueo INT AUTO_INCREMENT PRIMARY KEY,
    idUsuario INT NOT NULL,
    email VARCHAR(100) NOT NULL,
    motivoBloqueo VARCHAR(255) DEFAULT 'Múltiples intentos fallidos de login',
    totalIntentos INT NOT NULL DEFAULT 10,
    fechaBloqueo DATETIME NOT NULL,
    bloqueadoPor ENUM('sistema', 'admin') DEFAULT 'sistema' COMMENT 'sistema=automático, admin=manual',
    idAdminBloqueo INT NULL COMMENT 'ID del admin que bloqueó (si bloqueadoPor=admin)',
    desbloqueadoPor INT NULL COMMENT 'ID del admin que desbloqueó',
    fechaDesbloqueo DATETIME NULL,
    activo TINYINT(1) DEFAULT 1 COMMENT '1=bloqueado, 0=desbloqueado',
    
    -- Índices para optimizar consultas
    INDEX idx_activo_email (activo, email),
    INDEX idx_usuario (idUsuario),
    INDEX idx_fecha_bloqueo (fechaBloqueo),
    
    -- Foreign key (si el usuario se elimina, también su bloqueo)
    FOREIGN KEY (idUsuario) REFERENCES usuarios(idUsuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Bloqueos permanentes de usuarios por seguridad';

-- ========================================================================
-- 2. VERIFICACIÓN
-- ========================================================================

-- Verificar que la tabla se creó correctamente
SELECT 
    TABLE_NAME,
    ENGINE,
    TABLE_ROWS,
    CREATE_TIME
FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_SCHEMA = 'playa_del_carmenbd'
  AND TABLE_NAME = 'usuarios_bloqueados';

-- Ver estructura de la tabla
DESCRIBE usuarios_bloqueados;

-- ========================================================================
-- 3. DATOS DE PRUEBA (OPCIONAL - comentado por defecto)
-- ========================================================================

-- Descomenta si quieres insertar un bloqueo de prueba:
/*
INSERT INTO usuarios_bloqueados 
(idUsuario, email, motivoBloqueo, totalIntentos, fechaBloqueo, bloqueadoPor, activo)
VALUES 
(999, 'usuario_prueba@test.com', 'Prueba del sistema de bloqueo', 10, NOW(), 'sistema', 0);
*/

-- ========================================================================
-- NOTAS POST-MIGRACIÓN
-- ========================================================================

-- 1. Los bloqueos TEMPORALES (15 minutos) se manejan en Redis, NO en esta tabla
-- 2. Esta tabla solo almacena bloqueos PERMANENTES (10+ intentos fallidos)
-- 3. Redis keys usadas:
--    - login:attempts:{email} → contador de intentos
--    - session:user:{userId} → datos de sesión activa
--    - session:token:{token} → índice inverso token→userId
-- 4. Para desbloquear un usuario, el admin actualiza activo=0 y fechaDesbloqueo
-- 5. Los logs de seguridad se guardan en: logs/security/security_events_YYYY-MM.csv

-- ========================================================================
-- ROLLBACK (solo si necesitas deshacer cambios)
-- ========================================================================

-- En caso de error, puedes ejecutar:
-- DROP TABLE IF EXISTS usuarios_bloqueados;

-- ========================================================================
-- FIN DE MIGRACIÓN
-- ========================================================================

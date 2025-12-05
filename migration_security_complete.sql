-- ========================================================================
-- SISTEMA DE SEGURIDAD - PUNTO DE VENTA
-- Script de Migración Completo
-- ========================================================================
-- Fecha: 2025-12-02
-- Versión: 2.0
-- Descripción: Agrega sistema de seguridad con Redis, bloqueos, sesiones
--              y logging de eventos
-- ========================================================================

USE puntodeventa_cp;

-- ========================================================================
-- 1. TABLA: usuarios_bloqueados
-- ========================================================================
-- Almacena bloqueos permanentes de usuarios (10+ intentos fallidos)
-- Los bloqueos temporales se manejan en Redis

CREATE TABLE IF NOT EXISTS usuarios_bloqueados (
    idBloqueo INT AUTO_INCREMENT PRIMARY KEY,
    idUsuario INT NOT NULL,
    email VARCHAR(100) NOT NULL,
    ipAddress VARCHAR(45) NULL COMMENT 'IP del ataque (IPv4 o IPv6)',
    motivoBloqueo VARCHAR(255) DEFAULT 'Exceso de intentos fallidos de login',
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
    UNIQUE KEY unique_user_active (idUsuario, activo),
    
    -- Foreign key
    FOREIGN KEY (idUsuario) REFERENCES usuarios(idUsuario) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Bloqueos permanentes por seguridad';


-- ========================================================================
-- 2. TABLA: login_attempts (OPCIONAL - Solo si usas MySQL para temporales)
-- ========================================================================
-- NOTA: El sistema actual usa Redis para bloqueos temporales
-- Esta tabla es opcional y solo para fallback

CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    attempt_count INT DEFAULT 1,
    total_attempts INT DEFAULT 0,
    last_attempt DATETIME NOT NULL,
    blocked_until DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_blocked (blocked_until),
    INDEX idx_last_attempt (last_attempt)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='Intentos de login fallidos (fallback si Redis no disponible)';


-- ========================================================================
-- 3. ACTUALIZAR TABLA: usuarios
-- ========================================================================
-- Asegurar que las contraseñas usan Argon2ID

-- Verificar si la columna password existe y tiene suficiente longitud
ALTER TABLE usuarios 
MODIFY COLUMN password VARCHAR(255) NOT NULL 
COMMENT 'Hash Argon2ID de la contraseña';

-- Agregar columna ultimoLogin si no existe
ALTER TABLE usuarios 
ADD COLUMN IF NOT EXISTS ultimoLogin DATETIME NULL 
COMMENT 'Última vez que el usuario hizo login exitoso';


-- ========================================================================
-- 4. ÍNDICES ADICIONALES
-- ========================================================================

-- Optimizar búsquedas por email en usuarios
ALTER TABLE usuarios ADD INDEX IF NOT EXISTS idx_email (email);

-- Optimizar búsquedas por estado
ALTER TABLE usuarios ADD INDEX IF NOT EXISTS idx_estatus (estatusUsuario);


-- ========================================================================
-- 5. VERIFICACIÓN DE ESTRUCTURA
-- ========================================================================

-- Verificar tabla usuarios_bloqueados
SELECT 
    COLUMN_NAME, 
    COLUMN_TYPE, 
    IS_NULLABLE, 
    COLUMN_KEY,
    COLUMN_DEFAULT,
    COLUMN_COMMENT
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = 'puntodeventa_cp' 
  AND TABLE_NAME = 'usuarios_bloqueados'
ORDER BY ORDINAL_POSITION;


-- ========================================================================
-- 6. DATOS DE EJEMPLO (OPCIONAL - Para Testing)
-- ========================================================================

-- Ejemplo de usuario bloqueado por el sistema
-- DESCOMENTA SOLO PARA PRUEBAS:

/*
INSERT INTO usuarios_bloqueados 
(idUsuario, email, ipAddress, motivoBloqueo, totalIntentos, fechaBloqueo, bloqueadoPor, activo)
VALUES 
(2, 'test@example.com', '192.168.1.100', 'Exceso de intentos fallidos de login', 10, NOW(), 'sistema', 1);
*/


-- ========================================================================
-- 7. CONFIGURACIÓN DE SEGURIDAD
-- ========================================================================

-- Estas constantes van en common/config.php (PHP), no en MySQL
-- Solo como referencia:

/*
-- Intentos permitidos
define('LOGIN_MAX_ATTEMPTS_TEMP', 5);     // 5 intentos = bloqueo temporal
define('LOGIN_MAX_ATTEMPTS_PERM', 10);    // 10 intentos = bloqueo permanente

-- Tiempos de bloqueo
define('LOGIN_BLOCK_TIME_MINUTES', 15);   // 15 minutos bloqueo temporal

-- Sesiones Redis
define('SESSION_TIMEOUT_SECONDS', 1800);  // 30 minutos (sliding window)
define('SESSION_ALLOW_MULTIPLE', false);  // 1 sesión por usuario

-- Redis
define('REDIS_HOST', 'localhost');
define('REDIS_PORT', 6380);               // Puerto 6380 (no 6379 por conflicto Windows)
define('REDIS_PASSWORD', null);

-- Rate Limiting
define('RATE_LIMIT_IP_MAX_REQUESTS', 20); // 20 requests por IP
define('RATE_LIMIT_IP_WINDOW_SECONDS', 60); // en 60 segundos
*/


-- ========================================================================
-- 8. ESTRUCTURA DE REDIS (Documentación)
-- ========================================================================

/*
KEYS en Redis:

1. CONTADORES DE LOGIN:
   - login:total:{email}          TTL: 24h    (contador acumulativo)
   - login:meta:{email}           TTL: 24h    (metadata: IP, timestamp)
   - login:block:{email}          TTL: 15min  (flag bloqueo temporal)

2. SESIONES:
   - session:user:{userId}        TTL: 30min  (datos de sesión)
   - session:token:{token}        TTL: 30min  (índice inverso)

3. RATE LIMITING:
   - ratelimit:ip:{ip}            TTL: 60s    (contador de requests)

EJEMPLO:
redis> KEYS "login:*"
1) "login:total:user@example.com"
2) "login:meta:user@example.com"
3) "login:block:user@example.com"

redis> HGETALL "session:user:2"
1) "session_token"
2) "abc123..."
3) "email"
4) "sebas@gmail.com"
5) "nombre"
6) "Sebastian"
...
*/


-- ========================================================================
-- 9. DIRECTORIO DE LOGS (Crear manualmente)
-- ========================================================================

/*
Crear estos directorios en el servidor:

public_html/
└── logs/
    └── security/
        ├── security_events_2025-12.csv
        └── [archivos mensuales automáticos]

Permisos: 755 (rwxr-xr-x)
Propietario: www-data o usuario Apache/PHP
*/


-- ========================================================================
-- 10. LIMPIEZA DE DATOS ANTIGUOS (Mantenimiento)
-- ========================================================================

-- Script de limpieza (ejecutar periódicamente con cron)

-- Limpiar intentos fallidos antiguos (más de 30 días)
-- DESCOMENTA PARA EJECUTAR:
/*
DELETE FROM login_attempts 
WHERE last_attempt < DATE_SUB(NOW(), INTERVAL 30 DAY)
  AND (blocked_until IS NULL OR blocked_until < NOW());
*/

-- Limpiar bloqueos desbloqueados antiguos (más de 90 días)
/*
DELETE FROM usuarios_bloqueados 
WHERE activo = 0 
  AND fechaDesbloqueo < DATE_SUB(NOW(), INTERVAL 90 DAY);
*/


-- ========================================================================
-- 11. QUERIES ÚTILES PARA ADMINISTRACIÓN
-- ========================================================================

-- Ver usuarios bloqueados actualmente
SELECT 
    ub.idBloqueo,
    u.nombreUsuario,
    ub.email,
    ub.ipAddress,
    ub.totalIntentos,
    ub.fechaBloqueo,
    ub.motivoBloqueo,
    ub.bloqueadoPor
FROM usuarios_bloqueados ub
LEFT JOIN usuarios u ON ub.idUsuario = u.idUsuario
WHERE ub.activo = 1
ORDER BY ub.fechaBloqueo DESC;

-- Ver historial de bloqueos de un usuario
SELECT 
    idBloqueo,
    fechaBloqueo,
    fechaDesbloqueo,
    totalIntentos,
    motivoBloqueo,
    CASE WHEN activo = 1 THEN 'Activo' ELSE 'Inactivo' END as estado
FROM usuarios_bloqueados
WHERE email = 'usuario@example.com'
ORDER BY fechaBloqueo DESC;

-- Estadísticas de seguridad
SELECT 
    COUNT(*) as total_bloqueos,
    SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) as bloqueos_activos,
    SUM(CASE WHEN bloqueadoPor = 'sistema' THEN 1 ELSE 0 END) as bloqueos_automaticos,
    SUM(CASE WHEN bloqueadoPor = 'admin' THEN 1 ELSE 0 END) as bloqueos_manuales
FROM usuarios_bloqueados;


-- ========================================================================
-- 12. ROLLBACK (En caso de necesitar deshacer cambios)
-- ========================================================================

/*
-- PRECAUCIÓN: Esto eliminará TODAS las tablas de seguridad

-- Eliminar tabla de bloqueos permanentes
DROP TABLE IF EXISTS usuarios_bloqueados;

-- Eliminar tabla de intentos fallidos
DROP TABLE IF EXISTS login_attempts;

-- Eliminar columna ultimoLogin de usuarios (opcional)
ALTER TABLE usuarios DROP COLUMN IF EXISTS ultimoLogin;

-- Limpiar Redis
-- Ejecutar en terminal: docker exec -it punto_venta_redis redis-cli FLUSHDB
*/


-- ========================================================================
-- FIN DEL SCRIPT DE MIGRACIÓN
-- ========================================================================

-- Verificación final
SELECT 'Script de migración completado exitosamente' as Estado;
SELECT COUNT(*) as TablaCreada FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_SCHEMA = 'puntodeventa_cp' AND TABLE_NAME = 'usuarios_bloqueados';

SHOW WARNINGS;

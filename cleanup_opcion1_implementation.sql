-- ============================================================================
-- Script de Limpieza para Implementación de Opción 1
-- ============================================================================
-- Fecha: 2025-12-03
-- Descripción: Limpia datos inconsistentes después de implementar Opción 1
--              (Un usuario = Un tipo de bloqueo)
-- ============================================================================

USE puntoVenta;

-- ============================================================================
-- PASO 1: Ver estado actual de bloqueos
-- ============================================================================

-- Contar bloqueos permanentes activos
SELECT 'Bloqueos Permanentes Activos' as tipo, COUNT(*) as cantidad
FROM usuarios_bloqueados
WHERE activo = 1;

-- Contar bloqueos temporales en login_attempts
SELECT 'Bloqueos Temporales en login_attempts' as tipo, COUNT(*) as cantidad
FROM login_attempts
WHERE blocked_until IS NOT NULL AND blocked_until > NOW();

-- Ver usuarios con AMBOS tipos de bloqueo (inconsistencia)
SELECT 
    'Usuarios con Doble Bloqueo' as tipo,
    COUNT(DISTINCT ub.email) as cantidad
FROM usuarios_bloqueados ub
INNER JOIN login_attempts la ON ub.email = la.email
WHERE ub.activo = 1
  AND la.blocked_until IS NOT NULL 
  AND la.blocked_until > NOW();

-- ============================================================================
-- PASO 2: Limpiar registros temporales de usuarios con bloqueo permanente
-- ============================================================================

-- Ver qué se va a eliminar (PREVIEW)
SELECT 
    la.email,
    la.ip_address,
    la.blocked_until as 'Bloqueo Temporal Expira',
    ub.fechaBloqueo as 'Bloqueo Permanente Desde',
    'SERÁ ELIMINADO' as accion
FROM login_attempts la
INNER JOIN usuarios_bloqueados ub ON la.email = ub.email
WHERE ub.activo = 1
  AND (la.blocked_until IS NOT NULL OR la.attempt_count > 0);

-- EJECUTAR LIMPIEZA (descomentar para ejecutar)
DELETE la
FROM login_attempts la
INNER JOIN usuarios_bloqueados ub ON la.email = ub.email
WHERE ub.activo = 1;

-- ============================================================================
-- PASO 3: Limpiar duplicados en usuarios_bloqueados (mantener solo el más reciente)
-- ============================================================================

-- Ver duplicados que se van a desactivar
SELECT 
    ub1.email,
    ub1.idBloqueo as 'ID Duplicado',
    ub1.fechaBloqueo as 'Fecha Duplicado',
    ub2.max_id as 'ID a Mantener',
    'SERÁ DESACTIVADO' as accion
FROM usuarios_bloqueados ub1
INNER JOIN (
    SELECT email, MAX(idBloqueo) as max_id
    FROM usuarios_bloqueados
    WHERE activo = 1
    GROUP BY email
    HAVING COUNT(*) > 1
) ub2 ON ub1.email = ub2.email
WHERE ub1.activo = 1
  AND ub1.idBloqueo < ub2.max_id;

-- EJECUTAR: Desactivar duplicados (descomentar para ejecutar)
UPDATE usuarios_bloqueados ub1
INNER JOIN (
    SELECT email, MAX(idBloqueo) as max_id
    FROM usuarios_bloqueados
    WHERE activo = 1
    GROUP BY email
    HAVING COUNT(*) > 1
) ub2 ON ub1.email = ub2.email
SET ub1.activo = 0, 
    ub1.fechaDesbloqueo = NOW()
WHERE ub1.activo = 1
  AND ub1.idBloqueo < ub2.max_id;

-- ============================================================================
-- PASO 4: Verificación final
-- ============================================================================

-- Verificar que no hay duplicados activos
SELECT 
    email, 
    COUNT(*) as cantidad,
    GROUP_CONCAT(idBloqueo) as ids
FROM usuarios_bloqueados
WHERE activo = 1
GROUP BY email
HAVING COUNT(*) > 1;

-- Verificar que no hay dobles bloqueos
SELECT 
    'Usuarios con Doble Bloqueo (debe ser 0)' as verificacion,
    COUNT(DISTINCT ub.email) as cantidad
FROM usuarios_bloqueados ub
INNER JOIN login_attempts la ON ub.email = la.email
WHERE ub.activo = 1;

-- Resumen final
SELECT 'Bloqueos Permanentes' as tipo, COUNT(*) as cantidad
FROM usuarios_bloqueados WHERE activo = 1
UNION ALL
SELECT 'Bloqueos Temporales' as tipo, COUNT(*) as cantidad
FROM login_attempts WHERE blocked_until > NOW()
UNION ALL
SELECT 'Total Usuarios Bloqueados' as tipo, 
       COUNT(DISTINCT email) as cantidad
FROM (
    SELECT email FROM usuarios_bloqueados WHERE activo = 1
    UNION
    SELECT email FROM login_attempts WHERE blocked_until > NOW()
) t;

-- ============================================================================
-- PASO 5 (OPCIONAL): Agregar índice único para prevenir futuros duplicados
-- ============================================================================

-- Verificar si el índice ya existe
SELECT 
    COUNT(*) as existe_indice
FROM information_schema.statistics 
WHERE table_schema = 'puntoVenta' 
  AND table_name = 'usuarios_bloqueados' 
  AND index_name = 'idx_email_activo_unique';

-- Crear índice único si no existe (descomentar para ejecutar)
-- NOTA: Solo después de limpiar duplicados
/*
ALTER TABLE usuarios_bloqueados 
ADD UNIQUE INDEX idx_email_activo_unique (email, activo);
*/

-- ============================================================================
-- NOTAS IMPORTANTES:
-- ============================================================================
-- 1. Este script NO elimina registros de usuarios_bloqueados, solo los marca 
--    como activo=0 para mantener historial completo
-- 
-- 2. Los registros de login_attempts SÍ se eliminan porque son temporales
--    y ya están registrados en los logs CSV de seguridad
--
-- 3. Redis NO necesita limpieza desde SQL, se limpia automáticamente por:
--    - TTL automático (expiración)
--    - Código PHP actualizado
--
-- 4. Ejecutar PASO 1 primero para ver el estado actual
-- 5. Revisar los PREVIEW antes de ejecutar DELETE/UPDATE
-- 6. El índice único (PASO 5) es opcional pero recomendado
-- ============================================================================

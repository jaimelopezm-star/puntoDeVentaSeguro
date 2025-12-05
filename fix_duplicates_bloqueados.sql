-- ============================================================================
-- Script para eliminar duplicados en usuarios_bloqueados
-- ============================================================================
-- Fecha: 2025-12-03
-- Descripción: Elimina registros duplicados dejando solo el más reciente
--              por email y activo=1
-- ============================================================================

USE puntoVenta;

-- Paso 1: Ver duplicados existentes
SELECT 
    email, 
    COUNT(*) as cantidad,
    GROUP_CONCAT(idBloqueo ORDER BY fechaBloqueo DESC) as ids
FROM usuarios_bloqueados
WHERE activo = 1
GROUP BY email
HAVING COUNT(*) > 1;

-- Paso 2: Desactivar duplicados (mantener solo el más reciente)
UPDATE usuarios_bloqueados ub1
SET activo = 0, 
    fechaDesbloqueo = NOW(),
    desbloqueadoPor = NULL
WHERE activo = 1
  AND EXISTS (
    SELECT 1 
    FROM (
        SELECT email, MAX(idBloqueo) as max_id
        FROM usuarios_bloqueados
        WHERE activo = 1
        GROUP BY email
        HAVING COUNT(*) > 1
    ) ub2
    WHERE ub1.email = ub2.email
      AND ub1.idBloqueo < ub2.max_id
  );

-- Paso 3: Verificar que no hay duplicados
SELECT 
    email, 
    COUNT(*) as cantidad
FROM usuarios_bloqueados
WHERE activo = 1
GROUP BY email
HAVING COUNT(*) > 1;

-- Paso 4 (OPCIONAL): Agregar índice único para prevenir futuros duplicados
-- NOTA: Solo ejecutar si no existe el índice
-- ALTER TABLE usuarios_bloqueados 
-- ADD UNIQUE INDEX idx_email_activo (email, activo);

-- ============================================================================
-- NOTAS:
-- - Este script marca duplicados como activo=0 en lugar de eliminarlos
-- - Se mantiene el historial completo de bloqueos
-- - Solo se mantiene activo el bloqueo más reciente por email
-- - El índice único comentado al final previene duplicados futuros
-- ============================================================================

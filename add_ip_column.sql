-- Agregar columna ipAddress a usuarios_bloqueados
ALTER TABLE usuarios_bloqueados 
ADD COLUMN ipAddress VARCHAR(45) NULL AFTER email 
COMMENT 'Dirección IP del intento de ataque (IPv4 o IPv6)';

-- Verificar
DESCRIBE usuarios_bloqueados;

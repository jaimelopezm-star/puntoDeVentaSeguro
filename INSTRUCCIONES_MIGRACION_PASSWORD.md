# 🔐 Migración a Contraseñas Cifradas con Argon2ID

## ✅ Cambios Implementados

Se ha actualizado el sistema para cifrar contraseñas usando **PASSWORD_ARGON2ID**, el algoritmo más seguro disponible en PHP.

### Archivos Modificados:

1. ✅ **migration_password_argon2.sql** - Script de migración de base de datos
2. ✅ **database/usuarios.model.php** - Cifrado en creación y edición
3. ✅ **brules/usuarios.controller.php** - Verificación con password_verify()
4. ✅ **ajaxcall/usuarios.ajax.php** - Manejo opcional de password en edición
5. ✅ **js/usuarios.js** - Lógica para no enviar password vacío
6. ✅ **admin/modulos/usuarios.php** - Placeholder mejorado en formulario

---

## 📋 Pasos para Aplicar la Migración

### 1️⃣ Ejecutar el Script de Base de Datos

Abre phpMyAdmin o tu cliente MySQL y ejecuta:

```bash
# Desde la línea de comandos
mysql -u root -p nombre_de_tu_base_de_datos < migration_password_argon2.sql

# O manualmente desde phpMyAdmin:
# - Abre el archivo migration_password_argon2.sql
# - Copia y pega el contenido en la pestaña SQL
# - Ejecuta
```

Esto cambiará el campo `password` de `VARCHAR(50)` a `VARCHAR(255)`.

### 2️⃣ Resetear Contraseñas de Usuarios

**IMPORTANTE:** Todas las contraseñas existentes dejarán de funcionar porque estaban en texto plano.

Tienes 3 opciones:

#### Opción A: Resetear manualmente desde el panel de admin
1. Inicia sesión con el superadmin (si tiene problemas, ve a Opción B)
2. Ve a la sección de Usuarios
3. Edita cada usuario y establece una nueva contraseña
4. Las contraseñas se cifrarán automáticamente

#### Opción B: Resetear el superadmin directamente en BD
```sql
-- Cambiar la contraseña del superadmin a "nuevaPass123"
-- El hash se generará automáticamente desde la app

-- Primero, genera un hash temporal desde PHP:
-- php -r "echo password_hash('nuevaPass123', PASSWORD_ARGON2ID);"

-- O actualiza el usuario para crear una nueva contraseña desde el panel
UPDATE usuarios 
SET password = NULL 
WHERE idUsuario = 1;

-- Luego intenta iniciar sesión y la app te pedirá resetearla
```

#### Opción C: Script de reseteo masivo (recomendado para producción)
```sql
-- Establecer contraseña temporal "Temporal123!" para todos los usuarios
-- NOTA: Necesitas generar el hash desde PHP primero

-- Genera el hash ejecutando en terminal:
-- php -r "echo password_hash('Temporal123!', PASSWORD_ARGON2ID);"

-- Ejemplo de hash generado:
UPDATE usuarios 
SET password = '$argon2id$v=19$m=65536,t=4,p=1$BASE64SALT$BASE64HASH'
WHERE idUsuario > 1;
```

### 3️⃣ Verificar PHP

Asegúrate de tener PHP 7.3 o superior para soporte de Argon2ID:

```bash
php -v
```

Si no está disponible Argon2ID, el código usará automáticamente `PASSWORD_DEFAULT` (bcrypt).

### 4️⃣ Probar el Sistema

1. **Crear nuevo usuario:** Ve al panel y crea un usuario de prueba
2. **Iniciar sesión:** Verifica que el login funcione
3. **Editar usuario sin cambiar password:** Debería mantener el password actual
4. **Editar usuario cambiando password:** Debería actualizar correctamente

---

## 🔍 Verificación en Base de Datos

Después de crear un usuario, verifica que la contraseña esté cifrada:

```sql
SELECT idUsuario, nombreUsuario, email, 
       LEFT(password, 30) as password_hash_preview 
FROM usuarios 
WHERE idUsuario > 1
LIMIT 5;
```

Deberías ver algo como:
```
$argon2id$v=19$m=65536,t=4,p=...
```

---

## 🛡️ Características de Seguridad Implementadas

### ✅ Argon2ID
- Resistente a ataques de fuerza bruta
- Protección contra ataques de canal lateral
- Ganador del Password Hashing Competition 2015

### ✅ Password NO se muestra al editar
- El campo de password queda vacío al editar usuario
- Solo se actualiza si se proporciona una nueva contraseña

### ✅ Validación
- Mínimo 6 caracteres (puedes aumentarlo)
- Se recomienda añadir validación de complejidad

---

## 📝 Recomendaciones Adicionales

### 1. Aumentar Requisitos de Contraseña
Edita en `js/usuarios.js`:

```javascript
nuevoPassword: { 
    required: true, 
    minlength: 8,  // Cambiar de 6 a 8 o más
    // Añadir validación de complejidad
}
```

### 2. Implementar "Olvidé mi Contraseña"
- Generar token temporal
- Enviar por email
- Permitir reseteo seguro

### 3. Expiración de Contraseñas
- Forzar cambio cada 90 días
- Guardar fecha de último cambio

### 4. Historial de Contraseñas
- Evitar reutilización de últimas 5 contraseñas
- Guardar hashes anteriores

### 5. Bloqueo por Intentos Fallidos
- Bloquear cuenta después de 5 intentos
- Implementar CAPTCHA

---

## 🚨 Troubleshooting

### Error: "PASSWORD_ARGON2ID not supported"
**Solución:** Actualiza PHP a 7.3+ o el código usará bcrypt automáticamente.

### Error al iniciar sesión después de la migración
**Causa:** Contraseñas antiguas en texto plano no coinciden.
**Solución:** Resetea las contraseñas desde phpMyAdmin o el panel admin.

### El campo password sigue siendo VARCHAR(50)
**Solución:** Ejecuta manualmente:
```sql
ALTER TABLE usuarios MODIFY COLUMN password VARCHAR(255);
```

---

## 📞 Soporte

Si tienes problemas con la migración, verifica:
1. ✅ PHP 7.3 o superior instalado
2. ✅ Script SQL ejecutado correctamente
3. ✅ Contraseñas reseteadas para usuarios existentes
4. ✅ Cache del navegador limpiado

---

**Fecha de implementación:** 14 de Noviembre, 2025
**Algoritmo:** PASSWORD_ARGON2ID (PHP 7.3+)
**Longitud de hash:** ~96 caracteres

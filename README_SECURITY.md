# 🔐 Sistema de Seguridad - Punto de Venta

## 📋 Resumen de Cambios

Sistema completo de autenticación y seguridad con:
- ✅ Bloqueos temporales (5 intentos = 15 min)
- ✅ Bloqueos permanentes (10 intentos = requiere admin)
- ✅ Sesiones únicas con Redis (1 usuario = 1 sesión)
- ✅ Sliding window (30 min de inactividad)
- ✅ Logout automático al expirar sesión
- ✅ Logging de eventos de seguridad (CSV)
- ✅ Panel de administración con 4 tabs
- ✅ Rate limiting anti-DDoS
- ✅ Contraseñas con Argon2ID

---

## 🚀 Instalación Rápida

### 1. Base de Datos MySQL

```bash
# Opción A: Desde phpMyAdmin
# - Abrir phpMyAdmin
# - Seleccionar base de datos: puntodeventa_cp
# - Ir a pestaña "SQL"
# - Pegar contenido de: migration_security_complete.sql
# - Click en "Continuar"

# Opción B: Desde línea de comandos
cd c:\xampp\mysql\bin
.\mysql.exe -u root puntodeventa_cp < "C:\ruta\a\migration_security_complete.sql"
```

### 2. Docker Redis

```bash
# Iniciar contenedor Redis
docker run -d \
  --name punto_venta_redis \
  -p 6380:6379 \
  --restart unless-stopped \
  redis:7-alpine

# Verificar
docker ps
docker exec -it punto_venta_redis redis-cli PING
# Respuesta esperada: PONG
```

### 3. Configuración PHP

```bash
# Editar: common/config.php
# Agregar constantes desde: config_security_reference.php

# IMPORTANTE: Verificar estos valores
define('DB_NAME', 'puntodeventa_cp');  # ← Nombre de tu BD
define('REDIS_PORT', 6380);            # ← Puerto 6380 (NO 6379)
```

### 4. Crear Directorio de Logs

```bash
# Windows (PowerShell)
New-Item -Path "C:\xampp\htdocs\proyectos\puntoDeVentaProgramacionSeguraServidor\public_html\logs\security" -ItemType Directory -Force

# Linux/Mac
mkdir -p public_html/logs/security
chmod 755 public_html/logs/security
```

### 5. Instalar Predis (Composer)

```bash
cd public_html
composer require predis/predis:^2.0
```

### 6. Verificación

```bash
# 1. Acceder al sistema
http://localhost/proyectos/puntoDeVentaProgramacionSeguraServidor/public_html/login

# 2. Login con credenciales correctas
# 3. Ir a: Panel de Seguridad (menú lateral)
# 4. Verificar tabs:
#    - Usuarios Bloqueados
#    - Sesiones Activas
#    - Logs de Seguridad
#    - Métricas
```

---

## 📁 Archivos Nuevos/Modificados

### Archivos Nuevos (utils/)
```
utils/
├── LoginAttempts.php           # Control de intentos fallidos
├── SessionManager.php          # Gestión de sesiones Redis
├── SessionMiddleware.php       # Validación automática
├── SecurityLogger.php          # Logs de eventos
└── RedisConnection.php         # Singleton Redis
```

### Archivos Nuevos (brules/)
```
brules/
└── seguridad.controller.php    # Controller del panel
```

### Archivos Nuevos (ajaxcall/)
```
ajaxcall/
└── seguridad.ajax.php          # Endpoints AJAX
```

### Archivos Nuevos (admin/modulos/)
```
admin/modulos/
└── seguridad.php               # Panel de administración
```

### Archivos Nuevos (js/)
```
js/
└── seguridad.js                # Frontend del panel
```

### Archivos Modificados
```
brules/
└── usuarios.controller.php     # Integración LoginAttempts + SessionManager

admin/modulos/
├── login.php                   # Detección de bloqueos + disable button
├── menu.php                    # Link "Seguridad"
└── salir.php                   # Integración SessionManager

admin/
└── plantilla.php               # Ruta "seguridad" permitida

common/
└── config.php                  # Constantes de seguridad
```

---

## 🗄️ Estructura de la Base de Datos

### Tabla: usuarios_bloqueados
```sql
idBloqueo          INT          PRIMARY KEY AUTO_INCREMENT
idUsuario          INT          FK a usuarios(idUsuario)
email              VARCHAR(100) Email del usuario
ipAddress          VARCHAR(45)  IP del ataque
motivoBloqueo      VARCHAR(255) Razón del bloqueo
totalIntentos      INT          Cantidad de intentos
fechaBloqueo       DATETIME     Cuándo se bloqueó
bloqueadoPor       ENUM         'sistema' o 'admin'
idAdminBloqueo     INT          ID del admin (si manual)
desbloqueadoPor    INT          ID del admin que desbloqueó
fechaDesbloqueo    DATETIME     Cuándo se desbloqueó
activo             TINYINT(1)   1=bloqueado, 0=desbloqueado
```

### Tabla: login_attempts (Opcional)
Solo si Redis no está disponible (fallback).

---

## 🔑 Redis Keys

### Estructura de Keys
```redis
# Contadores de intentos fallidos
login:total:{email}        # TTL: 24h  - Contador acumulativo
login:meta:{email}         # TTL: 24h  - Metadata (IP, timestamp)
login:block:{email}        # TTL: 15m  - Flag bloqueo temporal

# Sesiones de usuarios
session:user:{userId}      # TTL: 30m  - Datos de sesión
session:token:{token}      # TTL: 30m  - Índice inverso

# Rate limiting por IP
ratelimit:ip:{ipAddress}   # TTL: 60s  - Contador requests
```

### Comandos Útiles Redis
```bash
# Ver todas las sesiones
docker exec -it punto_venta_redis redis-cli KEYS "session:*"

# Ver contadores de login
docker exec -it punto_venta_redis redis-cli KEYS "login:*"

# Ver datos de una sesión
docker exec -it punto_venta_redis redis-cli HGETALL "session:user:2"

# Eliminar sesión manualmente
docker exec -it punto_venta_redis redis-cli DEL "session:user:2"

# Limpiar todo Redis (¡CUIDADO!)
docker exec -it punto_venta_redis redis-cli FLUSHDB
```

---

## 🔄 Flujo de Seguridad

### Login Exitoso
```
1. Usuario ingresa email + password ✅
2. Verificar en MySQL (usuarios)
3. Validar con password_verify()
4. LoginAttempts::clearAttempts()  ← Limpiar Redis
5. SessionManager::createSession() ← Crear en Redis
6. Guardar token en $_SESSION
7. Redirigir a dashboard
```

### Login Fallido
```
1. Usuario ingresa credenciales incorrectas ❌
2. LoginAttempts::recordFailedAttempt()
3. Redis INCR login:total:{email}
4. Si total == 5:
   → Redis SETEX login:block:{email} 900 (15 min)
   → Mostrar "Bloqueado temporalmente"
   → Deshabilitar botón login
5. Si total == 10:
   → INSERT INTO usuarios_bloqueados
   → Redis DEL login:*
   → Mostrar "Bloqueado permanentemente"
```

### Validación de Sesión (Cada Request)
```
1. Usuario accede a página protegida
2. SessionMiddleware::autoValidate()
3. Verificar $_SESSION['session_token']
4. Redis GET session:token:{token}
5. Si existe:
   → Redis EXPIRE (renovar TTL 30 min)
   → Continuar request
6. Si NO existe:
   → session_destroy()
   → Redirigir a login
```

---

## 📊 Panel de Administración

### Tab 1: Usuarios Bloqueados
- Lista bloqueos temporales (Redis) y permanentes (MySQL)
- Botón "Desbloquear" para cada usuario
- Filtros por tipo y búsqueda

### Tab 2: Sesiones Activas
- Lista todas las sesiones en Redis
- Muestra: usuario, IP, navegador, tiempo activo
- Botón "Cerrar Sesión" (force logout)

### Tab 3: Logs de Seguridad
- Eventos registrados en CSV
- Filtros: fecha, tipo evento, email, IP
- Export a CSV

### Tab 4: Métricas
- Gráficos con Chart.js
- Intentos fallidos por día
- IPs con más intentos
- Tipos de eventos

---

## 🧪 Testing

### Probar Bloqueo Temporal (5 intentos)
```
1. Ir a login
2. Intentar 5 veces con contraseña incorrecta
3. Verificar mensaje: "Cuenta bloqueada temporalmente"
4. Verificar botón "Bloqueado" (disabled)
5. Esperar 15 minutos O desbloquear desde panel
6. Verificar que se puede intentar de nuevo
```

### Probar Bloqueo Permanente (10 intentos)
```
1. Limpiar contador: docker exec -it punto_venta_redis redis-cli DEL "login:total:user@test.com"
2. Intentar 10 veces con contraseña incorrecta
3. Verificar mensaje: "Cuenta bloqueada permanentemente"
4. Verificar en panel → Tab "Usuarios Bloqueados"
5. Verificar en MySQL:
   SELECT * FROM usuarios_bloqueados WHERE email = 'user@test.com';
```

### Probar Logout Automático
```
1. Hacer login exitoso
2. Verificar en panel → Tab "Sesiones Activas"
3. Eliminar sesión desde Redis:
   docker exec -it punto_venta_redis redis-cli DEL "session:user:TU_ID"
4. Recargar cualquier página
5. Verificar redirección a login
```

---

## 🛠️ Mantenimiento

### Limpieza Periódica (Cron)
```bash
# Cada día a las 3 AM
0 3 * * * cd /path/to/project && php scripts/cleanup_old_data.php
```

### Script de Limpieza
```sql
-- Eliminar intentos antiguos (30+ días)
DELETE FROM login_attempts 
WHERE last_attempt < DATE_SUB(NOW(), INTERVAL 30 DAY);

-- Eliminar bloqueos desbloqueados antiguos (90+ días)
DELETE FROM usuarios_bloqueados 
WHERE activo = 0 
  AND fechaDesbloqueo < DATE_SUB(NOW(), INTERVAL 90 DAY);
```

### Backup de Logs
```bash
# Comprimir logs antiguos
cd public_html/logs/security
tar -czf security_logs_2025-11.tar.gz security_events_2025-11.csv
rm security_events_2025-11.csv
```

---

## 🐛 Troubleshooting

### Redis no conecta
```bash
# Verificar contenedor
docker ps -a

# Reiniciar contenedor
docker restart punto_venta_redis

# Ver logs
docker logs punto_venta_redis

# Verificar puerto
netstat -ano | findstr "6380"
```

### Error "Class 'Predis\Client' not found"
```bash
cd public_html
composer install
# O
composer require predis/predis:^2.0
```

### Sesiones no aparecen en panel
```bash
# Verificar Redis
docker exec -it punto_venta_redis redis-cli KEYS "session:*"

# Si está vacío, hacer login y revisar error_log.txt
tail -f public_html/error_log.txt
```

### Panel no muestra bloqueos permanentes
```sql
-- Verificar datos en MySQL
SELECT * FROM usuarios_bloqueados WHERE activo = 1;

-- Verificar columna ipAddress existe
DESCRIBE usuarios_bloqueados;
```

---

## 📞 Soporte

Si encuentras errores, revisa:
1. `public_html/error_log.txt`
2. Logs de Apache: `C:\xampp\apache\logs\error.log`
3. Consola del navegador (F12)
4. Redis logs: `docker logs punto_venta_redis`

---

**Versión:** 2.0  
**Fecha:** 2025-12-02  
**Autor:** Sistema de Seguridad  

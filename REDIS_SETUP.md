# 🐳 Configuración de Redis con Docker

## 📋 Requisitos previos

- Docker Desktop instalado en Windows
- Puerto 6379 disponible

## 🚀 Iniciar Redis

### 1. Abrir PowerShell en la carpeta del proyecto

```powershell
cd c:\xampp\htdocs\proyectos\puntoDeVentaProgramacionSeguraServidor\public_html
```

### 2. Iniciar Redis con Docker Compose

```powershell
docker-compose up -d
```

Este comando:
- Descarga la imagen de Redis (primera vez)
- Crea un contenedor llamado `punto_venta_redis`
- Inicia Redis en el puerto 6379
- Habilita persistencia de datos

### 3. Verificar que Redis está corriendo

```powershell
docker ps
```

Deberías ver algo como:
```
CONTAINER ID   IMAGE            STATUS         PORTS                    NAMES
abc123def456   redis:7-alpine   Up 2 minutes   0.0.0.0:6379->6379/tcp   punto_venta_redis
```

### 4. Probar conexión a Redis

```powershell
docker exec -it punto_venta_redis redis-cli ping
```

Debería responder: `PONG`

## 🛠️ Comandos útiles

### Ver logs de Redis
```powershell
docker logs punto_venta_redis
```

### Ver logs en tiempo real
```powershell
docker logs -f punto_venta_redis
```

### Conectarse al CLI de Redis
```powershell
docker exec -it punto_venta_redis redis-cli
```

Dentro del CLI puedes usar:
```redis
PING                          # Verificar conexión
INFO                          # Información del servidor
KEYS *                        # Ver todas las keys (solo en desarrollo)
HGETALL session:user:7        # Ver datos de una sesión
GET session:token:abc123...   # Obtener userId por token
FLUSHALL                      # Limpiar TODA la base de datos (¡cuidado!)
```

### Detener Redis
```powershell
docker-compose stop
```

### Detener y eliminar contenedor
```powershell
docker-compose down
```

### Detener y eliminar INCLUYENDO datos persistidos
```powershell
docker-compose down -v
```

### Reiniciar Redis
```powershell
docker-compose restart
```

## 📊 Monitoreo

### Ver estadísticas en tiempo real
```powershell
docker exec -it punto_venta_redis redis-cli --stat
```

### Ver comandos ejecutándose
```powershell
docker exec -it punto_venta_redis redis-cli MONITOR
```

### Ver uso de memoria
```powershell
docker exec -it punto_venta_redis redis-cli INFO memory
```

## 🔐 Seguridad (Producción)

Si vas a desplegar en producción, edita `redis.conf`:

```conf
# Descomentar y establecer contraseña
requirepass tu_password_super_seguro_123

# Deshabilitar comandos peligrosos
rename-command CONFIG ""
rename-command FLUSHDB ""
rename-command FLUSHALL ""
```

Luego reinicia:
```powershell
docker-compose restart
```

Y en `common/config.php`:
```php
define('REDIS_PASSWORD', 'tu_password_super_seguro_123');
```

## 📂 Persistencia de datos

Redis guardará los datos en:
- **RDB snapshots:** Cada 15 minutos si hay cambios
- **AOF log:** Cada segundo (appendonly.aof)

Los datos persisten en el volumen Docker `redis_data`, así que aunque reinicies el contenedor, no perderás las sesiones.

## 🐛 Troubleshooting

### Error: "Port 6379 already in use"
Otro servicio está usando el puerto. Opciones:
1. Detener el otro servicio
2. Cambiar puerto en `docker-compose.yml`: `"6380:6379"`

### Error: "Cannot connect to Docker daemon"
Docker Desktop no está corriendo. Inícialo desde el menú de Windows.

### Redis no guarda datos
Verifica permisos del volumen:
```powershell
docker volume inspect redis_data
```

## 🎯 Próximos pasos

1. ✅ Redis corriendo
2. ⏭️ Instalar Predis: `composer require predis/predis`
3. ⏭️ Ejecutar script SQL para tabla `usuarios_bloqueados`
4. ⏭️ Configurar clases PHP de seguridad

# Reporte de Arquitectura y Diseño del Sistema

## 1. Resumen Ejecutivo
"ComandaPerfecta" es un sistema de Punto de Venta (POS) y control de inventarios especializado en verdulerías y abarrotes. Está diseñado para operar con múltiples usuarios y roles, garantizando trazabilidad de operaciones (ventas, entradas, salidas), control de existencias, y mecanismos de seguridad (candados, bloqueos, auditoría). El sistema implementa una arquitectura cliente-servidor clásica con un patrón Modelo–Vista–Controlador (MVC) extendido con capas utilitarias, middleware y servicios (Redis) para sesiones y rate limiting.

- Dominio: POS de retail con énfasis en perecederos.
- Usuarios: Múltiples perfiles (SuperAdmin, Administrador, Operador, Cajero).
- Objetivos: Rapidez de operación, integridad de datos, seguridad, trazabilidad y métricas de desempeño.

## 2. Arquitectura Cliente–Servidor
El sistema sigue el modelo cliente-servidor:
- Cliente: Navegador web (UI HTML/CSS/JS) con interacciones dinámicas vía AJAX.
- Servidor: PHP (controladores y modelos) sobre Apache/XAMPP, con MySQL como base de datos relacional y Redis como almacén en memoria para sesiones y rate limiting.
- Comunicación: Peticiones HTTP síncronas y asíncronas (AJAX). Respuestas JSON para DataTables y gráficos.

Componentes clave:
- Frontend: `views/`, `admin/modulos/`, `css/`, `js/`.
- Backend: `brules/` (Controladores), `database/` (Modelos), `ajaxcall/` (Endpoints), `utils/` (Servicios y librerías).
- Infra: `docker-compose.yml` y `redis.conf` para Redis; configuración de seguridad en `config_security_reference.php` y `common/config.php`.

## 3. Patrón MVC extendido
### 3.1 Vista (View)
- Ubicación: `admin/modulos/` y `views/`.
- Responsabilidad: Presentación de la UI, plantillas, tablas (DataTables), gráficos, formulario de login, panel de seguridad.
- Ejemplo: `admin/modulos/seguridad.php` compone el Panel de Seguridad con tabs para Usuarios Bloqueados, Sesiones Activas, Logs y Métricas.

### 3.2 JavaScript (View-Logic / Client)
- Ubicación: `js/`.
- Responsabilidad: Interacción cliente, inicialización de DataTables, gráficos, eventos de UI y llamadas AJAX.
- Ejemplo: `js/seguridad.js` gestiona:
  - Tablas: `tabla-bloqueados`, `tabla-sesiones`, `tabla-logs`.
  - Métricas y gráficos: carga periódica de KPIs y eventos.
  - Acciones: refrescar datos, desbloquear usuarios, cerrar sesiones.

### 3.3 AJAX (Endpoints HTTP)
- Ubicación: `ajaxcall/`.
- Responsabilidad: Recibir acciones del cliente, enrutarlas a controladores y devolver JSON.
- Ejemplo: `ajaxcall/seguridad.ajax.php` valida sesión/rol, enruta acciones como `listarBloqueados`, `listarSesiones`, `obtenerMetricas`, `desbloquearUsuario`.

### 3.4 Controlador (Controller)
- Ubicación: `brules/`.
- Responsabilidad: Orquestación de lógica de negocio, coordinación entre modelos, servicios y vistas.
- Ejemplo: `brules/seguridad.controller.php`:
  - Lista bloqueos temporales (`login_attempts`) y permanentes (`usuarios_bloqueados`).
  - Administra sesiones activas con Redis (`utils/SessionManager.php`).
  - Genera métricas y estadísticas (`utils/SecurityLogger.php`).
  - Desbloqueo de cuentas, cierre de sesiones, agregación de logs.

Otros controladores relevantes: `usuarios.controller.php`, `inventario.controller.php`, `pedidos.controller.php`, etc., encargados de CRUD de usuarios, existencias, pedidos y operaciones de caja.

### 3.5 Modelo (Model)
- Ubicación: `database/`.
- Responsabilidad: Acceso a datos (MySQL), consultas parametrizadas, transacciones.
- Ejemplo: `database/usuarios.model.php` expone métodos para:
  - Consulta/actualización de usuarios (estado, rol, último login).
  - Bloqueos permanentes: `mdlBlockUserPermanently`, `mdlGetBlockedUsers`, `mdlUnblockUser`.

### 3.6 Servicios/Utils
- Ubicación: `utils/`.
- Responsabilidad: Funcionalidades transversales (sesiones, seguridad, logs, Redis, intentos de login).
- Ejemplos:
  - `utils/SessionManager.php`: Gestión de sesiones en Redis (token seguro, TTL deslizante, unicidad de sesión por usuario, cierre forzado, limpieza).
  - `utils/LoginAttempts.php`: Conteo de intentos, bloqueo temporal (Redis) y permanente (MySQL), rate limiting por IP, verificación de estado de bloqueo.
  - `utils/SecurityLogger.php`: Logging CSV de eventos de seguridad (login_failed, blocked_temporary, blocked_permanent, session_conflict, session_destroyed, etc.).
  - `utils/RedisConnection.php`: Singleton de conexión Redis.

### 3.7 Middleware (si aplica)
- Ubicación: `middleware/`.
- Responsabilidad: Validaciones previas (autenticación, autorización, filtros de acceso, CSRF si aplica).

## 4. Módulos de negocio
### 4.1 Inventarios
- Control de entradas/salidas, ajuste de existencias, categorías.
- Operadores claves: `catInventario`, `inventario.controller.php`, reportes.

### 4.2 Ventas y Caja
- Pedidos, cobros, tickets (ESC/POS en `brulestikets/` y `impresiones.ajax.php`).
- Historial de cajas y gastos, conciliaciones.

### 4.3 Usuarios y Roles
- Altas/bajas, activación/desactivación, roles y permisos (`roles.controller.php`).
- Seguridad: bloqueos, sesiones, logs.

### 4.4 Reportes y Métricas
- Paneles con KPIs, gráficos por tipo de evento, IPs más activas.
- Exportación de logs y análisis (soporte para Sonar y calidad con `sonar-project.properties`).

## 5. Seguridad Aplicada
- Autenticación con contraseñas Argon2ID (ver `migration_password_argon2.sql`, `INSTRUCCIONES_MIGRACION_PASSWORD.md`).
- Bloqueos por intentos:
  - Temporal (5 intentos → 15 min) en Redis; TTL y claves `login:block:{email}`.
  - Permanente (10 intentos) en MySQL (`usuarios_bloqueados`).
- Sesiones únicas por usuario (configurable `SESSION_ALLOW_MULTIPLE=false`).
- Rate limiting por IP (e.g., 20 requests/60s) para mitigar abuso.
- Logging estructurado de eventos de seguridad.
- Panel de administración para monitoreo y acciones (desbloqueo, cierre de sesión).

## 6. Flujo de Datos (End-to-End)
1. Usuario inicia sesión desde la vista (formulario).
2. JS envía credenciales al servidor.
3. Controlador de usuarios valida:
   - Estado del usuario, rol, contraseña (Argon2ID).
   - `LoginAttempts` verifica bloqueos: primero permanente (MySQL), luego temporal (Redis).
4. Si login exitoso:
   - `LoginAttempts.clearAttempts()` limpia contadores.
   - `SessionManager.createSession()` crea token y sesión en Redis; controla unicidad y TTL.
   - Se registra `login_success` en SecurityLogger.
5. Si login falla:
   - Se incrementa contador; puede activar bloqueo temporal o permanente.
   - Se registran eventos `login_failed`, `blocked_temporary` o `blocked_permanent`.
6. Panel de Seguridad (vista + JS + AJAX) consulta controladores para:
   - Listas de bloqueados, sesiones activas, logs y métricas.
   - Operaciones de administración (desbloquear, cerrar sesión).

## 7. Concurrencia y Escalabilidad
- Redis para sesiones y rate limit aporta alto rendimiento en lecturas/escrituras y TTL nativo.
- MySQL para persistencia fuerte de datos de negocio y auditorías.
- Escalabilidad horizontal posible en frontend/web con sticky sessions y Redis compartido.
- Optimización en frontend con DataTables, paginación y `deferRender`.
- Posible CDN para assets estáticos (`css/`, `js/`, `images/`).

## 8. Mantenibilidad y Calidad
- Estructura modular, archivos separados por responsabilidad.
- Configuraciones centralizadas (`common/config.php`, `config_security_reference.php`).
- Guías de operación (`README_SECURITY.md`, `REDIS_SETUP.md`, fases `FASE_*_COMPLETADA.md`).
- Integración con análisis estático (Sonar) y logs de seguridad auditables.

## 9. Despliegue y Operación
- Entorno: Windows + XAMPP (Apache + PHP + MySQL) y Docker para Redis.
- Scripts:
  - `docker-compose.yml` para levantar Redis.
  - `migration_security_system.sql` y otros para crear/ajustar esquemas.
  - `cleanup_opcion1_implementation.sql` y `fix_duplicates_bloqueados.sql` para consistencia operativa.
- Monitoreo: Logs CSV y panel de métricas.

## 10. Conclusiones (Nivel Maestría)
ComandaPerfecta integra principios de ingeniería de software modernos en un contexto de POS:
- Arquitectura cliente-servidor con MVC ampliado y servicios auxiliares.
- Uso combinado de Redis (estado efímero y control de sesión) y MySQL (persistencia y auditoría).
- Patrones de seguridad efectivos: rate limiting, bloqueos escalonados, logging detallado, y gestión de sesiones.
- Diseño orientado a la mantenibilidad y trazabilidad, crucial en entornos multiusuario y de alto volumen de operación.
- Modularidad que permite extender: nuevas vistas, controladores, endpoints AJAX y modelos sin comprometer el núcleo.

El sistema está preparado para operar de forma confiable en ambientes de retail, habilitando control fino de inventarios, seguridad y eficiencia operativa, con evidencia de eventos y métricas que respaldan la gobernanza y la mejora continua.
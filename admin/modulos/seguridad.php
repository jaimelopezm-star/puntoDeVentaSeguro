<div class="content-wrapper">
<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">
                    <i class="fas fa-shield-alt"></i> Panel de Seguridad
                </h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="dashboard">Inicio</a></li>
                    <li class="breadcrumb-item active">Seguridad</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<div class="content">
    <div class="container-fluid">
        
        <!-- Tarjetas de Métricas -->
        <div class="row" id="metricas-cards">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3 id="metric-intentos-fallidos">0</h3>
                        <p>Intentos Fallidos (Hoy)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3 id="metric-bloqueos-temp">0</h3>
                        <p>Bloqueos Temporales</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-lock"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3 id="metric-bloqueos-perm">0</h3>
                        <p>Bloqueos Permanentes</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-ban"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3 id="metric-sesiones-activas">0</h3>
                        <p>Sesiones Activas</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestañas -->
        <div class="card card-primary card-outline card-outline-tabs">
            <div class="card-header p-0 border-bottom-0">
                <ul class="nav nav-tabs" id="tabs-seguridad" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="tab-bloqueados" data-toggle="pill" href="#content-bloqueados" role="tab">
                            <i class="fas fa-user-lock"></i> Usuarios Bloqueados
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-sesiones" data-toggle="pill" href="#content-sesiones" role="tab">
                            <i class="fas fa-users"></i> Sesiones Activas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-logs" data-toggle="pill" href="#content-logs" role="tab">
                            <i class="fas fa-file-alt"></i> Logs de Seguridad
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="tab-metricas" data-toggle="pill" href="#content-metricas" role="tab">
                            <i class="fas fa-chart-bar"></i> Métricas
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="card-body">
                <div class="tab-content" id="tabs-seguridad-content">
                    
                    <!-- TAB 1: Usuarios Bloqueados -->
                    <div class="tab-pane fade show active" id="content-bloqueados" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h5>Lista de Usuarios Bloqueados</h5>
                            </div>
                            <div class="col-md-6 text-right">
                                <button class="btn btn-primary btn-sm" onclick="Seguridad.refrescarBloqueados()">
                                    <i class="fas fa-sync"></i> Refrescar
                                </button>
                            </div>
                        </div>
                        
                        <table id="tabla-bloqueados" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Tipo</th>
                                    <th>Email</th>
                                    <th>IP</th>
                                    <th>Intentos</th>
                                    <th>Fecha Bloqueo</th>
                                    <th>Expira / Motivo</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    
                    <!-- TAB 2: Sesiones Activas -->
                    <div class="tab-pane fade" id="content-sesiones" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h5>Sesiones Activas en el Sistema</h5>
                            </div>
                            <div class="col-md-6 text-right">
                                <button class="btn btn-primary btn-sm" onclick="Seguridad.refrescarSesiones()">
                                    <i class="fas fa-sync"></i> Refrescar
                                </button>
                            </div>
                        </div>
                        
                        <table id="tabla-sesiones" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Usuario</th>
                                    <th>Email</th>
                                    <th>IP</th>
                                    <th>Navegador</th>
                                    <th>Inicio Sesión</th>
                                    <th>Última Actividad</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    
                    <!-- TAB 3: Logs de Seguridad -->
                    <div class="tab-pane fade" id="content-logs" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-md-8">
                                <h5>Logs de Eventos de Seguridad</h5>
                            </div>
                            <div class="col-md-4 text-right">
                                <button class="btn btn-secondary btn-sm" onclick="Seguridad.mostrarFiltros()">
                                    <i class="fas fa-filter"></i> Filtros
                                </button>
                                <button class="btn btn-primary btn-sm" onclick="Seguridad.refrescarLogs()">
                                    <i class="fas fa-sync"></i> Refrescar
                                </button>
                            </div>
                        </div>
                        
                        <!-- Panel de filtros (oculto por defecto) -->
                        <div id="panel-filtros" class="card card-secondary collapsed-card mb-3" style="display:none;">
                            <div class="card-header">
                                <h3 class="card-title">Filtrar Logs</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" onclick="Seguridad.ocultarFiltros()">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <form id="form-filtros-logs">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Fecha Inicio</label>
                                                <input type="date" class="form-control" name="fecha_inicio">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Fecha Fin</label>
                                                <input type="date" class="form-control" name="fecha_fin">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Tipo Evento</label>
                                                <select class="form-control" name="tipo_evento">
                                                    <option value="">Todos</option>
                                                    <option value="login_success">Login Exitoso</option>
                                                    <option value="login_failed">Login Fallido</option>
                                                    <option value="session_destroyed">Sesión Cerrada</option>
                                                    <option value="account_blocked">Cuenta Bloqueada</option>
                                                    <option value="account_unblocked">Cuenta Desbloqueada</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="text" class="form-control" name="email" placeholder="usuario@email.com">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <button type="button" class="btn btn-primary btn-block" onclick="Seguridad.aplicarFiltros()">
                                                    Aplicar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <table id="tabla-logs" class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Tipo</th>
                                    <th>Nivel</th>
                                    <th>Usuario</th>
                                    <th>Email</th>
                                    <th>IP</th>
                                    <th>Detalles</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    
                    <!-- TAB 4: Métricas y Gráficos -->
                    <div class="tab-pane fade" id="content-metricas" role="tabpanel">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h5>Estadísticas y Métricas de Seguridad</h5>
                            </div>
                            <div class="col-md-6 text-right">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" onclick="Seguridad.cambiarPeriodo('today')">Hoy</button>
                                    <button class="btn btn-sm btn-outline-primary" onclick="Seguridad.cambiarPeriodo('week')">7 días</button>
                                    <button class="btn btn-sm btn-outline-primary active" onclick="Seguridad.cambiarPeriodo('month')">30 días</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Eventos por Tipo</h3>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="chart-eventos" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">IPs Más Activas</h3>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="chart-ips" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title">Resumen del Periodo</h3>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-bordered">
                                            <tr>
                                                <td><strong>Total de Logs:</strong></td>
                                                <td id="resumen-total-logs">-</td>
                                                <td><strong>Intentos Fallidos:</strong></td>
                                                <td id="resumen-intentos-fallidos">-</td>
                                            </tr>
                                            <tr>
                                                <td><strong>Bloqueos Temporales:</strong></td>
                                                <td id="resumen-bloqueos-temp">-</td>
                                                <td><strong>Bloqueos Permanentes:</strong></td>
                                                <td id="resumen-bloqueos-perm">-</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        
    </div>
</div>
</div>

<script src="js/seguridad.js"></script>
<script>
    // Inicializar al cargar la página
    $(document).ready(function() {
        Seguridad.init();
    });
</script>

/**
 * Módulo de Seguridad - Panel de Administración
 * 
 * Maneja la interfaz del panel de seguridad con DataTables,
 * gráficos y funcionalidad AJAX
 * 
 * @author Sistema de Seguridad
 * @version 1.0
 * @date 2025-11-21
 */

var Seguridad = {
    
    // Variables globales
    tablaBloqueados: null,
    tablaSesiones: null,
    tablaLogs: null,
    chartEventos: null,
    chartIps: null,
    periodoActual: 'month',
    
    /**
     * Inicializar módulo
     */
    init: function() {
        console.log('Seguridad.init()');
        
        // Inicializar DataTables
        this.initTablaBloqueados();
        this.initTablaSesiones();
        this.initTablaLogs();
        
        // Cargar métricas iniciales
        this.cargarMetricas();
        
        // Configurar evento de cambio de pestaña
        $('a[data-toggle="pill"]').on('shown.bs.tab', function (e) {
            var target = $(e.target).attr("href");
            
            if (target === '#content-sesiones') {
                Seguridad.refrescarSesiones();
            } else if (target === '#content-logs') {
                Seguridad.refrescarLogs();
            } else if (target === '#content-metricas') {
                Seguridad.cargarGraficos();
            }
        });
    },
    
    /**
     * Inicializar tabla de bloqueados
     */
    initTablaBloqueados: function() {
        console.log('initTablaBloqueados - Iniciando...');
        
        this.tablaBloqueados = $('#tabla-bloqueados').DataTable({
            ajax: {
                url: 'ajaxcall/seguridad.ajax.php',
                type: 'POST',
                data: { action: 'listarBloqueados' },
                dataSrc: function(json) {
                    console.log('DataTable - Datos recibidos:', json);
                    if (json.success && json.data) {
                        return json.data;
                    }
                    console.error('DataTable - Error en respuesta:', json);
                    return [];
                },
                error: function(xhr, error, thrown) {
                    console.error('DataTable - Error AJAX:', error, thrown);
                }
            },
            columns: [
                { 
                    data: 'tipo_bloqueo',
                    render: function(data) {
                        if (data === 'temporal') {
                            return '<span class="badge badge-warning">Temporal</span>';
                        } else {
                            return '<span class="badge badge-danger">Permanente</span>';
                        }
                    }
                },
                { data: 'email' },
                { data: 'ip_address' },
                { 
                    data: 'intentos',
                    render: function(data) {
                        return data || '-';
                    }
                },
                { 
                    data: 'fecha_bloqueo',
                    render: function(data) {
                        return Seguridad.formatearFecha(data);
                    }
                },
                { 
                    data: null,
                    render: function(data, type, row) {
                        if (row.tipo_bloqueo === 'temporal') {
                            var minutos = row.minutos_restantes;
                            if (minutos > 60) {
                                var horas = Math.floor(minutos / 60);
                                return horas + ' hora(s)';
                            } else {
                                return minutos + ' min';
                            }
                        } else {
                            return row.motivo || 'Exceso de intentos';
                        }
                    }
                },
                { 
                    data: null,
                    orderable: false,
                    render: function(data, type, row) {
                        return `
                            <button class="btn btn-success btn-sm" 
                                    onclick="Seguridad.desbloquearUsuario('${row.email}', '${row.tipo_bloqueo}')"
                                    title="Desbloquear">
                                <i class="fas fa-unlock"></i>
                            </button>
                        `;
                    }
                }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
            },
            order: [[4, 'desc']],
            responsive: true,
            processing: true,
            deferRender: true
        });
        
        console.log('initTablaBloqueados - DataTable inicializado');
    },
    
    /**
     * Inicializar tabla de sesiones
     */
    initTablaSesiones: function() {
        this.tablaSesiones = $('#tabla-sesiones').DataTable({
            ajax: {
                url: 'ajaxcall/seguridad.ajax.php',
                type: 'POST',
                data: { action: 'listarSesiones' },
                dataSrc: 'data'
            },
            columns: [
                { data: 'nombre' },
                { data: 'email' },
                { data: 'ip_address' },
                { 
                    data: 'user_agent',
                    render: function(data) {
                        return Seguridad.parsearUserAgent(data);
                    }
                },
                { 
                    data: 'created_at',
                    render: function(data) {
                        return Seguridad.formatearFecha(data);
                    }
                },
                { 
                    data: 'last_activity',
                    render: function(data) {
                        return Seguridad.formatearFecha(data);
                    }
                },
                { 
                    data: null,
                    orderable: false,
                    render: function(data, type, row) {
                        return `
                            <button class="btn btn-danger btn-sm" 
                                    onclick="Seguridad.cerrarSesion('${row.user_id}', '${row.session_token}')"
                                    title="Cerrar sesión">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        `;
                    }
                }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
            },
            order: [[5, 'desc']],
            responsive: true
        });
    },
    
    /**
     * Inicializar tabla de logs
     */
    initTablaLogs: function() {
        this.tablaLogs = $('#tabla-logs').DataTable({
            ajax: {
                url: 'ajaxcall/seguridad.ajax.php',
                type: 'POST',
                data: function(d) {
                    d.action = 'obtenerLogs';
                    d.limit = 500;
                    return d;
                },
                dataSrc: 'data'
            },
            columns: [
                { 
                    data: 'timestamp',
                    render: function(data) {
                        return Seguridad.formatearFecha(data);
                    }
                },
                { 
                    data: 'event_type',
                    render: function(data) {
                        var badges = {
                            'login_success': 'badge-success',
                            'login_failed': 'badge-warning',
                            'session_destroyed': 'badge-info',
                            'account_blocked': 'badge-danger',
                            'account_unblocked': 'badge-primary'
                        };
                        var badge = badges[data] || 'badge-secondary';
                        return `<span class="badge ${badge}">${data}</span>`;
                    }
                },
                { 
                    data: 'severity',
                    render: function(data) {
                        var colors = {
                            'info': 'text-info',
                            'warning': 'text-warning',
                            'error': 'text-danger',
                            'critical': 'text-danger font-weight-bold'
                        };
                        var color = colors[data] || 'text-secondary';
                        return `<span class="${color}">${data}</span>`;
                    }
                },
                { data: 'user_id' },
                { data: 'email' },
                { data: 'ip_address' },
                { 
                    data: 'details',
                    render: function(data) {
                        if (!data || data === '') return '-';
                        try {
                            var obj = typeof data === 'string' ? JSON.parse(data) : data;
                            var text = JSON.stringify(obj, null, 2);
                            return `<pre style="max-width: 200px; overflow: auto; margin: 0; font-size: 11px;">${text}</pre>`;
                        } catch (e) {
                            return data;
                        }
                    }
                }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
            },
            order: [[0, 'desc']],
            responsive: true,
            pageLength: 25
        });
    },
    
    /**
     * Cargar métricas del dashboard
     */
    cargarMetricas: function() {
        $.ajax({
            url: 'ajaxcall/seguridad.ajax.php',
            type: 'POST',
            data: { 
                action: 'obtenerMetricas',
                periodo: 'today'
            },
            success: function(response) {
                if (response.success) {
                    var data = response.data;
                    $('#metric-intentos-fallidos').text(data.intentos_fallidos);
                    $('#metric-bloqueos-temp').text(data.bloqueos_temporales);
                    $('#metric-bloqueos-perm').text(data.bloqueos_permanentes);
                    $('#metric-sesiones-activas').text(data.sesiones_activas);
                }
            },
            error: function() {
                console.error('Error al cargar métricas');
            }
        });
    },
    
    /**
     * Cargar gráficos de métricas
     */
    cargarGraficos: function() {
        $.ajax({
            url: 'ajaxcall/seguridad.ajax.php',
            type: 'POST',
            data: { 
                action: 'obtenerMetricas',
                periodo: this.periodoActual
            },
            success: function(response) {
                if (response.success) {
                    var data = response.data;
                    
                    // Actualizar resumen
                    $('#resumen-total-logs').text(data.total_logs);
                    $('#resumen-intentos-fallidos').text(data.intentos_fallidos);
                    $('#resumen-bloqueos-temp').text(data.bloqueos_temporales);
                    $('#resumen-bloqueos-perm').text(data.bloqueos_permanentes);
                    
                    // Gráfico de eventos
                    Seguridad.crearGraficoEventos(data.eventos_por_tipo);
                    
                    // Gráfico de IPs
                    Seguridad.crearGraficoIPs(data.ips_mas_activas);
                }
            },
            error: function() {
                toastr.error('Error al cargar gráficos');
            }
        });
    },
    
    /**
     * Crear gráfico de eventos
     */
    crearGraficoEventos: function(datos) {
        var ctx = document.getElementById('chart-eventos').getContext('2d');
        
        if (this.chartEventos) {
            this.chartEventos.destroy();
        }
        
        var labels = Object.keys(datos);
        var values = Object.values(datos);
        
        this.chartEventos = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: [
                        '#28a745', '#ffc107', '#17a2b8', '#dc3545', '#007bff', '#6c757d'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    },
    
    /**
     * Crear gráfico de IPs
     */
    crearGraficoIPs: function(datos) {
        var ctx = document.getElementById('chart-ips').getContext('2d');
        
        if (this.chartIps) {
            this.chartIps.destroy();
        }
        
        var labels = Object.keys(datos);
        var values = Object.values(datos);
        
        this.chartIps = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Actividad',
                    data: values,
                    backgroundColor: '#007bff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    },
    
    /**
     * Desbloquear usuario
     */
    desbloquearUsuario: function(email, tipo) {
        Swal.fire({
            title: '¿Desbloquear usuario?',
            text: 'El usuario ' + email + ' podrá volver a iniciar sesión',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, desbloquear',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajaxcall/seguridad.ajax.php',
                    type: 'POST',
                    data: {
                        action: 'desbloquearUsuario',
                        email: email,
                        tipo: tipo
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('¡Desbloqueado!', response.message, 'success');
                            Seguridad.refrescarBloqueados();
                            Seguridad.cargarMetricas();
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'No se pudo desbloquear el usuario', 'error');
                    }
                });
            }
        });
    },
    
    /**
     * Cerrar sesión de usuario
     */
    cerrarSesion: function(userId, token) {
        Swal.fire({
            title: '¿Cerrar sesión?',
            text: 'Se forzará el cierre de sesión del usuario',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, cerrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'ajaxcall/seguridad.ajax.php',
                    type: 'POST',
                    data: {
                        action: 'cerrarSesion',
                        user_id: userId,
                        token: token
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('¡Cerrada!', response.message, 'success');
                            Seguridad.refrescarSesiones();
                            Seguridad.cargarMetricas();
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'No se pudo cerrar la sesión', 'error');
                    }
                });
            }
        });
    },
    
    /**
     * Refrescar tabla de bloqueados
     */
    refrescarBloqueados: function() {
        this.tablaBloqueados.ajax.reload();
        this.cargarMetricas();
    },
    
    /**
     * Refrescar tabla de sesiones
     */
    refrescarSesiones: function() {
        this.tablaSesiones.ajax.reload();
    },
    
    /**
     * Refrescar tabla de logs
     */
    refrescarLogs: function() {
        this.tablaLogs.ajax.reload();
    },
    
    /**
     * Mostrar panel de filtros
     */
    mostrarFiltros: function() {
        $('#panel-filtros').slideDown();
    },
    
    /**
     * Ocultar panel de filtros
     */
    ocultarFiltros: function() {
        $('#panel-filtros').slideUp();
    },
    
    /**
     * Aplicar filtros a logs
     */
    aplicarFiltros: function() {
        var filtros = $('#form-filtros-logs').serializeJSON();
        
        this.tablaLogs.destroy();
        
        this.tablaLogs = $('#tabla-logs').DataTable({
            ajax: {
                url: 'ajaxcall/seguridad.ajax.php',
                type: 'POST',
                data: function(d) {
                    d.action = 'obtenerLogs';
                    d.limit = 500;
                    Object.assign(d, filtros);
                    return d;
                },
                dataSrc: 'data'
            },
            columns: [
                { data: 'timestamp', render: function(data) { return Seguridad.formatearFecha(data); } },
                { data: 'event_type', render: function(data) { 
                    var badges = { 'login_success': 'badge-success', 'login_failed': 'badge-warning', 'session_destroyed': 'badge-info', 'account_blocked': 'badge-danger', 'account_unblocked': 'badge-primary' };
                    return `<span class="badge ${badges[data] || 'badge-secondary'}">${data}</span>`;
                }},
                { data: 'severity', render: function(data) { 
                    var colors = { 'info': 'text-info', 'warning': 'text-warning', 'error': 'text-danger', 'critical': 'text-danger font-weight-bold' };
                    return `<span class="${colors[data] || 'text-secondary'}">${data}</span>`;
                }},
                { data: 'user_id' },
                { data: 'email' },
                { data: 'ip_address' },
                { data: 'details', render: function(data) {
                    if (!data || data === '') return '-';
                    try {
                        var obj = typeof data === 'string' ? JSON.parse(data) : data;
                        return `<pre style="max-width: 200px; overflow: auto; margin: 0; font-size: 11px;">${JSON.stringify(obj, null, 2)}</pre>`;
                    } catch (e) { return data; }
                }}
            ],
            language: { url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json' },
            order: [[0, 'desc']],
            responsive: true,
            pageLength: 25
        });
        
        toastr.success('Filtros aplicados');
    },
    
    /**
     * Cambiar periodo de métricas
     */
    cambiarPeriodo: function(periodo) {
        this.periodoActual = periodo;
        $('.btn-group button').removeClass('active');
        $('button[onclick*="' + periodo + '"]').addClass('active');
        this.cargarGraficos();
    },
    
    /**
     * Formatear fecha
     */
    formatearFecha: function(timestamp) {
        if (!timestamp) return '-';
        
        // Si es timestamp numérico
        if (!isNaN(timestamp)) {
            var fecha = new Date(parseInt(timestamp) * 1000);
            return fecha.toLocaleString('es-MX');
        }
        
        // Si es string de fecha
        var fecha = new Date(timestamp);
        if (isNaN(fecha.getTime())) return timestamp;
        
        return fecha.toLocaleString('es-MX');
    },
    
    /**
     * Parsear User Agent
     */
    parsearUserAgent: function(ua) {
        if (!ua) return 'Desconocido';
        
        // Detectar navegador
        var browser = 'Desconocido';
        if (ua.indexOf('Chrome') > -1) browser = 'Chrome';
        else if (ua.indexOf('Firefox') > -1) browser = 'Firefox';
        else if (ua.indexOf('Safari') > -1) browser = 'Safari';
        else if (ua.indexOf('Edge') > -1) browser = 'Edge';
        
        // Detectar OS
        var os = '';
        if (ua.indexOf('Windows') > -1) os = 'Windows';
        else if (ua.indexOf('Mac') > -1) os = 'Mac';
        else if (ua.indexOf('Linux') > -1) os = 'Linux';
        else if (ua.indexOf('Android') > -1) os = 'Android';
        else if (ua.indexOf('iOS') > -1) os = 'iOS';
        
        return browser + (os ? ' / ' + os : '');
    }
};

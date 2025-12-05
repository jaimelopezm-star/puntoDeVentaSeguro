<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>INFORMES</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Mesa</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <!-- Filtro único para las cuentas pagadas y los gastos -->
        <div class="row mb-3">
            <div class="col-md-4">
                <select class="form-control" id="filtroInforme">
                    <option value="dia">Día</option>
                    <option value="semana">Semana</option>
                    <option value="mes">Mes</option>
                </select>
            </div>
        </div>

        <!-- Bloque de Totales (Ganancias y Gastos) -->
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Total Ventas</h5>
                    </div>
                    <div class="card-body">
                        <p id="totalGanancias" class="h4 text-success">Cargando...</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Total Gastos</h5>
                    </div>
                    <div class="card-body">
                        <p id="totalGastos" class="h4 text-danger">Cargando...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfica de Cuentas Pagadas -->
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <canvas id="graficaCuentasPagadas"></canvas>
                    </div>
                </div>
            </div>

            <!-- Gráfica de Gastos -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <canvas id="graficaGastos"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nueva tarjeta para seleccionar fechas y tipo de informe -->
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Consultar Informes Detallados</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="fechaInicio">Fecha Inicio</label>
                                <input type="date" class="form-control" id="fechaInicio">
                            </div>
                            <div class="col-md-4">
                                <label for="fechaFin">Fecha Fin</label>
                                <input type="date" class="form-control" id="fechaFin">
                            </div>
                            <div class="col-md-4">
                                <label for="tipoInforme">Tipo de Informe</label>
                                <select class="form-control" id="tipoInforme">
                                    <option value="empleados">Empleados</option>
                                    <option value="platillos">Platillos</option>
                                    <option value="gastos">Gastos</option>
                                    <option value="ganancias">Ganancias</option>
                                    <option value="comensales">Comensales</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <button class="btn btn-primary" onclick="consultarInforme()">Consultar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfica de Informe Detallado -->
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <canvas id="graficaInformeDetallado"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Tabla de Informe Detallado -->
        <div class="row mb-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <table id="tablaInformeDetallado" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th id="thLabel">Etiqueta</th>
                                    <th id="thData">Valor</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Las importaciones de librerías están en plantilla.php -->
<script>
    function consultarInforme() {
        const fechaInicio = document.getElementById('fechaInicio').value;
        const fechaFin = document.getElementById('fechaFin').value;
        const tipoInforme = document.getElementById('tipoInforme').value;

        if (!fechaInicio || !fechaFin) {
            alert('Por favor, seleccione ambas fechas.');
            return;
        }

        // Convertir las fechas a datetime
        const fechaInicioDatetime = `${fechaInicio} 00:00:00`;
        const fechaFinDatetime = `${fechaFin} 23:59:59`;

        const formData = new FormData();
        formData.append('fechaInicio', fechaInicioDatetime);
        formData.append('fechaFin', fechaFinDatetime);
        formData.append('tipoInforme', tipoInforme);

        fetch('ajaxcall/informeDetallado.ajax.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(datos => {
            if (datos.success) {
                actualizarGraficaInformeDetallado(datos.labels, datos.data, tipoInforme, datos.total);
                actualizarTablaInformeDetallado(datos.labels, datos.data, tipoInforme);
            } else {
                alert('Error al obtener el informe.');
            }
        });
    }

    function actualizarGraficaInformeDetallado(labels, data, tipoInforme, total) {
        const ctx = document.getElementById('graficaInformeDetallado').getContext('2d');

        if (window.miGraficaInformeDetallado) {
            window.miGraficaInformeDetallado.destroy();
        }

        let titulo = '';
        switch (tipoInforme) {
            case 'empleados':
                titulo = 'Meseros con más mesas atendidas' + ' (Total: ' + total + ')';
                break;
            case 'platillos':
                titulo = 'Platillos más Vendidos' + ' (Total: ' + total + ')';
                break;
            case 'gastos':
                titulo = 'Gastos Totales'   + ' (Total: ' + total + ')';
                break;
            case 'ganancias':
                titulo = 'Ganancias Totales' + ' (Total: ' + total + ')';
                break;
            case 'comensales':
                titulo = 'Número de Comensales' + ' (Total: ' + total + ')';
                break;
        }

        window.miGraficaInformeDetallado = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: titulo,
                    data: data,
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function actualizarTablaInformeDetallado(labels, data, tipoInforme) {
        // Unir los datos en un array de objetos y conservar el orden original
        let rows = labels.map((label, i) => ({ label, data: data[i] }));

        // Cambiar los encabezados según el tipo de informe
        let thLabel = 'Etiqueta';
        let thData = 'Valor';
        switch (tipoInforme) {
            case 'empleados':
                thLabel = 'Empleado'; thData = 'Mesas Atendidas'; break;
            case 'platillos':
                thLabel = 'Platillo'; thData = 'Vendidos'; break;
            case 'gastos':
                thLabel = 'Concepto'; thData = 'Monto'; break;
            case 'ganancias':
                thLabel = 'Fecha'; thData = 'Ganancia'; break;
            case 'comensales':
                thLabel = 'Fecha'; thData = 'Comensales'; break;
        }
        document.getElementById('thLabel').textContent = thLabel;
        document.getElementById('thData').textContent = thData;

        // Inicializar o reinicializar DataTable correctamente
        if ($.fn.DataTable.isDataTable('#tablaInformeDetallado')) {
            $('#tablaInformeDetallado').DataTable().clear().destroy();
            $('#tablaInformeDetallado tbody').empty();
        }

        // Si no hay datos, mostrar una fila vacía
        const tbody = document.querySelector('#tablaInformeDetallado tbody');
        tbody.innerHTML = '';
        if (rows.length === 0) {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td colspan='2' class='text-center'>Ningún dato disponible en esta tabla</td>`;
            tbody.appendChild(tr);
        } else {
            rows.forEach(row => {
                const tr = document.createElement('tr');
                tr.innerHTML = `<td>${row.label}</td><td>${row.data}</td>`;
                tbody.appendChild(tr);
            });
        }

        // Inicializar DataTable
        // Obtener fechas y tipo de informe para el título
        const fechaInicio = document.getElementById('fechaInicio').value;
        const fechaFin = document.getElementById('fechaFin').value;
        let tituloReporte = '';
        switch (tipoInforme) {
            case 'empleados':
                tituloReporte = 'Reporte de Meseros con más mesas atendidas';
                break;
            case 'platillos':
                tituloReporte = 'Reporte de Platillos más Vendidos';
                break;
            case 'gastos':
                tituloReporte = 'Reporte de Gastos Totales';
                break;
            case 'ganancias':
                tituloReporte = 'Reporte de Ganancias Totales';
                break;
            case 'comensales':
                tituloReporte = 'Reporte de Número de Comensales';
                break;
        }
        const tituloCompleto = `${tituloReporte} (${fechaInicio} al ${fechaFin})`;

        $('#tablaInformeDetallado').DataTable({
            ordering: false, // Desactiva el ordenamiento para conservar el orden original
            dom: 'Bfrtip',
            buttons: [
                {
                    extend: 'excelHtml5',
                    title: tituloCompleto
                },
                {
                    extend: 'pdfHtml5',
                    title: tituloCompleto
                }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/es-ES.json'
            },
            destroy: true // Permite reinicializar correctamente
        });
    }
</script>

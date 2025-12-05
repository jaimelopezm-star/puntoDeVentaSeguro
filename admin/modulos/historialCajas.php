<!-- Tabla paltillos confirmados -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Historial Cajas
                    </h1>
                </div>
                <div class="col-sm-6">
                    
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card">
        <button id="btnVaciarHistorialCajas" class="btn btn-danger">
            VACIAR HISTORIAL DE CAJAS
        </button>

            <div class="card-body">
                <table id="tablaHistorialCajas" class="table table-bordered table-striped tablas">
                    <thead>
                        <tr> 
                        <th>Caja</th>
                        <th>Usuario </th>
                        <th>Monto Entregado </th>
                        <th>Monto Faltatnte </th>
                        <th>Monto Sobrante </th>
                        <th>Fecha Apertura</th>
                        <th>Fecha Cierrre</th>
                        <th>Monto Inicial</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>

                    <tbody>
                    <?php
                        $historialCajas = HistorialCajasController::ctrMostrarHistorialCajas();
                        foreach ($historialCajas as $key => $caja) {
                           
                            echo '<tr>
                                    <td>' . $caja["historial_idCaja"] . '</td>
                                    <td>' . $caja["nombreUsuario"] . '</td>
                                    <td>' ."$". number_format($caja["historial_montoEntregado"]) . '</td>
                                    <td>' ."$". number_format($caja["historial_faltante"]) . '</td>
                                    <td>' ."$". number_format($caja["historial_sobrante"]) . '</td>
                                    <td>' . $caja["historial_fechaApertura"] . '</td>
                                    <td>' . $caja["historial_fechaCierre"] . '</td>
                                    <td>' ."$". number_format($caja["historial_montoInicial"]) . '</td>
                                    
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-danger" onclick="eliminarHistorialCaja(\'' . $caja["idhistorial_cajas"] .'\')">
                                                <i class="fa-solid fa fa-trash"></i>
                                            </button>

                                            <button class="btn btn-primary" onclick="verDetalleHistorialCaja(\'' . $caja["idhistorial_cajas"] . '\', \'' . $caja["historial_fechaApertura"] . '\', \'' . $caja["historial_fechaCierre"] . '\', \'' . $caja["historial_idUsuario"] . '\')">
                                                <i class="fa-solid fa fa-eye"></i>
                                            </button>
                                            
                                        </div>
                                    </td>
                                </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    
</div>



<script>
    $(document).ready(function() {
    // Verifica si DataTable ya está inicializado y lo destruye antes de reinicializar
    if ($.fn.DataTable.isDataTable('#tablaHistorialCajas')) {
        $('#tablaHistorialCajas').DataTable().destroy();
    }

    // Inicializa DataTable en tablaHistorialCajas con orden en la columna 6 (Fecha Apertura)
    $('#tablaHistorialCajas').DataTable({
        "order": [[5, "desc"]]
    });

    // Ajustar columnas de todas las tablas al cargar la ventana
    $(window).on('load', function () {
        $('.tablas').DataTable().columns.adjust().draw();
    });

    // Ajustar columnas cuando se muestra el modal
    $('#modalAgregarPlatillo').on('shown.bs.modal', function () {
        $('.tablas').DataTable().columns.adjust().draw();
    });
});


</script>
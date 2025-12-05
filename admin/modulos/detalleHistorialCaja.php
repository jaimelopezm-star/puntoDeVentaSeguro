<?php
// Capturar los parámetros de la URL
$idHistorialCaja = isset($_GET['idHistorialCaja']) ? $_GET['idHistorialCaja'] : null;
$fechaApertura = isset($_GET['fechaApertura']) ? $_GET['fechaApertura'] : null;
$fechaCierre = isset($_GET['fechaCierre']) ? $_GET['fechaCierre'] : null;
$idHistorialCajaUsuario = isset($_GET['idHistorialCajaUsuario']) ? $_GET['idHistorialCajaUsuario'] : null;
$tipoFiltro = isset($_GET['tipoFiltro']) ? $_GET['tipoFiltro'] : '1'; // Default to "Efectivo"
?>

<!-- Tabla paltillos confirmados -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Detalle Historial Caja
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Card for total value and filter select -->
    <section class="content">
        <div class="card mt-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <form method="GET" action="">
                            <input type="hidden" name="idHistorialCaja" value="<?php echo $idHistorialCaja; ?>">
                            <input type="hidden" name="fechaApertura" value="<?php echo $fechaApertura; ?>">
                            <input type="hidden" name="fechaCierre" value="<?php echo $fechaCierre; ?>">
                            <input type="hidden" name="idHistorialCajaUsuario" value="<?php echo $idHistorialCajaUsuario; ?>">
                            <div class="form-group">
                                <label for="tipoFiltro">Filtrar por:</label>
                                <select name="tipoFiltro" class="form-control">
                                    <option value="1" <?php echo $tipoFiltro == '1' ? 'selected' : ''; ?>>Efectivo</option>
                                    <option value="2" <?php echo $tipoFiltro == '2' ? 'selected' : ''; ?>>Tarjeta</option>
                                    <option value="3" <?php echo $tipoFiltro == '3' ? 'selected' : ''; ?>>Transferencia</option>
                                    <option value="4" <?php echo $tipoFiltro == '4' ? 'selected' : ''; ?>>Mostrar Gastos</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Filtrar</button>
                        </form>
                    </div>
                    <div class="col-md-6 text-right">
                        <h1 style="color: green;" class="mt-3">
                            <?php
                            $total = 0;
                            if ($tipoFiltro == '4') {
                                $historialCajaDetalle = HistorialCajasController::ctrMostrarGastos($idHistorialCaja, $fechaApertura, $fechaCierre, $idHistorialCajaUsuario);
                                foreach ($historialCajaDetalle as $detalleGasto) {
                                    $total += $detalleGasto["gastos_monto"];
                                }
                            } else {
                                $historialCajaDetalle = HistorialCajasController::ctrMostrarDetalleHistorialCajas($idHistorialCaja, $fechaApertura, $fechaCierre, $tipoFiltro);
                                foreach ($historialCajaDetalle as $detalleCuenta) {
                                    $total += $detalleCuenta["precio_total"];
                                }
                            }
                            ?>
                            Total: $<?php echo number_format($total, 2); ?>
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-body">
                <table class="table table-bordered table-striped tablas">
                    <thead>
                        <tr> 
                            <?php if ($tipoFiltro == '4'): ?>
                                <th>Fecha</th>
                                <th>Descripción</th>
                                <th>Monto</th>
                                <th>Usuario</th>
                            <?php else: ?>
                                <th>Mesa</th>
                                <th>Mesero</th>
                                <th>Gran Total</th>
                                <th>Cancelaciones</th>
                                <th>Fecha</th>
                            <?php endif; ?>
                        </tr>   
                    </thead>

                    <tbody>
                    <?php
                        // Lógica para mostrar gastos o cuentas
                        if ($tipoFiltro == '4') {
                            foreach ($historialCajaDetalle as $detalleGasto) {
                                echo '<tr>
                                        <td>' . $detalleGasto["fecha"] . '</td>
                                        <td>' . $detalleGasto["gastos_concepto"] . '</td>
                                        <td>' . "$" . $detalleGasto["gastos_monto"] . '</td>
                                        <td>' . $detalleGasto["nombreUsuario"] . '</td>
                                    </tr>';
                            }
                        } else {
                            foreach ($historialCajaDetalle as $detalleCuenta) {
                                $mesaOCliente = ($detalleCuenta["idMesa"] == 0) ? $detalleCuenta["nombre"] : $detalleCuenta["idMesa"];
                                echo '<tr>
                                        <td>' . $mesaOCliente . '</td>
                                        <td>' . $detalleCuenta["nombreUsuario"] . '</td>
                                        <td>' . "$" . $detalleCuenta["precio_total"] . '</td>
                                        <td>' . $detalleCuenta["cancelados"] . '</td>
                                        <td>' . $detalleCuenta["fecha_pago"] . '</td>
                                    </tr>';
                            }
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
        // Initialize DataTable when the modal is shown
        $('#modalAgregarPlatillo').on('shown.bs.modal', function () {
            $('.tablas').DataTable().columns.adjust().draw();
        });
    });

    $(document).ready(function() {
        // Inicializar DataTable cuando la ventana haya terminado de cargar
        $(window).on('load', function () {
            $('.tablas').DataTable().columns.adjust().draw();
        });
    });
</script>
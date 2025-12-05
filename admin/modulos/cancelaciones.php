<?php
// cancelaciones.php

// Obtener las solicitudes de cancelación
$cancelaciones = CancelacionController::ctrGetCancellationDetails();
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Solicitudes de Cancelación</h1>
    </section>
    <section class="content">
        <div class="card">
            <div class="card-body">
                <?php if (!empty($cancelaciones)) { ?>
                    <table class="table table-bordered table-striped tablas">
                        <thead>
                            <tr>
                                <th>Mesa</th>
                                <th>Platillo</th>
                                <th>Cantidad</th>
                                <th>Comentario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cancelaciones as $cancelacion) { ?>
                                <tr>
                                    <td><?php echo $cancelacion['idMesa']; ?></td>
                                    <td><?php echo $cancelacion['nombrePlatillo']; ?></td>
                                    <td><?php echo $cancelacion['cantidad']; ?></td>
                                    <td><?php echo $cancelacion['comentarioPlatillo']; ?></td>
                                    <td>
                                        <!-- Botón para aprobar la cancelación -->
                                        <button class="btn btn-success" onclick="aprobarCancelacion('<?php echo $cancelacion['idDetallePedidos']; ?>')">Aprobar</button>
                                        <!-- Botón para rechazar la cancelación -->
                                        <button class="btn btn-danger" onclick="rechazarCancelacion('<?php echo $cancelacion['idDetallePedidos']; ?>')">Rechazar</button>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                <?php } else { ?>
                    <p>No hay solicitudes de cancelación pendientes.</p>
                <?php } ?>
            </div>
        </div>
    </section>
</div>

<script>
    function aprobarCancelacion(idDetallePedidos) {
        // Implementar función para aprobar la cancelación
    }

    function rechazarCancelacion(idDetallePedidos) {
        // Implementar función para rechazar la cancelación
    }
</script>

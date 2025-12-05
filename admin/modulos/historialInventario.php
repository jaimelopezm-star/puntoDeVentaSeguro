<?php
$idInventario = $_GET['idInventario'] ?? null;

if ($idInventario) {
    $historial = InventarioController::ctrVerHistorialInventario($idInventario);
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Historial de "<?php echo $historial[0]["nombre"]?>"</h1>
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
                            <th>#</th>
                            <th>Movimineto</th>
                            <th>Cantidad</th>
                            <th>Motivo</th>
                            <th>Comentario</th>
                            <th>Usuario</th>
                            <th>Fecha</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (isset($historial)) {
                            foreach ($historial as $key => $item) {
                                echo '<tr>
                                    <td>' . ($key + 1) . '</td>
                                    <td>' . $item["movimiento"] . '</td>
                                    <td>' . $item["cantidad"] . '</td>
                                    <td>' . $item["motivo"] . '</td>
                                    <td>' . $item["comentario"] . '</td>
                                    <td>' . $item["nombre_usuario"] . '</td>
                                    <td>' . $item["fechaAlteracion"] . '</td>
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

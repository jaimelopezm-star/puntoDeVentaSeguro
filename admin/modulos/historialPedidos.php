<!-- Tabla paltillos confirmados -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Historial Cuentas Pagadas
                    </h1>
                </div>
                <div class="col-sm-6">
                    
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card">

        <button id="btnVaciarPedidos" class="btn btn-danger">
    Vaciar Pedidos Finalizados
</button>

           

            <div class="card-body">
                <table class="table table-bordered table-striped tablas">
                    <thead>
                        <tr>
                        <th>ID</th>    
                        <th>Mesa</th>
                        <th>Gran total </th>
                        <th>Pago Con</th>
                        <th>Mesero </th>
                        <th>Cancelaciones</th>
                        <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                        $estatus = 4;
                        $CuentaSolicitada = CajaController::ctrCuentaSolicitada($estatus);
                        foreach ($CuentaSolicitada as $key => $cuenta) {
                            #var_dump($CuentaSolicitada);exit();
                           
                           // Si idMesa es igual a 0, mostrar el nombre del cliente
                           $mesaOCliente = ($cuenta["idMesa"] == 0) ? $cuenta["nombre"] : $cuenta["idMesa"];

                            #var_dump($cuenta);exit();
                            echo '<tr>
                                    <td>' . $cuenta["idPedido"] . '</td>
                                    <td>' . $mesaOCliente . '</td>
                                    <td>' ."$". number_format($cuenta["precio_total"]) . '</td>
                                    <td>' ."$". number_format($cuenta["pagoCon"]) . '</td>
                                    <td>' . $cuenta["nombreUsuario"] . '</td>
                                    <td>' . $cuenta["cancelados"] . '</td>
                                   
                                    <td>
                                        <div class="btn-group">
                                             <!-- Botón para "Comanda completa" -->
                                            <button class="btn btn-info btn-sm" onclick="reinprimirTiket(\'' . $cuenta['idPedido'] . '\')">
                                                Reinprimir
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
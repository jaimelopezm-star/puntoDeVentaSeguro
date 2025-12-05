<!-- Tabla pedidos recientes -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Mesas con Pedidos Recientes</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <button id="cargar-platillos" class="btn btn-primary">Cargar Platillos Seleccionados</button>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        
        <div class="card">
            <div class="card-body">
                <!-- Tabla de Pedidos -->
                <table class="table table-bordered table-striped tablas">
                    <thead>
                        <tr>
                            <th>Seleccionar</th>
                            <th>Mesa</th>
                            <th>Mesero</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $estatus = 1;
                        $PedidosRecientes = PedidosRecientesController::ctrMostrarPlatillosPedidosRecientes($estatus);

                        foreach ($PedidosRecientes as $pedido) {
                            $mesaOCliente = ($pedido["idMesa"] == 0) ? $pedido["nombre"] : $pedido["idMesa"];
                            echo '<tr>
                                <td><input type="checkbox" class="checkbox-pedido" value="' . $pedido["idPedido"] . '"></td>
                                <td>' . $mesaOCliente . '</td>
                                <td>' . $pedido["nombreUsuario"] . '</td>
                            </tr>';
                        }
                        ?>
                    </tbody>
                </table>


                <div id="resumen-platillos" style="display: none;" class="mt-4">
    <h3>Resumen de Platillos</h3>
    <table id="tabla-resumen" class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre del Platillo</th>
                <th>Total Cantidad</th>
            </tr>
        </thead>
        <tbody id="resumen-content">
            <!-- Contenido dinámico aquí -->
        </tbody>
    </table>
</div>




                <div id="detalle-platillos" style="display: none;">
    <h3 class="mt-4">Platillos de los Pedidos Seleccionados</h3>
    <table id="tabla-platillos" class="table table-bordered">
        <thead>
            <tr>
                <th>Mesa</th>
                <th>Mesero</th>
                <th>Nombre Platillo</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>Comentario</th>
            </tr>
        </thead>
        <tbody id="platillos-content">
            <!-- Contenido dinámico aquí -->
        </tbody>
    </table>
</div>




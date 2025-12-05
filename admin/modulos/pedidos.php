<!-- Tabla pedidos recientes -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Mis pedidos
                    </h1>
                </div>

                
                <div class="col-sm-6">

                
                    
                </div>

                
            </div>
            
        </div>

        
    </section>

    

    <section class="content">
        
        <div class="card">
        <div class="card-header">
                <button onclick="btnAgregarPedido();" class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarUsuario">
                    Agregar Pedido
                </button>
                <button onclick="btnAgregarPedidoRapido();" class="btn btn-success" data-toggle="modal" data-target="#modalAgregarPedidoRapido">
                    Agregar Pedido Rápido
                </button>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped tablas">
                    <thead>
                        <tr>
                            <th>ID Pedido</th>    
                            <th>Mesa</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
    <?php
        $idUsuario = $_SESSION["id"]; // Aquí obtienes el ID del usuario que inició sesión

        // Obtener pedidos recientes (estatus 1, 2, 3) y que pertenezcan al usuario que inició sesión
        $PedidosRecientes = PedidosRecientesController::ctrMostrarPedidosByIdUsuario($idUsuario);
        //var_dump($PedidosRecientes);exit();
        
        foreach ($PedidosRecientes as $key => $pedido) {
            // Si idMesa es igual a 0, mostrar el nombre del cliente
            $mesaOCliente = ($pedido["idMesa"] == 0) ? $pedido["nombre"] : $pedido["idMesa"];

            // Determinar el enlace dependiendo de si tiene una mesa asignada o no
            if ($pedido["idMesa"] == 0) {
                $detalleUrl = "pedido?id=" . $pedido["idDatos_pedido"] . "&idPedido=" . $pedido["IdPedidoF"];
            } else {
                $detalleUrl = "mesa?id=" . $pedido["idMesa"];
            }
            
            echo '<tr>
                    <td>' . $pedido["IdPedidoF"] . '</td>
                    <td>' . $mesaOCliente . '</td>
                    <td>
                        <div class="btn-group">
                            <button class="btn btn-primary" onclick="window.location.href=\'' . $detalleUrl . '\'">
                                Ver Detalle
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

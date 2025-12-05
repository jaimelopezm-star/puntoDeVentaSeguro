
<!-- Tabla pedidos recientes -->
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Mesas con Pedidos Recientes
                    </h1>
                </div>
                <div class="col-sm-6">
                    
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
                              
                            <th>Mesa</th>
                            <th>Mesero</th>
                            <th>Hora Entrega</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
    <?php
    // Obtener pedidos recientes (estatus 1) y con al menos un detalle de pedido en estatus 1
    $estatus = 1;
    $PedidosRecientes = PedidosRecientesController::ctrMostrarPedidosRecientesM($estatus);
    
    #var_dump($PedidosRecientes);exit();
    

    foreach ($PedidosRecientes as $key => $pedido) {
        // Si idMesa es igual a 0, mostrar el nombre del cliente
        $mesaOCliente = ($pedido["idMesa"] == 0) ? $pedido["nombre"] : $pedido["idMesa"];

        // Simulando el valor de tipoEntrega (esto vendrá de tu lógica o base de datos)
        $tipoEntrega = $pedido["tipoEntrega"]; // Ejemplo: "comer aquí"
        // Condicional para mostrar/ocultar el botón
        $mostrarBoton = ($tipoEntrega === "comer aquí");


        // Determinar el enlace dependiendo de si tiene una mesa asignada o no
        if ($pedido["idMesa"] == 0) {
            $detalleUrl = "pedido?id=" . $pedido["idDatos_pedido"] . "&idPedido=" . $pedido["IdPedidoF"];
        } else {
            $detalleUrl = "mesa?id=" . $pedido["idMesa"];
        }

        // Establecer la zona horaria
        $zonaHoraria = new DateTimeZone('America/Mexico_City'); // Cambia según tu zona horaria

        // Calcular la diferencia de horas entre la hora actual y la horaEntrega
        $horaActual = new DateTime('now', $zonaHoraria);
        $horaEntrega = new DateTime($pedido["horaEntrega"], $zonaHoraria);
        $intervalo = $horaEntrega->diff($horaActual);
        $diferenciaHoras = ($intervalo->invert ? -1 : 1) * ($intervalo->h + $intervalo->days * 24);

        // Determinar clase de fila según la diferencia de horas, solo si idMesa == 0
        $claseFila = "";
        if ($pedido["idMesa"] == 0) {
            if ($diferenciaHoras >= 2) {
                $claseFila = "table-warning"; // Amarillo si el lapso es 5 horas o más
            } elseif ($diferenciaHoras <= 3) {
                $claseFila = "table-danger"; // Rojo si el lapso es 3 horas o menos
            }
        }
        #var_dump($diferenciaHoras);

        echo '<tr class="' . $claseFila . '">
            
            <td>' . $mesaOCliente . '</td>
            <td>' . $pedido["nombreUsuario"] . '</td>
            <td>' . $pedido["horaEntrega"] . '</td>

            <td class="text-center">
                <div class="btn-group justify-content-center">
    <!-- Botón para "Comanda completa" -->
    <button class="btn btn-primary" title="Imprimir Comanda Completa" onclick="imprimirComandaCompleta(\'' . $pedido["idPedido"] . '\')">
        <i class="fas fa-receipt"></i> 
    </button>

    <!-- Botón para "Comanda Adicion" -->
    <button class="btn btn-warning text-white" title="Imprimir Comanda de Adición" onclick="imprimirComandaAdicion(\'' . $pedido["idPedido"] . '\')">
        <i class="fas fa-plus-circle"></i> 
    </button>

    <!-- Botón para "Ver Detalle" -->
    <button class="btn btn-info" title="Ver Detalle del Pedido" onclick="window.location.href=\'' . $detalleUrl . '\'">
        <i class="fas fa-eye"></i> 
    </button>';

                // Botón para "Ver Asignar a Mesa(s)" basado en tipoEntrega
                if ($pedido["tipoEntrega"] === "comer aquí") {
                    echo '<button class="btn btn-info" title="Asignar a Mesa(s)" onclick="abrirModalAsignarMesa(\'' . $pedido["idPedido"] . '\')">
                            <i class="material-icons-outlined">table_restaurant</i>


                          </button>';
                }

echo '      </div>
        </td>
    </tr>';
    }
    ?>
</tbody>

                </table>
            </div>
        </div>
    </section>
    <section class="content">
        
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped tablas">
                <thead>
                    <tr>
                    <th>ID Pedido</th>    
                        <th>Mesa</th>
                        <th>Mesero</th>
                        <th>Hora de Entrega</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        // Obtener pedidos recientes (estatus 1) y con al menos un detalle de pedido en estatus 1
                        $estatus = 1;
                        $PedidosRecientes = PedidosRecientesController::ctrMostrarPedidosRecientesM2($estatus);
                        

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
        <td>' . $pedido["idPedido"] . '</td>
        <td>' . $mesaOCliente . '</td>
        <td>' . $pedido["nombreUsuario"] . '</td>
        <td>' . date("d/m/Y H:i", strtotime($pedido["horaEntrega"])) . '</td> <!-- Agregada la horaEntrega -->
        <td class="text-center">
            <div class="btn-group justify-content-center">
                <!-- Botón para "Comanda completa" -->
    <button class="btn btn-primary" title="Imprimir Comanda Completa" onclick="imprimirComandaCompleta(\'' . $pedido["idPedido"] . '\')">
        <i class="fas fa-receipt"></i> 
    </button>

    <!-- Botón para "Comanda Adicion" -->
    <button class="btn btn-warning text-white" title="Imprimir Comanda de Adición" onclick="imprimirComandaAdicion(\'' . $pedido["idPedido"] . '\')">
        <i class="fas fa-plus-circle"></i> 
    </button>
                <!-- Botón para "Ver Detalle" -->
                <button class="btn btn-info" title="Ver Detalle del Pedido" onclick="window.location.href=\'' . $detalleUrl . '\'">
                    <i class="fas fa-eye"></i> 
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


<!-- Modal para seleccionar la mesa -->
<div class="modal fade" id="modalSeleccionarMesa" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asignar Mesa</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row" id="contenedorMesas">
                        <!-- Aquí se cargarán las mesas dinámicamente -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para seleccionar el mesero -->
<div class="modal fade" id="modalSeleccionarMesero" tabindex="-1" role="dialog" aria-labelledby="modalSeleccionarMeseroLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSeleccionarMeseroLabel">Seleccionar Mesero</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <h6>Selecciona un mesero:</h6>
                <div id="contenedorMeseros" class="row"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<script>
    

    $(document).ready(function() {
        // Inicializar DataTable cuando la ventana haya terminado de cargar
        $(window).on('load', function () {
            $('.tablas').DataTable().columns.adjust().draw();
        });

    
    });

</script>
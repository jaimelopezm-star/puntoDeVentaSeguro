<?php
$idPedido = 0;
$idPedidoRaiz = 0;
$idUsuario = $_SESSION["id"];
if (isset($_GET['id'])) {
    /*Es el id del detalle del pedido */
    $idPedido = $_GET['id'];
} else {
    //echo "ID del Pedido no especificado.";
}
if (isset($_GET['idPedido'])) {
    /*Es el id del detalle del pedido */
    $idPedidoRaiz = $_GET['idPedido'];
} else {
    //echo "ID del Pedido no especificado.";
}

//para recibir los datos 
$estatus = 0;
$valor = 0;

if ($idPedido == 0) {
    
    $PlatillosMesa = MesaController::ctrMostrarPlatillosPedidosSinIdRaizIdDetallePedi($estatus, $valor, $idUsuario);
    $ids = []; // Array to store the IDs
}else {

    $PlatillosMesa = PedidosController::ctrMostrarPlatillosPedidosConIdRaizIdDetallePedi($estatus, $valor, $idUsuario, $idPedido, $idPedidoRaiz);
    $ids = []; // Array to store the IDs
}

foreach ($PlatillosMesa as $key => $platillo) {
    $ids[] = $platillo["idDetallePedidos"]; // Collecting the IDs
    
}

// Obtener platillos confirmados
$PlatillosConfirmados = PedidosController::ctrMostrarPlatillosConfirmadosByIdDatosPed($idPedido, $idPedidoRaiz, $idUsuario);

// **Cálculo del total combinado**
$totalPreciosCombinados = 0; // Inicializar el total combinado
$hayPreciosCero = false; // Bandera para precios en 0

// **Sumar precios de la tabla PlatillosMesa**
foreach ($PlatillosMesa as $platillo) {
    $precio = floatval($platillo["precioPlatillo"]);
    $cantidad = intval($platillo["cantidad"]);
    $subtotal = $precio * $cantidad; // Multiplicar cantidad por precio
    $totalPreciosCombinados += $subtotal; // Sumar al total combinado
    if ($precio == 0) {
        $hayPreciosCero = true;
    }
}


// **Sumar precios de la tabla PlatillosConfirmados**
foreach ($PlatillosConfirmados as $platillo) {
    if (isset($platillo['estatusPlatillo']) && $platillo['estatusPlatillo'] == 4) {
        continue; // Omitir platillos con estatusPlatillo = 4
    }
    $precio = floatval($platillo["precioPlatillo"]);
    $cantidad = intval($platillo["cantidad"]);
    $subtotal = $precio * $cantidad; // Multiplicar cantidad por precio
    $totalPreciosCombinados += $subtotal; // Sumar al total combinado
    if ($precio == 0) {
        $hayPreciosCero = true;
    }
}

?>

<!-- Vista Pedidos -->
<div class="content-wrapper">
    <!-- Título de la vista -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Pedidos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Pedidos</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulario para el pedido -->
    <section class="content">
        <div class="card">
            <div class="card-header">
                <h3>Información del Pedido</h3>
            </div>

            
            <div class="card-body">
                
                <form id="pedidoForm" method="post">
                    <div class="form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                        <input type="text" class="form-control" id="idPedidoRaiz" name="idPedidoRaiz" hidden >
                        <input name="idUsuarioInfP" id="idUsuarioInfP" value="<?php echo $_SESSION["id"] ?>" autocomplete="off" class="form-control input-lg" type="hidden">
                    </div>

                    <div class="form-group">
                        <label for="telefono">Teléfono:</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono" maxlength="10" required>
                    </div>

                    <!-- Switch para seleccionar el tipo de entrega -->
                    <div class="form-group">
                        <label for="tipoEntrega">Tipo de Entrega:</label>
                        <select class="form-control" id="tipoEntrega" name="tipoEntrega">
                            <option value="llevar">Para llevar</option>
                            <option value="domicilio">Envío a domicilio</option>
                            <option value="comer aquí">Comer aquí</option>
                        </select>
                    </div>

                    <!-- Campo para la dirección (solo si es envío a domicilio) -->
                    <div class="form-group" id="direccionGroup" style="display:none;">
                        <label for="direccion">Dirección:</label>
                        <input type="text" class="form-control" id="direccion" name="direccion">
                    </div>

                    <div class="form-group">
  <label for="fechaHoraEntrega">Fecha y Hora de Entrega:</label>
  <input type="datetime-local" class="form-control" id="fechaHoraEntrega" name="fechaHoraEntrega" required>
</div>



                    <!-- Botón para guardar o actualizar el pedido -->
<button type="button" class="btn btn-primary" 
    onclick="<?php if ($idPedido > 0 && $idPedidoRaiz > 0) {
        echo "validarFormularioYactualizarPedido('{$idPedido}', '{$idPedidoRaiz}', '" . implode(',', $ids) . "')"; 
    } else {
        echo "validarFormularioYguardarPedido('" . implode(',', $ids) . "')"; 
    } ?>">
    <?php if ($idPedido > 0 && $idPedidoRaiz > 0) {
        echo "Actualizar Pedido";
    } else {
        echo "Guardar Pedido";
    } ?>
</button>


                </form>
            </div>
        </div>

        <section class="content">
        <div class="card">
        <div class="card-header">
                <h3>Comanda para imprimir<button class="btn btn-primary float-sm-right" data-toggle="modal" data-target="#modalAgregarPlatilloPed">
                    Agregar Platillo
                </button> </h3>
                
            </div>
            
            <!-- Tabla de platillos a confirmar -->
            <div class="card-body">
                <table class="table table-bordered table-striped tablas tablaPedidos">

                <div class="form-group">
                    <select id="selectPlatilloPed" class="form-control select2" style="width: 100%;">
                        <option value="" disabled selected>Seleccione un platillo</option>
                        <?php
                        $Platillos = PlatillosController::ctrMostrarPlatillosController($item, $valor);
                        foreach ($Platillos as $platillo) {
                            echo '<option value="' . $platillo["idplatillos"] . '" 
                                        data-precio="' . $platillo["precio"] . '" 
                                        data-nombre="' . $platillo["nombrePlatillo"] . '">'
                                    . $platillo["nombrePlatillo"] . ' - $' . $platillo["precio"] . 
                                '</option>';
                        }
                        ?>
                    </select>
                </div>


                    <thead>
                        <tr>
                            <th>Platillo</th>
                            <th>Cantidad</th>
                            <th>Comentario</th>
                            <th>PU</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $estatus = 0;
                        $valor = 0;
                        #var_dump("aaaa" . $idPedido, );
                        if ($idPedido == 0) {
                            #var_dump("entro en el primero");
                            $PlatillosMesa = MesaController::ctrMostrarPlatillosPedidosSinIdRaizIdDetallePedi($estatus, $valor, $idUsuario);
                            $ids = []; // Array to store the IDs
                            #var_dump("1".$PlatillosMesa);
                        }else {
                            #var_dump("entro en el segundo ". "idDatosPedido". $idPedido .  "idPedidoRaiz". $idPedidoRaiz);
                            $PlatillosMesa = PedidosController::ctrMostrarPlatillosPedidosConIdRaizIdDetallePedi($estatus, $valor, $idUsuario, $idPedido, $idPedidoRaiz);
                            $ids = []; // Array to store the IDs
                            #var_dump($PlatillosMesa);exit();
                        }

                        
                        
                        foreach ($PlatillosMesa as $key => $platillo) {
                            // Determinar la clase para el color de la fila
                        $rowClass = '';
                        if (in_array($platillo["categoria"], [1, 2, 3])) {
                            $rowClass = 'table-primary'; // Azul para categorías 1, 2 y 3
                        }


                            $ids[] = $platillo["idDetallePedidos"]; // Collecting the IDs
                             echo '<tr class="' . $rowClass . '">
                                    <td>' . $platillo["nombrePlatillo"] . '</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <button class="btn btn-danger btn-sm" onclick="cambiarCantidadPed(\'' . $platillo["idDetallePedidos"] . '\', -1)">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                            </div>
                                          <input type="text" class="form-control text-center" value="' . $platillo["cantidad"] . '" readonly style="max-width: 40px;" data-detalle-id="' . $platillo["idDetallePedidos"] . '">
                                            <div class="input-group-append">
                                                <button class="btn btn-success btn-sm" onclick="cambiarCantidadPed(\'' . $platillo["idDetallePedidos"] . '\', 1)">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                    <input 
                                        type="text" 
                                        class="form-control form-control-sm comentario-input" 
                                        value="' . htmlspecialchars($platillo["comentarioPlatillo"]) . '"
                                        onchange="actualizarComentarioPed(\'' . $platillo["idDetallePedidos"] . '\', this.value)">
                                    </td>
                                    <td>' . ($platillo["precioPlatillo"] == 0 ? '<span class="badge badge-warning">Precio variable</span>' : "$" . number_format($platillo["precioPlatillo"], 2)) . '</td>
                            
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-danger" onclick="eliminarPlatilloMesa(\'' . $platillo["idDetallePedidos"] . '\', )">
                                                <i class="fa-solid fa fa-trash"></i>
                                            </button>
                                            <button class="btn btn-warning" data-toggle="modal" data-target="#modalEditarPlatillo" onclick="showModalEditarPlatilloM(\'' . $platillo["nombrePlatillo"] . '\', \'' . $platillo["idDetallePedidos"] . '\', \'' . $platillo["cantidad"] . '\', \'' . $platillo["comentarioPlatillo"] . '\')">
                                                <i class="fa-solid fa fa-pen"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>';
                        }
                        ?>
                    </tbody>
                </table>
                           <!-- Button to confirm orders -->
            <div class="d-flex justify-content-center align-items-center mt-3">
                <form method="post">
                <button type="button" name="confirmarPedidosP"  
                    style="display: <?php echo (count($ids) > 0) && ($idPedido > 0) ? 'inline-block' : 'none'; ?>;" 
                    class="btn btn-success" 
                    onclick="confirmarPlatillo('<?php echo implode(',', $ids); ?>', '<?php echo $idPedido; ?>', '<?php echo $idPedidoRaiz; ?>')">
                    Confirmar Pedidos
                </button>


                </form>
            </div>
            </div>
        </div>
    </section>

        <!-- Tabla de platillos confirmados -->
        <div class="card mt-3">
            <div class="card-header">
                <h3>Platillos Confirmados</h3>
            </div>
            <div class="card-body">
            <table class="table table-bordered table-striped tablas tablaConfirmadosP">
                    <thead>
                        <tr>
                            <th>Platillo</th>
                            <th>Cantidad</th>
                            <th>Comentario</th>
                            <th>PU</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
    <?php
    $idDatos_pedido = $idPedido;
    $idPedidoRaiz = PedidosController::ctrObtenerPedido($idPedido);
    #var_dump($idPedidoRaiz["data"]["idPedidoF"]);
    $idPedidoRaiz = isset($idPedidoRaiz["data"]["idPedidoF"]) ? $idPedidoRaiz["data"]["idPedidoF"] : 0;
    $PlatillosMesa = PedidosController::ctrMostrarPlatillosConfirmadosByIdDatosPed($idDatos_pedido, $idPedidoRaiz, $idUsuario);
    
    
    $idsCambiarStatus = []; // Array para almacenar los IDs
    foreach ($PlatillosMesa as $key => $platillo) {
        // Lógica para asignar clase de color según la categoría o estatus
        if ($platillo['estatusPlatillo'] == 4) {
            $rowClass = 'table-danger'; // Rojo para cancelados
        } elseif (in_array($platillo["categoria"], [1, 2, 3])) {
            $rowClass = 'table-primary'; // Azul claro para categorías 1, 2, 3
        } else {
            $rowClass = '';
        }

        if ($platillo['estatusPlatillo'] != 4) {
            $idsCambiarStatus[] = $platillo["idDetallePedidos"];
        }

        // Determinar el estado del botón y si debe tener acción
        $estadoBoton = "";
        $textoBoton = "";
        $onclick = "";

        if ($platillo['estatusPlatillo'] == 3) {
            $estadoBoton = "btn-warning";
            $textoBoton = "Cancelación Solicitada";
            $onclick = ""; // Sin acción
        } elseif ($platillo['estatusPlatillo'] == 4) {
            $estadoBoton = "btn-danger";
            $textoBoton = "Cancelado";
            $onclick = ""; // Sin acción
        } else {
            $estadoBoton = "btn-info";
            $textoBoton = "Cancelar";
            $onclick = 'onclick="solicitarCancelacion(\'' . $platillo["idDetallePedidos"] . '\')"';
        }

       echo '<tr class="' . $rowClass . '">
                <td>' . $platillo["nombrePlatillo"] . '</td>
                <td>' . $platillo["cantidad"] . '</td>
                <td>' . $platillo["comentarioPlatillo"] . '</td>
               <td>' . ($platillo["precioPlatillo"] == 0 ? '<span class="badge badge-warning">Precio variable</span>' : "$" . number_format($platillo["precioPlatillo"], 2)) . '</td>

                <td>
                    <div class="btn-group">
                        <button class="btn ' . $estadoBoton . '" ' . $onclick . '>
                            ' . $textoBoton . '
                        </button>
                    </div>
                </td>
            </tr>';
    }
    ?>
</tbody>

                </table>

                <!-- Botón para confirmar mesa -->
                <div class="d-flex justify-content-center align-items-center mt-3">
                    <form method="post">
                        <button type="button" name="confirmarMesaP" class="btn btn-success"  style="display: <?php echo (count($idsCambiarStatus) > 0 ) ? 'inline-block' : 'none'; ?>;" 
                            onclick="confirmarMesaJSPed('<?php echo implode(',', $ids) ?>', '<?php echo implode(',', $idsCambiarStatus) ?>', '<?php echo isset($platillo['idPedido']) ? $platillo['idPedido'] : '' ?>')">
                            Solicitar Cuenta
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>


 <!-- Para poner el total de la cuenta -->
 <section class="content">
    <div class="card mt-3">
        <div class="card-body text-center">
            <h4 style="color: green;">
                Total de la Cuenta: <span id="totalCuentaP">$0.00</span>
            </h4>
            <?php if ($hayPreciosCero) { ?>
                <p class="text-warning">
                    Nota: Algunos precios son variables y están configurados como 0.
                </p>
            <?php } ?>
        </div>
    </div>
</section>


<!-- Modal para Agregar Platillo -->
<div class="modal fade" id="modalAgregarPlatilloPed" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form role="form" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Platillo</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <table class="table table-bordered table-striped tablas">
                            <thead>
                                <tr>
                                    <th>Platillo</th>
                                    <th>Precio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $item=0;
                                $valor=0;
                                $Platillos = PlatillosController::ctrMostrarPlatillosController($item, $valor);
                                foreach ($Platillos as $platillo) {
                                    echo '<tr>
                                            <td>' . $platillo["nombrePlatillo"] . '</td>
                                            <td>' . $platillo["precio"] . '</td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-success" onclick="showModalAgregarPlaPed(\'' . $platillo["idplatillos"] . '\', \'' . $platillo["nombrePlatillo"] . '\', \'' . $platillo["precio"] . '\')">
                                                        <i class="fa-solid fa fa-plus"></i>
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
                <div class="modal-footer">
                    <!-- Botones de acción del modal -->
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para Detalles de Agregar Platillo -->
<div class="modal fade" id="modalDetalleAgrePlatilloPed" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form role="form" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">Detalles del Platillo</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                    <i class="fa fa-utensils"></i> <!-- Icono para el platillo -->
                                    </span>
                                </div>
                                <input name="idPlatillo" id="idPlatillo" autocomplete="off" class="form-control input-lg" type="text" placeholder="Platillo" required hidden>
                                <input name="idMesa" id="idMesa" autocomplete="off" class="form-control input-lg" type="text" placeholder="IdMes" required hidden>
                                <input name="nombrePlatillo" id="nombrePlatillo" autocomplete="off" class="form-control input-lg" type="text" placeholder="Platillo" required readonly>
                                <input name="idUsuario" id="idUsuario" value="<?php echo $_SESSION["id"] ?>" autocomplete="off" class="form-control input-lg" type="hidden">
                                <input name="idDatos_pedido" id="idDatos_pedido" value="<?php echo $idPedido ?>" autocomplete="off" class="form-control input-lg" type="hidden">
                                <input name="idPedido" id="idPedido" value="<?php echo $idPedidoRaiz ?>" autocomplete="off" class="form-control input-lg" type="hidden">
                                
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                    <i class="fa fa-sort-numeric-up"></i> <!-- Icono para cantidad -->
                                    </span>
                                </div>
                                <input name="cantidad" id="cantidad" autocomplete="off" class="form-control input-lg" type="number" placeholder="Cantidad" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                    <i class="fa fa-dollar-sign"></i> <!-- Icono de signo de pesos -->
                                    </span>
                                </div>
                                <input name="precioPlatillo" id="precioPlatillo" autocomplete="off" class="form-control input-lg" type="number" placeholder="precioPlatillo" readonly required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                    <i class="fa fa-comment"></i> <!-- Icono para comentarios -->
                                    </span>
                                </div>
                                <textarea name="comentarios" id="comentarios" autocomplete="off" class="form-control input-lg" placeholder="comentarios" ></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>
                    <button type="button" class="btn btn-primary" onclick="validarYAgregarPlatilloPedido();">Guardar platillo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para Editar Platillo en mesa -->
<div class="modal fade" id="ModalEditarPlatilloM" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form role="form" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">Editar Platillo en Pedido</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fa fa-user"></i>
                                    </span>
                                </div>
                                <input name="nombrePlatilloEdit" id="nombrePlatilloEdit" autocomplete="off" class="form-control input-lg" type="text" placeholder="Platillo" required readonly>
                                <input name="idUsuarioEdit" id="idUsuarioEdit" value="<?php echo $_SESSION["id"] ?>" autocomplete="off" class="form-control input-lg" type="hidden">
                                <input name="idPedidoEdit" id="idPedidoEdit" autocomplete="off" class="form-control input-lg" type="hidden">
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fa fa-key"></i>
                                    </span>
                                </div>
                                <input name="cantidadEdit" id="cantidadEdit" autocomplete="off" class="form-control input-lg" type="number" placeholder="Cantidad" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fa fa-lock"></i>
                                    </span>
                                </div>
                                <textarea name="comentariosEdit" id="comentariosEdit" autocomplete="off" class="form-control input-lg" placeholder="comentarios" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>
                    <button type="button" class="btn btn-primary" onclick="validarYEditarPlatilloMesa();">Guardar platillo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<input type="hidden" id="idPedido" value="<?php echo $idPedidoRaiz ?>">
<input type="hidden" id="idDatos_pedido"  value="<?php echo $idPedido ?>">

<!-- Modal para Detalles de Agregar Platillo -->
<div class="modal fade" id="modalDetalleAgregarPlatillo" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form role="form" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h4 class="modal-title">Detalles del Platillo</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nombrePlatillo">Platillo:</label>
                            <input name="idPlatillo" id="idPlatillo" autocomplete="off" class="form-control" type="text" hidden>
                            <input name="nombrePlatillo" id="nombrePlatillo" autocomplete="off" class="form-control" type="text" required readonly>
                            <input name="idUsuario" id="idUsuario" value="<?php echo $_SESSION["id"] ?>" autocomplete="off" class="form-control" type="hidden">
                            <input name="idMesa" id="idMesa" value="0" autocomplete="off" class="form-control" type="hidden"> <!-- idMesa será 0 -->
                            <input name="idPedido" id="idPedido" value="<?php echo $idPedidoRaiz["id"] ?>" autocomplete="off" class="form-control" type="">
                        </div>

                        <div class="form-group">
                            <label for="cantidad">Cantidad:</label>
                            <input name="cantidad" id="cantidad" autocomplete="off" class="form-control" type="number" required>
                        </div>

                        <div class="form-group">
                            <label for="precioPlatillo">Precio:</label>
                            <input name="precioPlatillo" id="precioPlatillo" autocomplete="off" class="form-control" type="number" required readonly>
                        </div>

                        <div class="form-group">
                            <label for="comentarios">Comentarios:</label>
                            <textarea name="comentarios" id="comentarios" autocomplete="off" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Salir</button>
                    <button type="button" class="btn btn-primary" onclick="agregarPlatilloMesa()">Guardar platillo</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal Crear cuenta Ped -->
<div class="modal fade" id="modalCreCuentaPed" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabelPed">Detalles del Pedido</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="pedidoFormPed">
          <!-- Inputs dinámicos se agregarán aquí -->
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" onclick="guardarCambiosPed()">Imprimir Cuenta</button>
      </div>
    </div>
  </div>
</div>



<script>
$(document).ready(async function() {
    // Obtener el idPedido desde PHP
    let idPedido = "<?php echo $idPedido; ?>";

    // Si existe un idPedido, cargar la información del pedido
    if (idPedido) {
        await cargarPedido(idPedido);
    }
});

$(document).ready(function() {
        // Initialize DataTable when the modal is shown
        $('#modalAgregarPlatilloPed').on('shown.bs.modal', function () {
            $('.tablas').DataTable().columns.adjust().draw();
        });
    });


    $(document).ready(function() {
        // Inicializar DataTable cuando la ventana haya terminado de cargar
        $(window).on('load', function () {
            $('.tablas').DataTable().columns.adjust().draw();
        });

    
    });

async function cargarPedido(idPedido) {
    let datos = new FormData();
    datos.append("idPedido", idPedido);

    let respuesta = await postFetchData("ajaxcall/pedidos.ajax.php?funct=ajaxObtenerPedido", [], datos);
    if (respuesta.success) {
        let pedido = respuesta.data;
        $("#nombre").val(pedido.nombre);
        $("#idPedidoRaiz").val(pedido.idPedido);
        $("#telefono").val(pedido.telefono);
        $("#tipoEntrega").val(pedido.tipoEntrega);
        if (pedido.tipoEntrega === 'domicilio') {
            $("#direccionGroup").show();
            $("#direccion").val(pedido.direccion);
        } else {
            $("#direccionGroup").hide();
        }
        $("#fechaHoraEntrega").val(pedido.horaEntrega);
    } else {
        alertify.error("Error al cargar el pedido.");
    }
}

$(document).ready(function () {
  $('#selectPlatilloPed').select2({
    placeholder: "Seleccione un platillo",
    allowClear: true,
    width: '100%',
    language: {
      noResults: function () {
        return "No se encontraron platillos";
      }
    }
  });
});

// Variable global para almacenar los IDs de los platillos
let idsPlatillos = [<?php echo implode(',', $ids); ?>];

$("#selectPlatilloPed").on("change", async function () {
  const select = $(this);
  const selected = select.find("option:selected");

  const idPlatillo = selected.val();
  const nombrePlatillo = selected.data("nombre");
  const precioPlatillo = selected.data("precio");
  const idUsuario = $("#idUsuario").val();
  const idMesa = $("#idMesa").val();

  if (idPlatillo === "") return;

  showSpinner(this);
  const originalValue = select.val();

  try {
    let datos = new FormData();
    datos.append("idPlatillo", idPlatillo);
    datos.append("cantidad", 1);
    datos.append("precioPlatillo", precioPlatillo);
    datos.append("comentarios", "");
    datos.append("idUsuario", idUsuario);
    datos.append("idMesa", idMesa);
    datos.append("idPedido", $("#idPedido").val());
    datos.append("idDatos_pedido", $("#idDatos_pedido").val());

    const response = await fetch("ajaxcall/pedidos.ajax.php?funct=ajaxAgregarPlatilloPedido", {
      method: "POST",
      body: datos,
    });

    if (!response.ok) throw new Error(await response.text());
    const respuesta = await response.json();

    if (respuesta["success"] != 1) {
      throw new Error(respuesta["msg"] || "No se pudo agregar el platillo.");
    }

    Swal.fire({
      position: 'top-end',
      icon: 'success',
      title: 'Platillo Agregado',
      showConfirmButton: false,
      timer: 500,
    });

        select.val("").trigger("change");

        // Agregar el nuevo ID al array global
        idsPlatillos.push(respuesta["idDetalle"]);

    const nuevaFila = `
      <tr>
        <td>${nombrePlatillo}</td>
        <td>
          <div class="input-group input-group-sm">
            <div class="input-group-prepend">
              <button class="btn btn-danger btn-sm" onclick="cambiarCantidadPed('${respuesta["idDetalle"]}', -1)">
                <i class="fas fa-minus"></i>
              </button>
            </div>
             <input type="text" class="form-control text-center" value="1" readonly style="max-width: 40px;" data-detalle-id="${respuesta["idDetalle"]}">
            <div class="input-group-append">
              <button class="btn btn-success btn-sm" onclick="cambiarCantidadPed('${respuesta["idDetalle"]}', 1)">
                <i class="fas fa-plus"></i>
              </button>
            </div>
          </div>
        </td>
        <td>
          <input
            type="text"
            class="form-control form-control-sm comentario-input"
            value=""
            onchange="actualizarComentarioPed('${respuesta["idDetalle"]}', this.value)">
        </td>
        <td>$${parseFloat(precioPlatillo).toFixed(2)}</td>
        <td>
          <div class="btn-group">
            <button class="btn btn-danger" onclick="eliminarPlatilloMesa('${respuesta["idDetalle"]}')">
              <i class="fa-solid fa fa-trash"></i>
            </button>
            <button class="btn btn-warning" data-toggle="modal" data-target="#modalEditarPlatilloPedido" onclick="showModalEditarPlatilloPedidoM('${nombrePlatillo}', '${respuesta["idDetalle"]}', '1', '')">
              <i class="fa-solid fa fa-pen"></i>
            </button>
          </div>
        </td>
      </tr>
    `;

        const tablaPedidos = $('.tablaPedidos').DataTable();
        if (tablaPedidos) {
            tablaPedidos.row.add($(nuevaFila)).draw(false);
        } else {
            const tablaComandaPedidos = document.querySelector('.tablaPedidos tbody');
            if (tablaComandaPedidos) {
                tablaComandaPedidos.insertAdjacentHTML('beforeend', nuevaFila);
            }
        }

        actualizarTotalCuentaP();
        actualizarBotonGuardarPedido(); // Actualizar el botón de guardar
        actualizarBotonConfirmarPedido(); // Actualizar el botón de confirmar
        actualizarBotonConfirmarMesa(); // ¡Llamar a la nueva función!

  } catch (error) {
    select.val(originalValue).trigger("change");
    Swal.fire({
      icon: "error",
      title: "Error al agregar platillo",
      text: error.message || "Error de conexión. Intenta nuevamente.",
    });
  } finally {
    hideSpinner(this);
  }
});

// Función para actualizar el botón "Guardar Pedido" con los IDs de los detalles
function actualizarBotonGuardarPedido() {
    const idsDetallesPedido = [];
    $('.tablaPedidos tbody tr').each(function() {
        const idDetalle = $(this).find('input[data-detalle-id]').data('detalle-id');
        if (idDetalle) {
            idsDetallesPedido.push(idDetalle);
        }
    });

    const btnGuardarPedido = $("button[type='button'].btn-primary"); // Selecciona el botón por su tipo y clase
    const idPedidoActual = $("#idPedido").val();
    const idPedidoRaizActual = $("#idDatos_pedido").val(); // Asumiendo que este es el idPedidoRaiz

    if (idsDetallesPedido.length > 0) {
        if (idPedidoActual > 0 && idPedidoRaizActual > 0) {
            btnGuardarPedido.attr('onclick', `validarFormularioYactualizarPedido('${idPedidoActual}', '${idPedidoRaizActual}', '${idsDetallesPedido.join(',')}')`);
            btnGuardarPedido.text('Actualizar Pedido');
        } else {
            btnGuardarPedido.attr('onclick', `validarFormularioYguardarPedido('${idsDetallesPedido.join(',')}')`);
            btnGuardarPedido.text('Guardar Pedido');
        }
        btnGuardarPedido.prop('disabled', false); // Habilitar el botón si hay platillos
    } else {
        btnGuardarPedido.prop('disabled', true); // Deshabilitar si no hay platillos
        if (idPedidoActual > 0 && idPedidoRaizActual > 0) {
            btnGuardarPedido.text('Actualizar Pedido'); // Mantener el texto si ya existía el pedido
        } else {
            btnGuardarPedido.text('Guardar Pedido');
        }
    }
}

// Función para actualizar SOLO los IDs de platillos en el botón de confirmar pedidos
function actualizarBotonConfirmarPedido() {
    const btnConfirmar = $("button[name='confirmarPedidosP']");
    const idPedido = $("#idPedido").val();   // Obtener el idPedido actual

    // Condiciones para mostrar el botón:
    // 1. Debe haber al menos un platillo (idsPlatillos.length > 0)
    // 2. Debe existir un idPedido válido (idPedido y no vacío/0)
    if (idsPlatillos.length > 0 && idPedido && idPedido !== "0") {
        // Obtener el onclick actual para mantener los parámetros existentes
        const currentOnClick = btnConfirmar.attr('onclick') || '';
        const matches = currentOnClick.match(/confirmarPlatillo\('([^']+)',\s*'([^']+)',\s*'([^']+)'\)/);

        // Mantener los valores existentes de idPedido e idPedidoRaiz
        const idPedidoParaConfirmar = matches && matches[2] ? matches[2] : $("#idDatos_pedido").val();
        const idPedidoRaizParaConfirmar = matches && matches[3] ? matches[3] : ($("#idPedidoRaiz").val() || idPedido);

        // Actualizar SOLO el primer parámetro (IDs) manteniendo los otros dos
        btnConfirmar
            .show()
            .attr('onclick', `confirmarPlatillo('${idsPlatillos.join(',')}', '${idPedidoParaConfirmar}', '${idPedidoRaizParaConfirmar}')`);
    } else {
        btnConfirmar.hide();
    }
}

function actualizarBotonConfirmarMesa() {
    const idsPlatillosConfirmar = [];
    $('.tablaPedidos tbody tr').each(function() {
        const idDetalle = $(this).find('input[data-detalle-id]').data('detalle-id');
        if (idDetalle) {
            idsPlatillosConfirmar.push(idDetalle);
        }
    });

    const btnConfirmarMesa = $("button[name='confirmarMesaP']");
    const currentOnClick = btnConfirmarMesa.attr('onclick') || '';
    const matches = currentOnClick.match(/confirmarMesaJSPed\('([^']*)',\s*'([^']*)',\s*'([^']*)'\)/);

    let idsCambiarStatusParaUsar = '';
    let idPedidoParaUsar = '';

    

    if (matches) {
        idsCambiarStatusParaUsar = matches[2];
        idPedidoParaUsar = matches[3];
    } else {
        console.log('No se encontraron los tres argumentos en el onclick.');
    }

    const nuevoOnClick = `confirmarMesaJSPed('${idsPlatillosConfirmar.join(',')}', '${idsCambiarStatusParaUsar}', '${idPedidoParaUsar}')`;
    btnConfirmarMesa.attr('onclick', nuevoOnClick);

  
}

</script>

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

// **Sumar precios totales de la tabla PlatillosMesa**
foreach ($PlatillosMesa as $platillo) {
    $precioTotal = floatval($platillo["precioT"]); // Usamos precioT directamente
    $totalPreciosCombinados += $precioTotal; // Sumar al total combinado
    if ($precioTotal == 0) {
        $hayPreciosCero = true;
    }
}

// **Sumar precios totales de la tabla PlatillosConfirmados**
foreach ($PlatillosConfirmados as $platillo) {
    if (isset($platillo['estatusPlatillo']) && $platillo['estatusPlatillo'] == 4) {
        continue; // Omitir platillos con estatusPlatillo = 4
    }
    $precioTotal = floatval($platillo["precioT"]); // Usamos precioT directamente
    $totalPreciosCombinados += $precioTotal; // Sumar al total combinado
    if ($precioTotal == 0) {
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
                
                <form id="pedidoFormRapido" method="post">
                    <div class="form-group">
                        <label for="nombre">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                        <input type="text" class="form-control" id="idPedidoRaiz" name="idPedidoRaiz" hidden >
                        <input name="idUsuarioInfP" id="idUsuarioInfP" value="<?php echo $_SESSION["id"] ?>" autocomplete="off" class="form-control input-lg" type="hidden">
                    </div>

                   



                    <!-- Botón para guardar o actualizar el pedido -->
<button type="button" class="btn btn-primary" id="btnGuardarPedidoRapido"
    onclick="<?php if ($idPedido > 0 && $idPedidoRaiz > 0) {
        echo "validarFormularioYactualizarPedidoRapido('{$idPedido}', '{$idPedidoRaiz}', '" . implode(',', $ids) . "')"; 
    } else {
        echo "validarFormularioYguardarPedidoRapido('" . implode(',', $ids) . "')"; 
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
                    Agregar Producto
                </button> </h3>
            </div>

            
            <!-- Tabla de platillos a confirmar -->
            <div class="card-body">
                <table class="table table-bordered table-striped tablas tablaPedidos">

                <div class="form-group">
                    <select id="selectPlatilloPedRapido" class="form-control select2" style="width: 100%;">
                        <option value="" disabled selected>Seleccione un platillo</option>
                        <?php
                        $Platillos = PlatillosController::ctrMostrarPlatillosController($item, $valor);
                        foreach ($Platillos as $platillo) {
                            echo '<option value="' . $platillo["idplatillos"] . '" 
                                        data-precio="' . $platillo["precio"] . '" 
                                        data-nombre="' . $platillo["nombrePlatillo"] . '"
                                        data-unidad_medida="' . htmlspecialchars($platillo["unidad_medida"]) . '">'
                                    . $platillo["nombrePlatillo"] . ' - $' . $platillo["precio"] . 
                                '</option>';
                        }
                        ?>
                    </select>
                </div>


                    <thead>
                        <tr>
                            <th class="all">Producto</th>
                            <th class="text-center all"  >Cantidad</th>
                            <th hidden>Comentario</th>
                            <th class="text-center all">Precio Total</th>
                            <th>PU</th>
                            <th>Acciones</th>
                            <th hidden>Unidad Medida</th>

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
                                   <td class="text-center">
                                        <div class="input-group input-group-sm mx-auto" style="width: 120px;">
                                            <div class="input-group-prepend">
                                                <button class="btn btn-danger btn-sm" onclick="cambiarCantidadPedRapido(\'' . $platillo["idDetallePedidos"] . '\', -1)">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                            </div>
                                            <input type="text" class="form-control text-center" value="' . $platillo["cantidad"] . '" 
                                                style="max-width: 80px;" data-detalle-id="' . $platillo["idDetallePedidos"] . '"
                                                onchange="actualizarCantidadManual(\'' . $platillo["idDetallePedidos"] . '\', this.value)">
                                            <div class="input-group-append">
                                                <button class="btn btn-success btn-sm" onclick="cambiarCantidadPedRapido(\'' . $platillo["idDetallePedidos"] . '\', 1)">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>

                                    <td hidden>
                                    <input 
                                        type="text" 
                                        class="form-control form-control-sm comentario-input" 
                                        value="' . htmlspecialchars($platillo["comentarioPlatillo"]) . '"
                                        onchange="actualizarComentarioPed(\'' . $platillo["idDetallePedidos"] . '\', this.value)">
                                    </td>
                                    <td>
                                    <input 
                                        type="number" 
                                        class="form-control form-control precioT-input text-center" 
                                        value="' . htmlspecialchars($platillo["precioT"]) . '"
                                        onchange="actualizarCantidad(\'' . $platillo["idDetallePedidos"] . '\', this.value)">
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
                                    <td hidden>' . htmlspecialchars($platillo["unidadMedida"]) . '</td>
                                </tr>';
                        }
                        ?>
                    </tbody>
                </table>
                           <!-- Button to confirm orders -->
            <div class="d-flex justify-content-center align-items-center mt-3">
                <form method="post">
                <button type="button" name="confirmarPedidosPRapido"  
                    style="display: <?php echo (count($ids) > 0) && ($idPedido > 0) ? 'inline-block' : 'none'; ?>;" 
                    class="btn btn-success" 
                    onclick="confirmarPlatilloRapido('<?php echo implode(',', $ids); ?>', '<?php echo $idPedido; ?>', '<?php echo $idPedidoRaiz; ?>')">
                    Confirmar Pedidos
                </button>


                </form>
            </div>
            </div>
        </div>
    </section>

       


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
  $('#selectPlatilloPedRapido').select2({
    placeholder: "Seleccione un platillo",
    allowClear: true,
    width: '100%',
    language: {
      noResults: function () {
        return "No se encontraron platillos";
      }
    }
  });

  // Enfocar automáticamente la barra de búsqueda al abrir/click
  $('#selectPlatilloPedRapido').on('select2:open', function (e) {
    setTimeout(function() {
      let searchBox = document.querySelector('.select2-container--open .select2-search__field');
      if (searchBox) searchBox.focus();
    }, 100);
  });

  // También enfocar al hacer click
  $('#selectPlatilloPedRapido').on('click', function (e) {
    setTimeout(function() {
      let searchBox = document.querySelector('.select2-container--open .select2-search__field');
      if (searchBox) searchBox.focus();
    }, 100);
  });
});

// Variable global para almacenar los IDs de los platillos
let idsPlatillos = [<?php echo implode(',', $ids); ?>];

$("#selectPlatilloPedRapido").on("change", async function () {
    const select = $(this);
    const selected = select.find("option:selected");

    const idPlatillo = selected.val();
    const nombrePlatillo = selected.data("nombre");
    const precioPlatillo = selected.data("precio");
    const unidadMedida = selected.data("unidad_medida");
    const idUsuario = $("#idUsuario").val();
    const idMesa = $("#idMesa").val();

    if (idPlatillo === "") return;

    showSpinner(this);
    // Guardar el término de búsqueda actual de select2
    let searchTerm = '';
    let searchBox = document.querySelector('.select2-container--open .select2-search__field');
    if (searchBox) searchTerm = searchBox.value;

    try {
        let datos = new FormData();
        datos.append("idPlatillo", idPlatillo);
        datos.append("cantidad", 1);
        datos.append("precioPlatillo", precioPlatillo);
        datos.append("comentarios", "");
        datos.append("unidadMedida", unidadMedida);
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

        // Limpiar el select y reabrirlo con el filtro anterior
        select.val(null).trigger('change.select2');
        setTimeout(function() {
          select.select2('open');
          let searchBox = document.querySelector('.select2-container--open .select2-search__field');
          if (searchBox) {
            searchBox.value = searchTerm;
            searchBox.focus();
            searchBox.dispatchEvent(new Event('input', { bubbles: true }));
          }
        }, 200);

        // Agregar el nuevo ID al array global
        idsPlatillos.push(respuesta["idDetalle"]);

        // Estructura igual a la generada por PHP:
        const nuevaFila = `
            <tr>
                <td>${nombrePlatillo}</td>
                <td class="text-center">
                    <div class="input-group input-group-sm mx-auto" style="width: 120px;">
                        <div class="input-group-prepend">
                            <button class="btn btn-danger btn-sm" onclick="cambiarCantidadPedRapido('${respuesta["idDetalle"]}', -1)">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                        <input type="text" class="form-control text-center" value="1" style="max-width: 80px;" data-detalle-id="${respuesta["idDetalle"]}" onchange="actualizarCantidadManual('${respuesta["idDetalle"]}', this.value)">
                        <div class="input-group-append">
                            <button class="btn btn-success btn-sm" onclick="cambiarCantidadPedRapido('${respuesta["idDetalle"]}', 1)">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </td>
                <td hidden>
                    <input type="text" class="form-control form-control-sm comentario-input" value="" onchange="actualizarComentarioPed('${respuesta["idDetalle"]}', this.value)">
                </td>
                <td >
                    <input type="number"  class="form-control form-control precioT-input text-center" value="${parseFloat(precioPlatillo).toFixed(2)}" onchange="actualizarCantidad('${respuesta["idDetalle"]}', this.value)">
                </td>
                <td>${parseFloat(precioPlatillo).toFixed(2) == 0 ? '<span class="badge badge-warning">Precio variable</span>' : "$" + parseFloat(precioPlatillo).toFixed(2)}</td>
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
                <td hidden>${unidadMedida}</td>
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
        actualizarBotonGuardarPedidoRapido(); // Actualizar el botón de guardar
        actualizarBotonConfirmarPedidoRapido(); // Actualizar el botón de confirmar
        actualizarBotonConfirmarMesaRapido(); // ¡Llamar a la nueva función!

    } catch (error) {
         // Muestra el error completo en la consola del navegador para depuración
    console.error("Error completo al agregar platillo:", error);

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
function actualizarBotonGuardarPedidoRapido() {
    const idsDetallesPedido = [];
    $('.tablaPedidos tbody tr').each(function() {
        const idDetalle = $(this).find('input[data-detalle-id]').data('detalle-id');
        if (idDetalle) {
            idsDetallesPedido.push(idDetalle);
        }
    });

    // Usar el id único para el botón
    const btnGuardarPedido = $("#btnGuardarPedidoRapido"); // Selecciona el botón por su id
    const idPedidoActual = $("#idPedido").val();
    const idPedidoRaizActual = $("#idDatos_pedido").val(); // Asumiendo que este es el idPedidoRaiz

    if (idsDetallesPedido.length > 0) {
        if (idPedidoActual > 0 && idPedidoRaizActual > 0) {
            btnGuardarPedido.attr('onclick', `validarFormularioYactualizarPedidoRapido('${idPedidoActual}', '${idPedidoRaizActual}', '${idsDetallesPedido.join(',')}')`);
            btnGuardarPedido.text('Actualizar Pedido');
        } else {
            btnGuardarPedido.attr('onclick', `validarFormularioYguardarPedidoRapido('${idsDetallesPedido.join(',')}')`);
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
function actualizarBotonConfirmarPedidoRapido() {
    const btnConfirmar = $("button[name='confirmarPedidosPRapido']");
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
            .attr('onclick', `confirmarPlatilloRapido('${idsPlatillos.join(',')}', '${idPedidoParaConfirmar}', '${idPedidoRaizParaConfirmar}')`);
    } else {
        btnConfirmar.hide();
    }
}

function actualizarBotonConfirmarMesaRapido() {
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

//este funciona pero no actualiza en la base de datos
// async function actualizarCantidad(idDetallePedidos, nuevoPrecioT) {
//     // Validar que el precio sea número válido
//     let precio = parseFloat(nuevoPrecioT);
//     if (isNaN(precio) || precio < 0) {
//         Swal.fire({
//             icon: 'error',
//             title: 'Error',
//             text: 'El precio debe ser un número válido mayor o igual a 0.'
//         });
//         return;
//     }

//     // Obtener la fila correspondiente
//     const fila = $(`input[data-detalle-id="${idDetallePedidos}"]`).closest('tr');
    
//     if (fila.length === 0) {
//         console.error("Fila no encontrada para idDetallePedidos:", idDetallePedidos);
//         Swal.fire({
//             icon: 'error',
//             title: 'Error',
//             text: 'No se pudo encontrar el platillo en la tabla.'
//         });
//         return;
//     }

//     // Obtener el precio unitario (PU)
//     const puTexto = fila.find('td:eq(3)').text().replace('$', '').replace('Precio variable', '0').trim();
//     const pu = parseFloat(puTexto) || 0;
    
//     // Obtener la unidad de medida de la columna oculta
//     const unidadMedida = fila.find('td:hidden').text().trim() || 'U';
    
//     // Calcular la nueva cantidad
//     let nuevaCantidad = 1;
//     if (pu > 0) {
//         nuevaCantidad = precio / pu;
        
//         // Redondear según la unidad de medida (tu lógica existente)
//         // ...
//     } else {
//         const cantidadActual = parseFloat(fila.find('input[data-detalle-id]').val()) || 1;
//         nuevaCantidad = cantidadActual;
//     }

//     // Actualizar la interfaz
//     fila.find('input[data-detalle-id]').val(nuevaCantidad);
//     fila.find('.precioT-input').val(precio.toFixed(2));
    
//     console.log("Actualizando cantidad y precio:", {
//         idDetallePedidos,
//         nuevaCantidad,
//         precio,
//         unidadMedida
//     });
    
//     // // Preparar datos para el servidor
//     // let datos = new FormData();
//     // datos.append("idDetallePedidos", idDetallePedidos);
//     // datos.append("precioT", precio.toFixed(2));
//     // datos.append("cantidad", nuevaCantidad);
//     // datos.append("unidadMedida", unidadMedida);

    

//     // try {
//     //     const response = await fetch("ajaxcall/pedidos.ajax.php?funct=actualizarPrecioTCantidad", {
//     //         method: "POST",
//     //         body: datos,
//     //     });
        
//     //     // Verificar primero si la respuesta es JSON válido
//     //     const text = await response.text();
//     //     let respuesta;
//     //     try {
//     //         respuesta = JSON.parse(text);
//     //     } catch (e) {
//     //         throw new Error(`Respuesta no válida del servidor: ${text}`);
//     //     }
        
//     //     if (!respuesta.success) {
//     //         throw new Error(respuesta.msg || "No se pudo actualizar el precio y cantidad");
//     //     }

//     //     // Actualizar con los valores del servidor
//     //     fila.find('input[data-detalle-id]').val(respuesta.cantidad || nuevaCantidad);
//     //     fila.find('.precioT-input').val(respuesta.precioT || precio.toFixed(2));
        
//     //     // Actualizar el total de la cuenta
//     //     actualizarTotalCuentaP();
        
//     //     Swal.fire({
//     //         position: 'top-end',
//     //         icon: 'success',
//     //         title: 'Precio y cantidad actualizados',
//     //         showConfirmButton: false,
//     //         timer: 1500
//     //     });
//     // } catch (error) {
//     //     console.error("Error en actualizarCantidad:", error);
        
//     //     // Revertir cambios en la interfaz
//     //     const precioAnterior = fila.find('.precioT-input').val();
//     //     fila.find('.precioT-input').val(precioAnterior);
        
//     //     Swal.fire({
//     //         icon: 'error',
//     //         title: 'Error',
//     //         text: error.message || 'Error al actualizar el precio y cantidad'
//     //     });
//     // }
// }

async function actualizarCantidad(idDetallePedidos, nuevoPrecioT) {
    // Validar que el precio sea número válido
    let precio = parseFloat(nuevoPrecioT);
    if (isNaN(precio) || precio < 0) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'El precio debe ser un número válido mayor o igual a 0.'
        });
        return;
    }

    // Obtener la fila correspondiente
    const fila = $(`input[data-detalle-id="${idDetallePedidos}"]`).closest('tr');
    
    if (fila.length === 0) {
        console.error("Fila no encontrada para idDetallePedidos:", idDetallePedidos);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo encontrar el platillo en la tabla.'
        });
        return;
    }

    // Obtener el precio unitario (PU) correctamente
    let pu = 0;
    // Buscar el PU en la celda que contiene el input con la clase .precioT-input
    const puCell = fila.find('input.precioT-input').closest('td').next();
    if (puCell.length) {
        const puTexto = puCell.text().replace('$', '').replace('Precio variable', '0').trim();
        pu = parseFloat(puTexto) || 0;
    }
    // Obtener la unidad de medida del <td hidden> (última celda oculta)
    let unidadMedida = 'U';
    const unidadCell = fila.find('td:hidden').last();
    if (unidadCell.length) {
        unidadMedida = unidadCell.text().trim() || 'U';
    }
    
    // Calcular la nueva cantidad basada en el nuevo precio total
    let nuevaCantidad = 1;
    if (pu > 0) {
        nuevaCantidad = precio / pu;
        
        // Redondear según la unidad de medida
        switch(unidadMedida.toUpperCase()) {
            case 'U': // Unidad
            case 'DC': // Docena
                nuevaCantidad = Math.round(nuevaCantidad);
                if (nuevaCantidad < 1) nuevaCantidad = 1;
                break;
                
            case 'KG': // Kilogramo
            case 'L':  // Litro
            case 'G':  // Gramo
            case 'ML': // Mililitro
                nuevaCantidad = parseFloat(nuevaCantidad.toFixed(3));
                if (nuevaCantidad < 0.001) nuevaCantidad = 0.001;
                break;
                
            case 'LB': // Libra
            case 'OZ': // Onza
                nuevaCantidad = parseFloat(nuevaCantidad.toFixed(2));
                if (nuevaCantidad < 0.01) nuevaCantidad = 0.01;
                break;
                
            case 'TZ':  // Taza
            case 'CDA': // Cucharada
            case 'CDTA': // Cucharadita
            case 'GAL': // Galón
                nuevaCantidad = parseFloat(nuevaCantidad.toFixed(2));
                if (nuevaCantidad < 0.01) nuevaCantidad = 0.01;
                break;
                
            default:
                // Por defecto, tratar como unidad entera
                nuevaCantidad = Math.round(nuevaCantidad);
                if (nuevaCantidad < 1) nuevaCantidad = 1;
        }
    } else {
        // Si el precio unitario es 0 (precio variable), mantener la cantidad actual
        const cantidadActual = parseFloat(fila.find('input[data-detalle-id]').val()) || 1;
        nuevaCantidad = cantidadActual;
    }

    // Actualizar la interfaz
    fila.find('input[data-detalle-id]').val(nuevaCantidad);
    fila.find('.precioT-input').val(precio.toFixed(2));

    // Calcular el "cambio" para la API (diferencia entre nueva y antigua cantidad)
    const cantidadActual = parseFloat(fila.find('input[data-detalle-id]').attr('data-valor-anterior')) || 0;
    const cambio = nuevaCantidad - cantidadActual;

    // Guardar el valor actual como atributo para futuros cálculos
    fila.find('input[data-detalle-id]').attr('data-valor-anterior', nuevaCantidad);

    try {
        const formData = new FormData();
        formData.append("idDetalle", idDetallePedidos);
        formData.append("cambio", cambio);
        formData.append("nuevaCantidad", nuevaCantidad);
        formData.append("nuevoPrecioT", precio.toFixed(2));
        formData.append("unidadMedida", unidadMedida);

        const response = await fetch("ajaxcall/pedidos.ajax.php?funct=actualizarCantidad", {
            method: "POST",
            body: formData
        });

        if (!response.ok) {
            const error = await response.text();
            throw new Error(error);
        }

        const result = await response.json();
        
        if (!result.success) {
            throw new Error(result.message || "Error al actualizar");
        }

        // Actualizar con los valores del servidor (por si hubo ajustes)
        fila.find('input[data-detalle-id]').val(result.nuevaCantidad || nuevaCantidad);
        fila.find('.precioT-input').val(result.nuevoPrecioT || precio.toFixed(2));
        
        // Actualizar el total de la cuenta
        actualizarTotalCuentaP();
        
        

    } catch (error) {
        console.error("Error en actualizarCantidad:", error);
        
        // Revertir cambios en la interfaz
        const precioAnterior = fila.find('.precioT-input').attr('data-valor-anterior') || 
                              fila.find('.precioT-input').val();
        fila.find('.precioT-input').val(precioAnterior);
        
        const cantidadAnterior = fila.find('input[data-detalle-id]').attr('data-valor-anterior') || 
                                fila.find('input[data-detalle-id]').val();
        fila.find('input[data-detalle-id]').val(cantidadAnterior);
        
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'Error al actualizar el precio y cantidad'
        });
    }
}

/**
 * Función para actualizar la cantidad manualmente (similar a actualizarCantidad pero inversa)
 * @param {string} idDetallePedidos - ID del detalle del pedido
 * @param {string|number} nuevaCantidad - Nueva cantidad ingresada manualmente
 */
async function actualizarCantidadManual(idDetallePedidos, nuevaCantidad) {
    // Validar entrada
    let cantidad = parseFloat(nuevaCantidad);
    if (isNaN(cantidad) || cantidad <= 0) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'La cantidad debe ser un número válido mayor a 0.'
        });
        return;
    }

    // Obtener elementos DOM
    const fila = $(`input[data-detalle-id="${idDetallePedidos}"]`).closest('tr');
    if (!fila.length) {
        console.error("Fila no encontrada");
        return;
    }

    // Obtener datos existentes
    let pu = 0;
    // Buscar el PU en la celda que contiene el input con la clase .precioT-input
    const puCell = fila.find('input.precioT-input').closest('td').next();
    if (puCell.length) {
        const puTexto = puCell.text().replace('$', '').replace('Precio variable', '0').trim();
        pu = parseFloat(puTexto) || 0;
    }
    // Obtener la unidad de medida del <td hidden> (última celda oculta)
    let unidadMedida = 'U';
    const unidadCell = fila.find('td:hidden').last();
    if (unidadCell.length) {
        unidadMedida = unidadCell.text().trim() || 'U';
    }
    const cantidadActual = parseFloat(fila.find('input[data-detalle-id]').val()) || 1;

    // Ajustar cantidad según unidad de medida (igual que en actualizarCantidad)
    switch(unidadMedida.toUpperCase()) {
        case 'U': case 'DC': 
            cantidad = Math.round(cantidad); 
            if (cantidad < 1) cantidad = 1;
            break;
        case 'KG': case 'L': case 'G': case 'ML': 
            cantidad = parseFloat(cantidad.toFixed(3));
            if (cantidad < 0.001) cantidad = 0.001;
            break;
        default: 
            cantidad = parseFloat(cantidad.toFixed(2));
            if (cantidad < 0.01) cantidad = 0.01;
    }

    // Calcular nuevo precio total
    const nuevoPrecioT = pu * cantidad;
    const cambio = cantidad - cantidadActual;

    // Actualizar UI inmediatamente
    fila.find('input[data-detalle-id]').val(cantidad);
    fila.find('.precioT-input').val(nuevoPrecioT.toFixed(2));

    try {
        // Llamada AJAX (similar a cambiarCantidadPed)
        const formData = new FormData();
        formData.append("idDetalle", idDetallePedidos);
        formData.append("cambio", cambio);
        formData.append("nuevaCantidad", cantidad);
        formData.append("nuevoPrecioT", nuevoPrecioT.toFixed(2));
        formData.append("unidadMedida", unidadMedida);

        const response = await fetch("ajaxcall/pedidos.ajax.php?funct=actualizarCantidad", {
            method: "POST",
            body: formData
        });

        if (!response.ok) throw new Error(await response.text());
        const result = await response.json();
        
        if (!result.success) throw new Error(result.message);

        // Actualizar con valores del servidor (por si hubo ajustes)
        if (result.nuevaCantidad) fila.find('input[data-detalle-id]').val(result.nuevaCantidad);
        if (result.nuevoPrecioT) fila.find('.precioT-input').val(result.nuevoPrecioT);

        actualizarTotalCuentaP();
        
        

    } catch (error) {
        console.error("Error:", error);
        // Revertir cambios
        fila.find('input[data-detalle-id]').val(cantidadActual);
        fila.find('.precioT-input').val((pu * cantidadActual).toFixed(2));
        
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: error.message || 'Error al actualizar'
        });
    }
}


</script>


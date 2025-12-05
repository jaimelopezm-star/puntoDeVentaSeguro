<?php
if (isset($_GET['id'])) {
    $cajaId = $_GET['id'];
} else {
    echo "ID de la Mesa no especificado.";
}

$idUsuario = $_SESSION['id'];


?>



<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-1"> <!-- Reducido de mb-2 a mb-1 -->
                <div class="col-sm-6">
                    <h1>Caja <?php echo $cajaId ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Caja</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Primera tabla -->
    <section class="content">
        <div class="card mb-2"> <!-- Reducido el espacio inferior -->
            <div class="card-header pb-1"> <!-- Reducido padding inferior -->
                <h3 class="mb-0">
                    Cuentas Por Confirmar
                    <button class="btn btn-info btn-sm float-sm-right" onclick="mostrarModalAgregarGasto(<?php echo $cajaId; ?>)">Agregar Gasto</button>
                    <button class="btn btn-warning btn-sm float-sm-right" onclick="mostrarModalSolicitarCierreCaja(<?php echo $idUsuario; ?>, <?php echo $cajaId; ?>)">Solicitar Cierre de Caja</button>
                </h3>
            </div>

            
            <div class="card-body"> <!-- Reducido padding superior/inferior -->
                <table class="table table-bordered table-striped tablas">
                    <thead>
                        <tr>
                            <th>Mesa</th>
                            <th>Mesero</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $estatus = 2;
                        $CuentaSolicitada = CajaController::ctrCuentaSolicitada($estatus);
                        #var_dump($CuentaSolicitada);exit();
                        foreach ($CuentaSolicitada as $key => $cuenta) {
                            $mesaOCliente = $cuenta["idMesa"] == "0" ? $cuenta["nombre"] : $cuenta["idMesa"];
                            echo '<tr>
                                    <td>' . $mesaOCliente . '</td>
                                    <td>' . $cuenta["nombreUsuario"] . '</td>
                                    <td class="text-center">
                                        <button class="btn btn-primary btn-sm" onclick="showModalCreCuenta(\'' . $cuenta["idPedido"] . '\')">
                                            Crear Cuenta
                                        </button>
                                    </td>
                                </tr>';
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Segunda tabla -->
    <section class="content">
        <div class="card mb-2"> <!-- Reducido el espacio inferior -->
            <div class="card-header pb-1"> <!-- Reducido padding inferior -->
                <h3 class="mb-0">Cobrar Cuentas</h3>
            </div>
            <div class="card-body "> <!-- Reducido padding -->
                <table class="table table-bordered table-striped tablas ">
                    <thead>
                        <tr>
                            <th>Mesa</th>
                    
                            <th>Gran Total</th>
                            <th>Mesero</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $estatus = 3;
                        $CuentaSolicitada = CajaController::ctrCuentaSolicitada($estatus);
                        #var_dump($CuentaSolicitada);
                        foreach ($CuentaSolicitada as $key => $cuenta) {
                            $mesaOCliente = $cuenta["idMesa"] == "0" ? $cuenta["nombre"] : $cuenta["idMesa"];
                            echo '<tr>
                                    <td>' . $mesaOCliente . '</td>
                                
                                    <td>$' . $cuenta["precio_total"] . '</td>
                                    <td>' . $cuenta["nombreUsuario"] . '</td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <button class="btn btn-success btn-sm" onclick="showModalsaldarCuenta(\'' . $cuenta["idPedido"] . '\', \'' . $cuenta["precio_total"] . '\')">
                                                Pagar
                                            </button>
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




<!-- Modal Crear cuenta  -->
<div class="modal fade" id="modalCreCuenta" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Detalles del Pedido</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="pedidoForm">
          <!-- Inputs dinámicos se agregarán aquí -->
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" onclick="guardarCambios()">Imprimir Cuenta</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal para saldar cuenta -->
<div class="modal fade" id="modalSaldarCuenta" role="dialog">
    <div class="modal-dialog modal-lg"> <!-- Make the modal larger -->
        <div class="modal-content">
            <form role="form" method="post" enctype="multipart/form-data" id="formSaldarCuenta">
                <div class="modal-header bg-primary text-white">
                    <h4 class="modal-title">Salda Cuenta</h4>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <!-- Input para Total -->
                        <div class="form-group">
                            <label for="precioTotal" class="font-weight-bold">Total a Pagar</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-success text-white">
                                        <i class="fa fa-money-bill-wave"></i>
                                    </span>
                                </div>
                                <input name="idPedido" id="idPedido" autocomplete="off" class="form-control input-lg" type="text" placeholder="idPedido" hidden>
                                <input name="idUsuario" id="idUsuario" value="<?php echo $_SESSION['id']; ?>" autocomplete="off" class="form-control input-lg" type="hidden">
                                <input name="precioTotal" id="precioTotal" autocomplete="off" class="form-control input-lg text-right font-weight-bold" type="text" placeholder="Total" readonly style="font-size: 1.5rem;">
                                <input name="idCaja" id="idCaja" value="<?php echo $cajaId; ?>" autocomplete="off" class="form-control input-lg" type="text" placeholder="cajaId" hidden>
                            </div>
                        </div>

                        <!-- Input para Pago con -->
                        <div class="form-group">
                            <label for="PagoCon" class="font-weight-bold">Pago Con</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-info text-white">
                                        <i class="fa fa-credit-card"></i>
                                    </span>
                                </div>
                                <input name="PagoCon" id="PagoCon" autocomplete="off" class="form-control input-lg text-right font-weight-bold" type="tel" placeholder="Pago Con" style="font-size: 1.5rem;">
                            </div>
                        </div>

                        <!-- Select para Tipo de Pago -->
                        <div class="form-group">
                            <label for="tipoPagoSelect" class="font-weight-bold">Tipo de Pago</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-warning text-white">
                                        <i class="fa fa-money-check-alt"></i>
                                    </span>
                                </div>
                                <select name="tipoPago" id="tipoPagoSelect" class="form-control input-lg" style="font-size: 1.2rem;">
                                    <!-- Options will be populated by JavaScript -->
                                </select>
                            </div>
                        </div>

                        <!-- Input para Cambio -->
                        <div class="form-group">
                            <label for="cambio" class="font-weight-bold">Cambio</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-danger text-white">
                                        <i class="fa fa-exchange-alt"></i>
                                    </span>
                                </div>
                                <input name="cambio" id="cambio" autocomplete="off" class="form-control input-lg text-right font-weight-bold" type="tel" placeholder="Cambio" readonly style="font-size: 1.5rem;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Salir</button>
                    <button type="button" class="btn btn-primary" onclick="validarYSaldarCuenta();">Saldar cuenta</button>
                </div>
            </form>
        </div>
    </div>
</div>



<!-- Vista del botón para solicitar cierre de caja -->
<!-- <div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Cierre de Caja</h1>
                </div>
                <div class="col-sm-6">
                <button class="btn btn-warning float-sm-right" onclick="solicitarCierreCaja(<?php echo $idUsuario; ?>, <?php echo $cajaId; ?>)">Solicitar Cierre de Caja</button>

                </div>
            </div>
        </div>
    </section>
</div> -->

<input type="hidden" id="idUsuario" value="<?php echo $idUsuario; ?>">

<?php ?>




<!-- Modal para Editar Platillo en mesa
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
                    <button type="button" class="btn btn-primary" onclick="editarPlatilloMesa();">Guardar platillo</button>
                </div>
            </form>
        </div>
    </div>
</div> -->



<!-- Modal para agregar gasto -->
<div class="modal fade" id="modalAgregarGasto" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Gasto</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="formAgregarGasto">
          <div class="form-group">
            <label for="gastoMonto">Monto del Gasto</label>
            <input type="tel" class="form-control" id="gastoMonto" name="gastoMonto" required>
          </div>
          <div class="form-group">
            <label for="gastoConcepto">Concepto del Gasto</label>
            <input type="text" class="form-control" id="gastoConcepto" name="gastoConcepto" required>
          </div>
          <input type="hidden" id="cajaId" name="cajaId" value="">
          <input type="hidden" id="idUsuarioGasto" name="idUsuarioGasto" value="<?php echo $_SESSION['id']; ?>">
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" onclick="validarYAgregarGasto()">Agregar Gasto</button>

      </div>
    </div>
  </div>
</div>


<!-- Modal para solicitar cierre de caja -->
<div class="modal fade" id="modalSolicitarCierreCaja" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Solicitar Cierre de Caja</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="formCierreCaja">
          <div class="form-group">
            <label for="montoAEntregar">Monto a Entregar</label>
            <input type="tel" class="form-control" id="montoAEntregar" name="montoAEntregar" readonly>
          </div>
          <div class="form-group">
            <label for="montoEntregado">Monto Entregado</label>
            <input type="tel" class="form-control" id="montoEntregado" name="montoEntregado" placeholder="Ingrese el monto entregado" required oninput="calcularDiferencia()">
          </div>
          <div class="form-group">
            <label for="saldoFaltante">Saldo Faltante</label>
            <input type="tel" class="form-control" id="saldoFaltante" name="saldoFaltante" readonly>
          </div>
          <div class="form-group">
            <label for="saldoSobrante">Saldo Sobrante</label>
            <input type="tel" class="form-control" id="saldoSobrante" name="saldoSobrante" readonly>
          </div>
          <input type="hidden" id="idUsuarioCierre" name="idUsuarioCierre" value="">
          <input type="hidden" id="idCajaCierre" name="idCajaCierre" value="">
          <input type="hidden" id="fechaApertura" name="fechaApertura" value="">
          <input type="hidden" id="montoInicial" name="montoInicial" value="">
          <input type="hidden" id="Ttarjeta" name="Ttarjeta" value="">
          <input type="hidden" id="Ttransferencia" name="Ttransferencia" value="">


        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" onclick="validarYCerrarCaja()">Solicitar Cierre de Caja</button>
      </div>
    </div>
  </div>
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
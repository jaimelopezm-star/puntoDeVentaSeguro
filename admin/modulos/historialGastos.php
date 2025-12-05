<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Historial de Gastos</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Historial de Gastos</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <!-- Tabla de Historial de Gastos -->
        <div class="card">
        <button id="btnVaciarHistorialGastos" class="btn btn-danger">
            VACIAR HISTORIAL GASTOS
        </button>

            <div class="card-body">
                <table id="tablaHistorialGastos" class="table table-bordered table-striped tablas">
                    <thead>
                        <tr>
                            <th style="width: 15px;">#</th>
                            <th>Fecha</th>
                            <th>Gasto</th>
                            <th>Concepto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        $historialGastos = HistorialGastosController::ctrMostrarHistorialGastos();
                        foreach ($historialGastos as $key => $gastos) {
                           #var_dump($gastos);exit();
                            echo '<tr>
                                    <td>' . $gastos["idGastos"] . '</td>
                                    <td>' . $gastos["fecha"] . '</td>
                                    <td>' ."$". number_format($gastos["gastos_monto"]) . '</td>
                                    <td>' . $gastos["gastos_concepto"] . '</td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-danger" onclick="eliminarGasto(\'' . $gastos["idGastos"] .'\')">
                                                <i class="fa-solid fa fa-trash"></i>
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




<!-- Modal para agregar gasto -->
<div class="modal fade" id="modalAgregarGastoH" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Agregar Gasto</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form id="formAgregarGastoH">
          <div class="form-group">
            <label for="gastoMonto">Monto del Gasto</label>
            <input type="tel" class="form-control" id="gastoMontoH" name="gastoMontoH" required>
          </div>
          <div class="form-group">
            <label for="gastoConcepto">Concepto del Gasto</label>
            <input type="text" class="form-control" id="gastoConceptoH" name="gastoConceptoH" required>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary" onclick="validarYAgregarGastoH()">Agregar Gasto</button>

      </div>
    </div>
  </div>
</div>


<script>
    $(document).ready(function() {

        // Ajustar columnas de todas las tablas al cargar la ventana
        $(window).on('load', function () {
            $('.tablas').DataTable().columns.adjust().draw();
        });

  
    });


</script>
  

  



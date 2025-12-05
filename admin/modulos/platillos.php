<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        Productos
                    </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Platillos</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">

        <div class="card">

            <div class="card-header">
                <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarPlatillo">
                    Agregar Producto
                </button>
            </div>

            <div class="card-body">
    <table class="table table-bordered table-striped tablas">
        <thead>
            <tr>
                <th style="width: 15px;">#</th>
                <th>Platillo</th>
                <th>Precio</th>
                <th>Categoria</th>
                <th>Descripción</th>
                <th>Estatus</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $item = null;
            $valor = null;
            $Platillos = PlatillosController::ctrMostrarPlatillosController($item, $valor);
            foreach ($Platillos as $key => $platillo) {
                if ($platillo["estatus"] == 1) {
                    $estatus = "Activado";
                    $classEstatus = "btn btn-success btn-xs";
                    $estadoPlatillo = 0;

                } else {
                    $estatus = "Desactivado";
                    $classEstatus = "btn btn-danger btn-xs";
                    $estadoPlatillo = 1;
                }
                echo '<tr>
                        <td>' . $platillo["idplatillos"] . '</td>
                        <td>' . $platillo["nombrePlatillo"] . '</td>
                        <td>' ."$". number_format($platillo["precio"]) . '</td>
                        <td>' . $platillo["nombre_categoria"] . '</td>
                        <td>' . $platillo["descripcion"] . '</td>
                        <td style="width: 20px;">
                             <button class="' . $classEstatus . '" onclick="activarDesactivarPlatillo(\'' . $platillo["idplatillos"] . '\',\'' . $estadoPlatillo . '\')">
                                ' . $estatus . '
                            </button>
                        </td>
                        <td>
                            <div class="btn-group">
                                <button class="btn btn-danger" onclick="eliminarPlatillo(\'' . $platillo["idplatillos"] .'\')">
                                    <i class="fa-solid fa fa-trash"></i>
                                </button>
                                <button data-toggle="modal" data-target="#modalEditarPlatillo" class="btn btn-warning"  onclick="btnEditarPlatillo(\'' . $platillo["idplatillos"] . '\')" data-toggle="modal">
                                    <i class="fa-solid fa fa-pen"></i>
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

<!-- -------------------------------------------------------------------------- -->
<!--                                  AGREGAR PLATILLO                                 -->
<!-- -------------------------------------------------------------------------- -->
<div class="modal fade" id="modalAgregarPlatillo" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- ID del formulario para la validación -->
            <form id="formAgregarPlatilloNuevo" role="form" method="post" enctype="multipart/form-data">
            
                <!-- Encabezado del modal -->
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Producto</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Cuerpo del modal -->
                <div class="modal-body">
                    <div class="card-body">
                        <!-- Campo para el nombre del platillo -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-utensils"></i></span>
                                </div>
                                <input name="nuevoPlatillo" id="nuevoPlatillo" class="form-control input-lg" type="text" placeholder="Producto" required>
                                <input name="idUsuario" id="idUsuario" value="<?php echo $_SESSION['id']; ?>" type="hidden">
                            </div>
                        </div>

                        <!-- Campo para el precio -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-dollar-sign"></i></span>
                                </div>
                                <input name="nuevoPrecio" id="nuevoPrecio" class="form-control input-lg" type="tel" placeholder="Precio" min="1" >
                            </div>
                        </div>

                        <!-- Campo para la categoría -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-tags"></i></span>
                                </div>
                                <select name="CategoriaPlatillo" id="CategoriaPlatillo" class="form-control input-lg" required>
                                    <option value=""> -- Seleccione la categoría -- </option>
                                    <?php 
                                    $CategoriaPlatillos = PlatillosController::ctrMostrarCatPlatillosController($item, $valor);
                                    foreach ($CategoriaPlatillos as $categoria) { ?>
                                        <option value="<?php echo $categoria['idCategoria_Platillo']; ?>"><?php echo $categoria['nombre']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <!-- Campo para la descripción -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-align-left"></i></span>
                                </div>
                                <textarea name="nuevoDescripcion" id="nuevoDescripcion" class="form-control input-lg" placeholder="Descripción" ></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer del modal -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Salir</button>
                    <button type="button" class="btn btn-primary" onclick="validarYAgregarPlatilloNuevo();">Agregar Platillo</button>

                </div>

            </form>
        </div>
    </div>
</div>



<!-- -------------------------------------------------------------------------- -->
<!--                                  EDITAR PLATILLO                                 -->
<!-- -------------------------------------------------------------------------- -->

<div class="modal fade" id="modalEditarPlatillo" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Formulario con ID para la validación -->
            <form id="formEditarPlatillo" role="form" method="post" enctype="multipart/form-data">

                <!-- Encabezado del modal -->
                <div class="modal-header">
                    <h4 class="modal-title">Editar Platillo</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Cuerpo del modal -->
                <div class="modal-body">
                    <div class="card-body">
                        <!-- Entrada para el platillo -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                                </div>
                                <input name="editarPlatillo" id="editarPlatillo" autocomplete="off" class="form-control" type="text" placeholder="Platillo" required>
                                <input name="idUsuario" id="idUsuario" value="<?php echo $_SESSION['id']; ?>" type="hidden">
                                <input name="idPlatillo" id="idPlatillo" value="" type="hidden">
                            </div>
                        </div>

                        <!-- Entrada para el precio -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-dollar-sign"></i></span>
                                </div>
                                <input name="editarPrecio" id="editarPrecio" class="form-control" type="tel" placeholder="Precio"  >
                            </div>
                        </div>

                        <!-- Entrada para la categoría -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-tags"></i></span>
                                </div>
                                <select name="editarCategoriaPlatillo" id="editarCategoriaPlatillo" class="form-control" required>
                                    <option value=""> -- Seleccione la categoría -- </option>
                                    <!-- Opciones de categoría aquí -->
                                    <?php 
                                        $item = null;
                                        $valor = null;
                                        $categoria = new catCategoriaController;
                                        $items = $categoria->getAll($item, $valor);
                                        
                                        foreach ($items as $itemOption) {
                                            echo "<option value='" . $itemOption['idCategoria_Platillo'] . "'>" . $itemOption['nombre'] . "</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Entrada para la descripción -->
                        <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-align-left"></i></span>
                                </div>
                                <textarea name="editarDescripcion" id="editarDescripcion" class="form-control" placeholder="Descripción" ></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer del modal -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Salir</button>
                    <button type="button" class="btn btn-primary" onclick="validarYEditarPlatillo();">Guardar platillo</button>
                </div>

            </form>
        </div>
    </div>
</div>




<?php




?>
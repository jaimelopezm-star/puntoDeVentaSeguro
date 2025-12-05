    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Inventario</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                            <li class="breadcrumb-item active">Inventario</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarProductoInventario">
                        Agregar Producto a Inventario
                    </button>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped tablas">
                        <thead>
                            <tr>
                                <th style="width: 15px;">#</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Cantidad</th>
                                <th>Unidad de Medida</th>
                                <th>Descripción</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $productos = InventarioController::ctrMostrarInventario();
                            foreach ($productos as $key => $producto) {
                                echo '<tr>
                                    <td>' . $producto["idinventario"] . '</td>
                                    <td>' . $producto["nombre_mostrar"] . '</td>
                                    <td>' . $producto["nombre_categoria"] . '</td> <!-- Muestra el nombre de la categoría -->
                                    <td>' . $producto["cantidad"] . '</td>
                                    <td>' . $producto["nombre_unidad"] . '</td> <!-- Muestra el nombre de la unidad de medida -->
                                    <td>' . $producto["descripcion"] . '</td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-primary" onclick="verDetalleInventario(\'' . $producto["idinventario"] . '\')">
                                                <i class="fa-solid fa fa-eye"></i>
                                            </button>
                                            <button data-toggle="modal" data-target="#modalSumarInventario" class="btn btn-success" onclick="abrirModalSumar(\'' . $producto["idinventario"] . '\')">
                                                <i class="fa-solid fa fa-plus"></i>
                                            </button>
                                            <button data-toggle="modal" data-target="#modalRestarInventario" class="btn btn-danger" onclick="abrirModalRestar(\'' . $producto["idinventario"] . '\')">
                                                <i class="fa-solid fa fa-minus"></i>
                                            </button>
                                            <button data-toggle="modal" data-target="#modalEditarInventario" class="btn btn-warning" onclick="abrirModalEditar(\'' . $producto["idinventario"] . '\')">
                                                <i class="fa-solid fa fa-pen"></i> 
                                            </button>
                                            <button data-toggle="modal" class="btn btn-danger" onclick="eliminarProductoInventario(\'' . $producto["idinventario"] . '\')">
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

    <!-- Modal para agregar producto a inventario -->
    <div class="modal fade" id="modalAgregarProductoInventario" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formAgregarProductoInventario" role="form" method="post">
                    <div class="modal-header">
                        <h4 class="modal-title">Agregar Producto a Inventario</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="tipoProducto">Tipo de Producto</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="tipoProducto" name="tipoProducto" onchange="toggleProductoTipo()">
                                    <label class="form-check-label" for="tipoProducto">
                                        Producto del Menú
                                    </label>
                                </div>
                            </div>
                            <div class="form-group" id="grupoPlatillo" style="display: none;">
    <label for="platilloProducto">Platillo</label>
    <select class="form-control" id="platilloProducto" name="platilloProducto">
        <option value="">-- Seleccione el platillo --</option>
    </select>
</div>
                            <div class="form-group" id="grupoNombreProducto">
                                <label for="nombreProducto">Nombre del Producto</label>
                                <input type="text" id="nombreProductoInput" name="nombreProductoInput" class="form-control" placeholder="Ingrese nombre del producto" required>
                            </div>
                            <!-- Categoría -->
                            <div class="form-group">
                                <label for="categoriaProducto">Categoría</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-tags"></i></span>
                                    </div>
                                    <select name="categoriaProducto" id="categoriaProducto" class="form-control input-lg" required>
                                        <option value="">-- Seleccione la categoría --</option>
                                        <?php 
                                        $categorias = CatInventarioController::ctrMostrarCategorias(null, null);
                                        foreach ($categorias as $categoria) { ?>
                                            <option value="<?php echo $categoria['idcategoria_Inventario']; ?>"><?php echo $categoria['nombre']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="cantidadProducto">Cantidad</label>
                                <input type="number" id="cantidadProducto" name="cantidadProducto" class="form-control" placeholder="Ingrese cantidad" required>
                            </div>
                            <div class="form-group">
                                <label for="unidadProducto">Unidad de Medida</label>
                                <select name="unidadProducto" id="unidadProducto" class="form-control input-lg" required>
                                        <option value="">-- Seleccione la unidad de medida --</option>
                                        <?php 
                                        $unidadMedida = CatInventarioController::ctrMostrarUnidadMedida(null, null);
                                        foreach ($unidadMedida as $medida) { ?>
                                            <option value="<?php echo $medida['idcat_unidad_medida']; ?>"><?php echo $medida['nombre']; ?></option>
                                        <?php } ?>
                                    </select>
                            </div>
                            <div class="form-group">
                                <label for="descripcionProducto">Descripción</label>
                                <textarea id="descripcionProducto" name="descripcionProducto" class="form-control" placeholder="Ingrese una descripción" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Salir</button>
                        <!-- Modal para agregar producto a inventario -->
<button type="button" class="btn btn-primary" onclick="validarYAgregarProducto();">Agregar Producto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Modal para sumar producto a inventario -->
    <div class="modal fade" id="modalSumarInventario" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formSumarProductoInventario" role="form" method="post">
                    <div class="modal-header">
                        <h4 class="modal-title">Sumar Producto a Inventario</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="cantidadSumar">Cantidad a Sumar</label>
                                <input type="number" id="cantidadSumar" name="cantidadSumar" class="form-control" placeholder="Ingrese la cantidad a sumar" required>
                                <input name="idUsuarioS" id="idUsuarioS" value="<?php echo $_SESSION["id"] ?>" autocomplete="off" class="form-control input-lg" type="hidden">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Salir</button>
                        <!-- Modal para sumar producto a inventario -->
<button type="button" class="btn btn-success" onclick="validarYSumarProducto();">Sumar Producto</button>

                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Modal para restar producto a inventario -->
    <div class="modal fade" id="modalRestarInventario" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formRestarProductoInventario" role="form" method="post">
                    <div class="modal-header">
                        <h4 class="modal-title">Restar Producto del Inventario</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="cantidadRestar">Cantidad a Restar</label>
                                <input type="number" id="cantidadRestar" name="cantidadRestar" class="form-control" placeholder="Ingrese la cantidad a restar" required>
                            </div>
                            <div class="form-group">
                                <label for="motivoRestar">Motivo</label>
                                <select id="motivoRestar" name="motivoRestar" class="form-control" required>
                                    <option value="Error de Captura">Error de Captura</option>
                                    <option value="Disminución Rutinaria">Disminución Rutinaria</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="comentarioRestar">Comentario</label>
                                <textarea id="comentarioRestar" name="comentarioRestar" class="form-control" placeholder="Ingrese un comentario (opcional)"></textarea>
                            </div>
                            <input type="hidden" name="idUsuarioR" id="idUsuarioR" value="<?php echo $_SESSION['id']; ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Salir</button>
                        <!-- Modal para restar producto a inventario -->
<button type="button" class="btn btn-danger" onclick="validarYRestarProducto();">Restar Producto</button>

                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para editar producto de inventario -->
    <div class="modal fade" id="modalEditarInventario" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditarProductoInventario" role="form" method="post">
                    <div class="modal-header">
                        <h4 class="modal-title">Editar Producto del Inventario</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body">
                            <input type="hidden" id="editarIdProducto" name="editarIdProducto">
                            <div class="form-group">
                                <label for="editarNombreProducto">Nombre del Producto</label>
                                <input type="text" id="editarNombreProducto" name="editarNombreProducto" class="form-control" placeholder="Ingrese nombre del producto" required>
                            </div>
                            <!-- Categoría -->
<div class="form-group">
    <label for="editarCategoriaProducto">Categoría</label>
    <div class="input-group mb-3">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="fa fa-tags"></i></span>
        </div>
        <select name="editarCategoriaProducto" id="editarCategoriaProducto" class="form-control input-lg" required>
            <option value="">-- Seleccione la categoría --</option>
            <?php 
            $categorias = CatInventarioController::ctrMostrarCategorias(null, null);
            foreach ($categorias as $categoria) { ?>
                <option value="<?php echo $categoria['idcategoria_Inventario']; ?>"><?php echo $categoria['nombre']; ?></option>
            <?php } ?>
        </select>
    </div>
</div>

                            <div class="form-group">
                                <label for="editarUnidadProducto">Unidad de Medida</label>
                                <select name="editarUnidadProducto" id="editarUnidadProducto" class="form-control input-lg" required>
                                        <option value="">-- Seleccione la unidad de medida --</option>
                                        <?php 
                                        $unidadMedida = CatInventarioController::ctrMostrarUnidadMedida(null, null);
                                        foreach ($unidadMedida as $medida) { ?>
                                            <option value="<?php echo $medida['idcat_unidad_medida']; ?>"><?php echo $medida['nombre']; ?></option>
                                        <?php } ?>
                                    </select>
                            </div>
                            <div class="form-group">
                                <label for="editarDescripcionProducto">Descripción</label>
                                <textarea id="editarDescripcionProducto" name="editarDescripcionProducto" class="form-control" placeholder="Ingrese una descripción" required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Salir</button>
                        <!-- Modal para editar producto de inventario -->
<button type="button" class="btn btn-warning" onclick="validarYEditarProducto();">Guardar Cambios</button>
                    </div>
                </form>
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

<!-- Include Choices CSS and JS instead of Select2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

<!-- Custom CSS for Choices -->
<style>
    .choices__inner {
        background-color: transparent !important;
        border: 1px solid #ced4da;
        min-height: calc(2.25rem + 2px);
        padding: 0.1rem 0.75rem;
    }
    .choices__input {
        background-color: transparent !important;
        color: #ffffff !important; /* Texto blanco */
        margin-bottom: 0 !important;
    }
    .choices__list--dropdown {
        background-color: #343a40 !important; /* Fondo oscuro para el dropdown */
    }
    .choices__list--dropdown .choices__item {
        color: #ffffff !important; /* Texto blanco para las opciones */
    }
    .choices__list--dropdown .choices__item--selectable.is-highlighted {
        background-color: #4e555b !important; /* Color de hover */
    }
    .choices__placeholder {
        color: #ffffff !important; /* Color blanco para el placeholder */
    }
    .choices__list--single {
        color: #ffffff !important; /* Color blanco para el item seleccionado */
    }
</style>

<script src="js/inventario.js"></script>





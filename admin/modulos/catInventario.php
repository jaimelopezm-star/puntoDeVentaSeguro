<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Categorías de Inventario</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Categorías de Inventario</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-header">
                <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarCategoriaInventario">
                    Agregar Categoría
                </button>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped tablas">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Categoría</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $categorias = CatInventarioController::ctrMostrarCategorias(null, null);
                        foreach ($categorias as $key => $categoria) {
                            echo '<tr>
                                <td>' . ($key + 1) . '</td>
                                <td>' . $categoria["nombre"] . '</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-warning btnEditarCategoriaInventario" data-id="' . $categoria["idcategoria_Inventario"] . '" data-toggle="modal" data-target="#modalEditarCategoriaInventario">
                                            <i class="fa fa-pen"></i>
                                        </button>
                                        <button class="btn btn-danger btnEliminarCategoriaInventario" data-id="' . $categoria["idcategoria_Inventario"] . '">
                                            <i class="fa fa-trash"></i>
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

<!-- Modal Agregar Categoría -->
<div class="modal fade" id="modalAgregarCategoriaInventario" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formAgregarCategoriaInventario" method="post">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Categoría</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nuevaCategoriaInventario">Nombre</label>
                        <input type="text" class="form-control" id="nuevaCategoriaInventario" name="nuevaCategoriaInventario" placeholder="Ingrese la categoría" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar Categoría -->
<div class="modal fade" id="modalEditarCategoriaInventario" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditarCategoriaInventario" method="post">
                <div class="modal-header">
                    <h4 class="modal-title">Editar Categoría</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editarCategoriaInventario">Nombre</label>
                        <input type="text" class="form-control" id="editarCategoriaInventario" name="editarCategoriaInventario" required>
                        <input type="hidden" id="editarIdCategoriaInventario" name="editarIdCategoriaInventario">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

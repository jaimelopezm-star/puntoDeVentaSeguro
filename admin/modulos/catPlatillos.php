<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Categorías</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Categorías</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-header">
                <button class="btn btn-primary" data-toggle="modal" data-target="#modalAgregarCategoria">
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
                        $categorias = CategoriasController::ctrMostrarCategorias(null, null);
                        foreach ($categorias as $key => $categoria) {
                            echo '<tr>
                                <td>' . ($key + 1) . '</td>
                                <td>' . $categoria["nombre"] . '</td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-warning btnEditarCategoria" data-id="' . $categoria["idCategoria_Platillo"] . '" data-toggle="modal" data-target="#modalEditarCategoria">
                                            <i class="fa fa-pen"></i>
                                        </button>
                                        <button class="btn btn-danger btnEliminarCategoria" data-id="' . $categoria["idCategoria_Platillo"] . '">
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
<div class="modal fade" id="modalAgregarCategoria" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formAgregarCategoria" method="post">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Categoría</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nuevaCategoria">Nombre</label>
                        <input type="text" class="form-control" id="nuevaCategoria" name="nuevaCategoria" placeholder="Ingrese la categoría" required>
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
<div class="modal fade" id="modalEditarCategoria" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="formEditarCategoria" method="post">
                <div class="modal-header">
                    <h4 class="modal-title">Editar Categoría</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="editarCategoria">Nombre</label>
                        <input type="text" class="form-control" id="editarCategoria" name="editarCategoria" required>
                        <input type="hidden" id="editarIdCategoria" name="editarIdCategoria">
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
<script>

        $(document).ready(function() {
        // Inicializar DataTable cuando la ventana haya terminado de cargar
        $(window).on('load', function () {
            $('.tablas').DataTable().columns.adjust().draw();
        });
 
    
    });
</script>
<div class="container">
    <h2>Recetario</h2>
    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalAgregarReceta">Agregar Receta</button>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Platillo</th>
                <th>Insumos</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="recetarioTableBody">
            <!-- Las recetas se cargarán aquí dinámicamente -->
        </tbody>
    </table>
</div>

<!-- Modal para agregar receta -->
<div class="modal fade" id="modalAgregarReceta" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="recetarioFormAgregar" role="form" method="post">
                <div class="modal-header">
                    <h4 class="modal-title">Agregar Receta</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="platilloAgregar">Platillo</label>
                            <select class="form-control select2-full-width w-100 select2" id="platilloAgregar" name="platillo" required>
                                <option value="">-- Seleccione el platillo --</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="insumos">Insumos</label>
                            <div id="insumosContainerAgregar">
                                <div class="insumo-row">
                                    <select class="form-control insumo-select w-100 select2" name="insumo[]" required>
                                        <option value="">-- Seleccione el insumo --</option>
                                    </select>
                                    <input type="number" class="form-control insumo-cantidad" name="cantidad[]" placeholder="Cantidad" required>
                                    <select class="form-control insumo-unidad select2" name="unidad[]" required>
                                        <option value="">-- Seleccione la unidad --</option>
                                    </select>
                                    <button type="button" class="btn btn-danger remove-insumo">Eliminar</button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary" id="addInsumoAgregar">Agregar Insumo</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Salir</button>
                    <button type="submit" class="btn btn-success">Guardar Receta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar receta -->
<div class="modal fade" id="modalEditarReceta" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="recetarioFormEditar" role="form" method="post">
                <div class="modal-header">
                    <h4 class="modal-title">Editar Receta</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="card-body">
                        <div class="form-group">
                            <label for="platilloEditar">Platillo</label>
                            <input type="text" class="form-control" id="platilloEditar" name="platillo" placeholder="Ingrese nombre del platillo" required>
                            <input type="text" class="form-control" id="idPlatilloEditar" name="idPlatilloEditar" placeholder="Ingrese nombre del platillo" required hidden>

                        </div>
                        <div class="form-group">
                            <label for="insumos">Insumos</label>
                            <div id="insumosContainerEditar">
                                <div class="insumo-row">
                                    <select class="form-control insumo-select w-100 select2" name="insumo[]" required>
                                        <option value="">-- Seleccione el insumo --</option>
                                    </select>
                                    <input type="number" class="form-control insumo-cantidad" name="cantidad[]" placeholder="Cantidad" required>
                                    <select class="form-control insumo-unidad select2" name="unidad[]" required>
                                        <option value="">-- Seleccione la unidad --</option>
                                    </select>
                                    <button type="button" class="btn btn-danger remove-insumo">Eliminar</button>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary" id="addInsumoEditar">Agregar Insumo</button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Salir</button>
                    <button type="submit" class="btn btn-success">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Custom CSS for select -->
<style>
    .select2-container--default .select2-selection--single {
        background-color: transparent;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        height: calc(2.25rem + 2px);
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 2.25rem;
        color: #f8f9fa; /* Change color to a lighter shade */
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(2.25rem + 2px);
    }
    .select2-full-width {
        width: 100% !important;
    }
</style>

<script src="js/recetario.js"></script>





$(document).ready(function () {
    cargarRecetas();
    cargarInsumos();
    cargarUnidades();
    inicializarSelectPlatillos(); // Ensure this line is called

    $('#addInsumoAgregar').off('click').on('click', function () {
        agregarInsumo('Agregar');
    });
    $('#addInsumoEditar').off('click').on('click', function () {
        agregarInsumo('Editar');
    });

    $('#recetarioFormAgregar').off('submit').on('submit', function (e) {
        e.preventDefault();
        guardarReceta('Agregar');
    });

    $('#recetarioFormEditar').off('submit').on('submit', function (e) {
        e.preventDefault();
        actualizarReceta();
    });

    $(document).on('click', '.remove-insumo', function () {
        $(this).closest('.insumo-row').remove();
    });

    $('#modalAgregarReceta').on('hidden.bs.modal', function () {
        limpiarFormulario('Agregar');
    });

    $('#modalEditarReceta').on('hidden.bs.modal', function () {
        limpiarFormulario('Editar');
    });

    $(document).on('change', '.insumo-select', function () {
        const insumoId = $(this).val();
        const unidadSelect = $(this).closest('.insumo-row').find('.insumo-unidad');
        cargarUnidadesCompatibles(insumoId, unidadSelect);
    });
});

function inicializarSelectPlatillos() {
    $('#platilloAgregar').select2({
        placeholder: "-- Seleccione el platillo --",
        allowClear: true,
        width: '100%', // Ensure the select2 takes the full width
        ajax: {
            url: 'ajaxcall/recetario.ajax.php?funct=ajaxBuscarPlatillos',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term // search term
                };
            },
            processResults: function (data) {
                return {
                    results: data.map(platillo => ({
                        id: platillo.idplatillos, // Ensure the correct field name
                        text: platillo.nombrePlatillo // Ensure the correct field name
                    }))
                };
            },
            cache: true
        }
    });
}

async function cargarRecetas() {
    let datos = new FormData();
    let respuesta = await postFetchData(
        "ajaxcall/recetario.ajax.php?funct=ajaxObtenerRecetas",
        [],
        datos
    );

    if (respuesta) {
        const recetas = respuesta;
        const recetarioTableBody = $('#recetarioTableBody');
        recetarioTableBody.empty();

        recetas.forEach(receta => {
            const insumos = receta.insumos.map(insumo => `${insumo.nombre} (${insumo.cantidad} ${insumo.unidad})`).join(', ');
            const row = `
                <tr>
                    <td>${receta.platillo}</td>
                    <td>${insumos}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editarReceta(${receta.id})">Editar</button>
                        <button class="btn btn-danger btn-sm" onclick="eliminarReceta(${receta.id})">Eliminar</button>
                    </td>
                </tr>
            `;
            recetarioTableBody.append(row);
        });
    } else {
        console.error('Error al cargar recetas');
    }
}

async function cargarInsumos() {
    let datos = new FormData();
    let respuesta = await postFetchData(
        "ajaxcall/recetario.ajax.php?funct=ajaxObtenerInsumos",
        [],
        datos
    );

    if (respuesta) {
        const insumos = respuesta;
        const insumoOptions = `<option value="">-- Seleccione el insumo --</option>` + insumos.map(insumo => `<option value="${insumo.idinventario}">${insumo.nombre}</option>`).join('');
        $('.insumo-select').html(insumoOptions);
    } else {
        console.error('Error al cargar insumos');
    }
}

async function cargarUnidades() {
    let datos = new FormData();
    let respuesta = await postFetchData(
        "ajaxcall/recetario.ajax.php?funct=ajaxObtenerUnidades",
        [],
        datos
    );

    if (respuesta) {
        const unidades = respuesta;
        const unidadOptions = `<option value="">-- Seleccione la unidad --</option>` + unidades.map(unidad => `<option value="${unidad.idcat_unidad_medida}">${unidad.nombre}</option>`).join('');
        $('.insumo-unidad').html(unidadOptions);
    } else {
        console.error('Error al cargar unidades');
    }
}

async function cargarUnidadesCompatibles(insumoId, unidadSelect) {
    let datos = new FormData();
    datos.append('insumoId', insumoId);
    let respuesta = await postFetchData(
        "ajaxcall/recetario.ajax.php?funct=ajaxObtenerUnidadesCompatibles",
        [],
        datos
    );

    if (respuesta) {
        const unidades = respuesta;
        const unidadOptions = `<option value="">-- Seleccione la unidad --</option>` + unidades.map(unidad => `<option value="${unidad.idcat_unidad_medida}">${unidad.nombre}</option>`).join('');
        unidadSelect.html(unidadOptions);
    } else {
        console.error('Error al cargar unidades compatibles');
    }
}

async function agregarInsumo(tipo) {
    const insumoRow = `
        <div class="insumo-row">
            <select class="form-control insumo-select" name="insumo[]" required>
                ${$('.insumo-select').html()}
            </select>
            <input type="number" class="form-control insumo-cantidad" name="cantidad[]" placeholder="Cantidad" required>
            <select class="form-control insumo-unidad" name="unidad[]" required>
                ${$('.insumo-unidad').html()}
            </select>
            <button type="button" class="btn btn-danger remove-insumo">Eliminar</button>
        </div>
    `;
    $(`#insumosContainer${tipo}`).append(insumoRow);
}

async function guardarReceta(tipo) {
    let datos = new FormData(document.getElementById(`recetarioForm${tipo}`));
    let respuesta = await postFetchData(
        `ajaxcall/recetario.ajax.php?funct=ajaxGuardarReceta`,
        [],
        datos
    );

    if (respuesta.success) {
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: 'Receta guardada correctamente',
            showConfirmButton: false,
            timer: 1500,
        });
        setTimeout(function () {
            location.reload();
        }, 1000);
    } else {
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'Error al guardar la receta',
            showConfirmButton: false,
            timer: 1500,
        });
    }
}

async function actualizarReceta() {
    let datos = new FormData(document.getElementById('recetarioFormEditar'));
    datos.append('id', $('#recetarioFormEditar').data('id'));
    let respuesta = await postFetchData(
        `ajaxcall/recetario.ajax.php?funct=ajaxActualizarReceta`,
        [],
        datos
    );

    if (respuesta.success) {
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: 'Receta actualizada correctamente',
            showConfirmButton: false,
            timer: 1500,
        });
        setTimeout(function () {
            location.reload();
        }, 1000);
    } else {
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'Error al actualizar la receta',
            showConfirmButton: false,
            timer: 1500,
        });
    }
}

async function editarReceta(id) {
    let datos = new FormData();
    datos.append('id', id);

    let respuesta = await postFetchData(
        "ajaxcall/recetario.ajax.php?funct=ajaxObtenerReceta",
        [],
        datos
    );

    if (respuesta.success) {
        const receta = respuesta.data;
        $('#platilloEditar').val(receta.platillo);
        $('#idPlatilloEditar').val(receta.id);
        
        $('#nombrePlatilloEditar').text(receta.nombrePlatillo); // Mostrar el nombre del platillo
        $('#recetarioFormEditar').data('id', receta.id);
        $('#insumosContainerEditar').empty();

        for (const insumo of receta.insumos) {
            const insumoRow = `
                <div class="insumo-row">
                    <select class="form-control insumo-select" name="insumo[]" required>
                        ${$('.insumo-select').html()}
                    </select>
                    <input type="number" class="form-control insumo-cantidad" name="cantidad[]" placeholder="Cantidad" value="${insumo.cantidad}" required>
                    <select class="form-control insumo-unidad" name="unidad[]" required>
                        <option value="">-- Seleccione la unidad --</option>
                    </select>
                    <button type="button" class="btn btn-danger remove-insumo">Eliminar</button>
                </div>
            `;
            $('#insumosContainerEditar').append(insumoRow);
            const lastInsumoRow = $('#insumosContainerEditar .insumo-row:last-child');
            lastInsumoRow.find('.insumo-select').val(insumo.id);
            await cargarUnidadesCompatibles(insumo.id, lastInsumoRow.find('.insumo-unidad'));
            lastInsumoRow.find('.insumo-unidad').val(insumo.unidad);
        }

        $('#modalEditarReceta').modal('show');
    } else {
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'Error al cargar la receta',
            showConfirmButton: false,
            timer: 1500,
        });
    }
}

async function eliminarReceta(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then(async (result) => {
        if (result.isConfirmed) {
            let datos = new FormData();
            datos.append('id', id);

            let respuesta = await postFetchData(
                "ajaxcall/recetario.ajax.php?funct=ajaxEliminarReceta",
                [],
                datos
            );

            if (respuesta.success) {
                Swal.fire(
                    'Eliminado',
                    'La receta ha sido eliminada.',
                    'success'
                );
                cargarRecetas();
            } else {
                Swal.fire(
                    'Error',
                    'Hubo un problema al eliminar la receta.',
                    'error'
                );
            }
        }
    });
}

async function postFetchData(url, headers, body) {
    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: headers,
            body: body
        });
        return await response.json();
    } catch (error) {
        console.error('Error:', error);
        return null;
    }
}

function limpiarFormulario(tipo) {
    $(`#recetarioForm${tipo}`)[0].reset();
    $(`#insumosContainer${tipo}`).html(`
        <div class="insumo-row">
            <select class="form-control insumo-select" name="insumo[]" required>
                ${$('.insumo-select').html()}
            </select>
            <input type="number" class="form-control insumo-cantidad" name="cantidad[]" placeholder="Cantidad" required>
            <select class="form-control insumo-unidad" name="unidad[]" required>
                ${$('.insumo-unidad').html()}
            </select>
            <button type="button" class="btn btn-danger remove-insumo">Eliminar</button>
        </div>
    `);
    cargarInsumos();
}



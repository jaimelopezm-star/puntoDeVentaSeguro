async function verDetalleInventario(idInventario) {
    // Hacemos una solicitud para verificar si hay registros en el historial
    let datos = new FormData();
    datos.append("idInventario", idInventario);

    let respuesta = await postFetchData(
        "ajaxcall/inventario.ajax.php?funct=ajaxVerHistorialInventario",
        [],
        datos
    );

    // Verificamos si hay registros en el historial
    if (respuesta.success && respuesta.data.length > 0) {
        // Redirigimos a la página de historial
        window.location.href = "historialInventario?idInventario=" + idInventario;
    } else {
        // Mostramos una alerta indicando que no hay registros
        Swal.fire({
            icon: 'info',
            title: 'Sin registros',
            text: 'Este producto aún no tiene historial de movimientos.',
        });
    }
}

// Función para agregar un producto al inventario
async function agregarProductoInventario() {
    // Determinar qué valor usar según el tipo de producto
    let nombre;
    let esMenu = $('#tipoProducto').is(':checked') ? 1 : 0; // Convertir el booleano a 1 o 0

    if (esMenu) {
        // Si es producto del menú, usar el ID del platillo seleccionado
        let platilloSelect = document.querySelector('#platilloProducto');
        let selectedChoice = platilloSelect.value;
        if (!selectedChoice) {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Por favor seleccione un platillo",
            });
            return;
        }
        nombre = selectedChoice; // Guardamos el ID del platillo
    } else {
        // Si es producto normal, usar el valor del input
        nombre = $("#nombreProductoInput").val();
    }

    let categoria = $("#categoriaProducto").val();
    let cantidad = $("#cantidadProducto").val();
    let unidad = $("#unidadProducto").val();
    let descripcion = $("#descripcionProducto").val();

    let datos = new FormData();
    datos.append("nombre", nombre);
    datos.append("categoria", categoria); // Enviar la categoría al backend
    datos.append("cantidad", cantidad);
    datos.append("unidadM", unidad);
    datos.append("descripcion", descripcion);
    datos.append("esMenu", esMenu); // Enviamos 1 o 0

    let respuesta = await postFetchData("ajaxcall/inventario.ajax.php?funct=ajaxAgregarProductoInventario", [], datos);
    if (respuesta.success) {
        Swal.fire({
            icon: "success",
            title: "Producto agregado",
            text: "El producto se ha agregado correctamente al inventario.",
        }).then(() => {
            location.reload();
        });
    } else {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudo agregar el producto al inventario.",
        });
    }
}


function abrirModalSumar(idInventario) {
    // Guardar el id del inventario para sumarlo luego
    $('#modalSumarInventario').data('idInventario', idInventario);
}

async function sumarProductoInventario() {
    const idInventario = $('#modalSumarInventario').data('idInventario');
    const cantidad = $('#cantidadSumar').val();
    const idUsuario = $('#idUsuarioS').val();

    let datos = new FormData();
    datos.append("idInventario", idInventario);
    datos.append("cantidad", cantidad);
    datos.append("idUsuario", idUsuario);

    let respuesta = await postFetchData(
        "ajaxcall/inventario.ajax.php?funct=ajaxSumarProductoInventario",
        [],
        datos
    );

    if (respuesta["success"]) {
        Swal.fire({
            icon: 'success',
            title: 'Cantidad sumada correctamente',
            showConfirmButton: false,
            timer: 1500,
        }).then(() => {
            window.location.reload();
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo sumar la cantidad al inventario.'
        });
    }
}

function abrirModalRestar(idInventario) {
    // Guardar el id del inventario para restarlo luego
    $('#modalRestarInventario').data('idInventario', idInventario);
}

async function restarProductoInventario() {
    const idInventario = $('#modalRestarInventario').data('idInventario');
    const cantidad = $('#cantidadRestar').val();
    const idUsuario = $('#idUsuarioR').val();
    const motivo = $('#motivoRestar').val();
    const comentario = $('#comentarioRestar').val();

    let datos = new FormData();
    datos.append("idInventario", idInventario);
    datos.append("cantidad", cantidad);
    datos.append("idUsuario", idUsuario);
    datos.append("motivo", motivo);
    datos.append("comentario", comentario);

    let respuesta = await postFetchData(
        "ajaxcall/inventario.ajax.php?funct=ajaxRestarProductoInventario",
        [],
        datos
    );

    if (respuesta["success"]) {
        Swal.fire({
            icon: 'success',
            title: 'Cantidad restada correctamente',
            showConfirmButton: false,
            timer: 1500,
        }).then(() => {
            window.location.reload();
        });
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'No se pudo restar la cantidad al inventario.'
        });
    }
}

// function abrirModalEditar(idInventario) {
//     // Realizar una petición AJAX para obtener la información del producto
//     let datos = new FormData();
//     datos.append("idProducto", idInventario);

//     fetch("ajaxcall/inventario.ajax.php?funct=ajaxObtenerProductoInventario", {
//         method: "POST",
//         body: datos
//     })
//     .then(response => response.json())
//     .then(data => {
//         if (data.success) {
//             // Rellenar el modal con la información del producto
//             $("#editarIdProducto").val(data.producto.idinventario);
//             $("#editarNombreProducto").val(data.producto.nombre);
//             $("#editarCategoriaProducto").val(data.producto.categoria);
//             $("#editarUnidadProducto").val(data.producto.unidadM);
//             $("#editarDescripcionProducto").val(data.producto.descripcion);

//             // Abrir el modal
//             $('#modalEditarInventario').modal('show');
//         } else {
//             Swal.fire({
//                 icon: "error",
//                 title: "Error",
//                 text: "No se pudo obtener la información del producto."
//             });
//         }
//     })
//     .catch(error => {
//         console.error("Error al obtener los datos del producto:", error);
//         Swal.fire({
//             icon: "error",
//             title: "Error",
//             text: "Ocurrió un error al obtener los datos del producto."
//         });
//     });
// }

// async function editarProductoInventario() {
//     let idProducto = $("#editarIdProducto").val();
//     let nombre = $("#editarNombreProducto").val();
//     let categoria = $("#editarCategoriaProducto").val();
//     let unidadM = $("#editarUnidadProducto").val();
//     let descripcion = $("#editarDescripcionProducto").val();

//     let datos = new FormData();
//     datos.append("idProducto", idProducto);
//     datos.append("nombre", nombre);
//     datos.append("categoria", categoria);
//     datos.append("unidadM", unidadM);
//     datos.append("descripcion", descripcion);

//     let respuesta = await postFetchData("ajaxcall/inventario.ajax.php?funct=ajaxEditarProductoInventario", [], datos);
//     if (respuesta.success) {
//         Swal.fire({
//             icon: "success",
//             title: "Producto editado",
//             text: "El producto se ha actualizado correctamente.",
//         }).then(() => {
//             location.reload();
//         });
//     } else {
//         Swal.fire({
//             icon: "error",
//             title: "Error",
//             text: "No se pudo actualizar el producto.",
//         });
//     }
// }

function abrirModalEditar(idInventario) {
    let datos = new FormData();
    datos.append("idProducto", idInventario);

    fetch("ajaxcall/inventario.ajax.php?funct=ajaxObtenerProductoInventario", {
        method: "POST",
        body: datos
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            $("#editarIdProducto").val(data.producto.idinventario);
            $("#editarNombreProducto").val(data.producto.nombre);
            $("#editarCategoriaProducto").val(data.producto.categoria); // Preseleccionar la categoría
            $("#editarUnidadProducto").val(data.producto.unidadM);
            $("#editarDescripcionProducto").val(data.producto.descripcion);

            $('#modalEditarInventario').modal('show');
        } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudo obtener la información del producto."
            });
        }
    })
    .catch(error => {
        console.error("Error al obtener los datos del producto:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "Ocurrió un error al obtener los datos del producto."
        });
    });
}


async function editarProductoInventario() {
    let idProducto = $("#editarIdProducto").val();
    let nombre = $("#editarNombreProducto").val();
    let categoria = $("#editarCategoriaProducto").val(); // Obtener la categoría seleccionada
    let unidadM = $("#editarUnidadProducto").val();
    let descripcion = $("#editarDescripcionProducto").val();

    let datos = new FormData();
    datos.append("idProducto", idProducto);
    datos.append("nombre", nombre);
    datos.append("categoria", categoria); // Enviar la categoría al backend
    datos.append("unidadM", unidadM);
    datos.append("descripcion", descripcion);

    let respuesta = await postFetchData("ajaxcall/inventario.ajax.php?funct=ajaxEditarProductoInventario", [], datos);
    if (respuesta.success) {
        Swal.fire({
            icon: "success",
            title: "Producto editado",
            text: "El producto se ha actualizado correctamente.",
        }).then(() => {
            location.reload();
        });
    } else {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudo actualizar el producto.",
        });
    }
}


async function eliminarProductoInventario(idInventario) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "No podrás revertir esta acción.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar'
    }).then(async (result) => {
        if (result.isConfirmed) {
            let datos = new FormData();
            datos.append("idProducto", idInventario);

            let respuesta = await postFetchData(
                "ajaxcall/inventario.ajax.php?funct=ajaxEliminarProductoInventario",
                [],
                datos
            );

            if (respuesta["success"]) {
                Swal.fire({
                    icon: 'success',
                    title: 'Producto eliminado',
                    showConfirmButton: false,
                    timer: 1500,
                }).then(() => {
                    window.location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo eliminar el producto del inventario.'
                });
            }
        }
    });
}


/* Validar y agregar producto */
async function validarYAgregarProducto() {
    if (validateAgregarProducto()) {
        await agregarProductoInventario();
    }
}

/* Validar formulario para agregar producto */
function validateAgregarProducto() {
    $("#formAgregarProductoInventario").validate({
        rules: {
            // Reglas dinámicas según el tipo de producto
            platilloProducto: {
                required: function() {
                    return $('#tipoProducto').is(':checked');
                }
            },
            nombreProductoInput: {
                required: function() {
                    return !$('#tipoProducto').is(':checked');
                }
            },
            categoriaProducto: { required: true },
            cantidadProducto: { required: true, min: 1 },
            unidadProducto: { required: true },
            descripcionProducto: { required: true, minlength: 5 }
        },
        messages: {
            platilloProducto: { required: "Por favor seleccione un platillo." },
            nombreProductoInput: { required: "Por favor ingrese el nombre del producto." },
            categoriaProducto: { required: "Seleccione la categoría del producto." },
            cantidadProducto: { required: "Ingrese la cantidad.", min: "La cantidad debe ser mayor a 0." },
            unidadProducto: { required: "Seleccione la unidad de medida." },
            descripcionProducto: { required: "Ingrese una descripción del producto.", minlength: "La descripción debe tener al menos 5 caracteres." }
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function (element) {
            $(element).removeClass("is-invalid");
        }
    });

    return $("#formAgregarProductoInventario").valid();
}

/* Validar y sumar producto */
async function validarYSumarProducto() {
    if (validateSumarProducto()) {
        await sumarProductoInventario();
    }
}

/* Validar formulario para sumar producto */
function validateSumarProducto() {
    $("#formSumarProductoInventario").validate({
        rules: {
            cantidadSumar: { required: true, min: 1 }
        },
        messages: {
            cantidadSumar: { required: "Ingrese la cantidad a sumar.", min: "La cantidad debe ser mayor a 0." }
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function (element) {
            $(element).removeClass("is-invalid");
        }
    });

    return $("#formSumarProductoInventario").valid();
}

/* Validar y restar producto */
async function validarYRestarProducto() {
    if (validateRestarProducto()) {
        await restarProductoInventario();
    }
}

/* Validar formulario para restar producto */
function validateRestarProducto() {
    $("#formRestarProductoInventario").validate({
        rules: {
            cantidadRestar: { required: true, min: 1 },
            motivoRestar: { required: true }
        },
        messages: {
            cantidadRestar: { required: "Ingrese la cantidad a restar.", min: "La cantidad debe ser mayor a 0." },
            motivoRestar: { required: "Seleccione el motivo de la resta." }
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function (element) {
            $(element).removeClass("is-invalid");
        }
    });

    return $("#formRestarProductoInventario").valid();
}

/* Validar y editar producto */
async function validarYEditarProducto() {
    if (validateEditarProducto()) {
        await editarProductoInventario();
    }
}

/* Validar formulario para editar producto */
function validateEditarProducto() {
    $("#formEditarProductoInventario").validate({
        rules: {
            editarNombreProducto: { required: true },
            editarCategoriaProducto: { required: true },
            editarUnidadProducto: { required: true },
            editarDescripcionProducto: { required: true, minlength: 5 }
        },
        messages: {
            editarNombreProducto: { required: "Ingrese el nombre del producto." },
            editarCategoriaProducto: { required: "Ingrese la categoría del producto." },
            editarUnidadProducto: { required: "Ingrese la unidad de medida." },
            editarDescripcionProducto: { required: "Ingrese una descripción del producto.", minlength: "La descripción debe tener al menos 5 caracteres." }
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass("is-invalid");
        },
        unhighlight: function (element) {
            $(element).removeClass("is-invalid");
        }
    });

    return $("#formEditarProductoInventario").valid();
}

$(document).ready(function() {
    // Inicializar Choices.js para platillos
    const platilloSelect = new Choices('#platilloProducto', {
        removeItemButton: true,
        searchEnabled: true,
        searchPlaceholderValue: "Buscar platillo...",
        noResultsText: 'No se encontraron resultados',
        itemSelectText: 'Click para seleccionar',
        loadingText: 'Cargando...',
        placeholder: true,
        placeholderValue: '-- Seleccione el platillo --'
    });

    // Configurar búsqueda con AJAX
    let timeoutId;
    platilloSelect.passedElement.element.addEventListener('search', function(event) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => {
            const query = event.detail.value;
            if (query) {
                fetch(`ajaxcall/recetario.ajax.php?funct=ajaxBuscarPlatillos&search=${query}`)
                    .then(response => response.json())
                    .then(data => {
                        const choices = data.map(platillo => ({
                            value: platillo.idplatillos,
                            label: platillo.nombrePlatillo
                        }));
                        platilloSelect.setChoices(choices, 'value', 'label', true);
                    });
            }
        }, 300);
    });

    // Manejar cambio en el checkbox de tipo de producto
    $('#tipoProducto').change(function() {
        toggleProductoTipo();
    });

    // Manejar cambio en la selección
    platilloSelect.passedElement.element.addEventListener('choice', function(event) {
        if (event.detail.choice) {
            $('#nombreProductoInput').val(event.detail.choice.label);
        }
    });
});

function toggleProductoTipo() {
    if ($('#tipoProducto').is(':checked')) {
        $('#grupoPlatillo').show();
        $('#grupoNombreProducto').hide();
        $('#nombreProductoInput').prop('required', false);
        $('#platilloProducto').prop('required', true);
        setTimeout(() => document.querySelector('#platilloProducto').focus(), 100);
    } else {
        $('#grupoPlatillo').hide();
        $('#grupoNombreProducto').show();
        $('#nombreProductoInput').prop('required', true);
        $('#platilloProducto').prop('required', false);
    }
}

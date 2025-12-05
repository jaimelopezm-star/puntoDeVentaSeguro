// Agregar Categoría
$("#formAgregarCategoriaInventario").submit(async function (e) {
    e.preventDefault();
    const nombre = $("#nuevaCategoriaInventario").val();
    const data = new FormData();
    data.append("nombre", nombre);

    const response = await postFetchData("ajaxcall/catInventario.ajax.php?funct=agregarCategoria", [], data);

    if (response.success) {
        Swal.fire("¡Agregado!", "Categoría agregada con éxito.", "success");
        location.reload();
    } else {
        Swal.fire("¡Error!", "No se pudo agregar la categoría.", "error");
    }
});

// Editar Categoría
$(".btnEditarCategoriaInventario").click(async function () {
    const id = $(this).data("id");
    const data = new FormData();
    data.append("idCategoria", id);

    const response = await postFetchData("ajaxcall/catInventario.ajax.php?funct=obtenerCategoria", [], data);

    if (response.success) {
        $("#editarIdCategoriaInventario").val(response.data.idcategoria_inventario);
        $("#editarCategoriaInventario").val(response.data.nombre);
    }
});

$("#formEditarCategoriaInventario").submit(async function (e) {
    e.preventDefault();
    const id = $("#editarIdCategoriaInventario").val();
    const nombre = $("#editarCategoriaInventario").val();

    const data = new FormData();
    data.append("idCategoria", id);
    data.append("nombre", nombre);

    const response = await postFetchData("ajaxcall/catInventario.ajax.php?funct=editarCategoria", [], data);

    if (response.success) {
        Swal.fire("¡Actualizado!", "Categoría actualizada con éxito.", "success");
        location.reload();
    } else {
        Swal.fire("¡Error!", "No se pudo actualizar la categoría.", "error");
    }
});

// Eliminar Categoría
$(".btnEliminarCategoriaInventario").click(async function () {
    const id = $(this).data("id");

    Swal.fire({
        title: "¿Estás seguro?",
        text: "¡No podrás recuperar esta categoría!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
    }).then(async (result) => {
        if (result.isConfirmed) {
            const data = new FormData();
            data.append("idCategoria", id);

            const response = await postFetchData("ajaxcall/catInventario.ajax.php?funct=eliminarCategoria", [], data);

            if (response.success) {
                Swal.fire("¡Eliminado!", "Categoría eliminada con éxito.", "success");
                location.reload();
            } else {
                Swal.fire("¡Error!", "No se pudo eliminar la categoría.", "error");
            }
        }
    });
});

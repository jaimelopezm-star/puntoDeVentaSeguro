// Agregar Categoría
$("#formAgregarCategoria").submit(async function (e) {
    e.preventDefault();
    const nombre = $("#nuevaCategoria").val();
    const data = new FormData();
    data.append("nombre", nombre);

    const response = await postFetchData("ajaxcall/catPlatillos.ajax.php?funct=agregarCategoria", [], data);


    if (response.success) {
        Swal.fire("¡Agregado!", "Categoría agregada con éxito.", "success");
        location.reload();
    } else {
        Swal.fire("¡Error!", "No se pudo agregar la categoría.", "error");
    }
});

// Editar Categoría
$(".btnEditarCategoria").click(async function () {
    const id = $(this).data("id");
    const data = new FormData();
    data.append("idCategoria", id);

    const response = await postFetchData("ajaxcall/catPlatillos.ajax.php?funct=obtenerCategoria", [], data);

    if (response.success) {
        $("#editarIdCategoria").val(response.data.idCategoria_Platillo);
        $("#editarCategoria").val(response.data.nombre);
    }
});

$("#formEditarCategoria").submit(async function (e) {
    e.preventDefault();
    const id = $("#editarIdCategoria").val();
    const nombre = $("#editarCategoria").val();

    const data = new FormData();
    data.append("idCategoria", id);
    data.append("nombre", nombre);

    const response = await postFetchData("ajaxcall/catPlatillos.ajax.php?funct=editarCategoria", [], data);

    if (response.success) {
        Swal.fire("¡Actualizado!", "Categoría actualizada con éxito.", "success");
        location.reload();
    } else {
        Swal.fire("¡Error!", "No se pudo actualizar la categoría.", "error");
    }
});

// Eliminar Categoría
$(".btnEliminarCategoria").click(async function () {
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

            const response = await postFetchData("ajaxcall/catPlatillos.ajax.php?funct=eliminarCategoria", [], data);

            if (response.success) {
                Swal.fire("¡Eliminado!", "Categoría eliminada con éxito.", "success");
                location.reload();
            } else {
                Swal.fire("¡Error!", "No se pudo eliminar la categoría.", "error");
            }
        }
    });
});

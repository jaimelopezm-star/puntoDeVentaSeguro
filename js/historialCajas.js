async function eliminarHistorialCaja(idHistorial) {
    const result = await Swal.fire({
        title: "¿Estás seguro?",
        text: "Se eliminará este registro del historial de cajas. Esta acción no se puede deshacer.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    });

    if (result.isConfirmed) {
        let datos = new FormData();
        datos.append("idHistorial", idHistorial);

        let respuesta = await postFetchData(
            "ajaxcall/historialCajas.ajax.php?funct=ajaxEliminarHistorialCaja",
            [],
            datos
        );

        if (respuesta.success) {
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: 'Platillo Agregado Correctamente',
                showConfirmButton: false,
                timer: 1500,
              });
              setTimeout(function() {
                location.reload();
              }, 1000);
        } else {
            Swal.fire("Error", "Ocurrió un error al eliminar el registro.", "error");
        }
    }
}

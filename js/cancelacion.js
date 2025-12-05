function aprobarCancelacion(idDetallePedidos) {
    Swal.fire({
        title: '¿Estás seguro de aprobar la cancelación?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, aprobar',
        cancelButtonText: 'No, cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'ajaxcall/cancelacion.ajax.php?funct=aprobarCancelacion',
                method: 'POST',
                data: { idDetallePedidos: idDetallePedidos },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: 'Cancelacion Solicitada',
                            showConfirmButton: false,
                            timer: 1500,
                        });
                        setTimeout(function() {
                            location.reload();
                        }, 1000);

                        
                    } else {
                        Swal.fire('Error al aprobar la cancelación', '', 'error');
                    }
                }
            });
        }
    });
}

function rechazarCancelacion(idDetallePedidos) {
    Swal.fire({
        title: '¿Estás seguro de rechazar la cancelación?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, rechazar',
        cancelButtonText: 'No, cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: 'ajaxcall/cancelacion.ajax.php?funct=rechazarCancelacion',
                method: 'POST',
                data: { idDetallePedidos: idDetallePedidos },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Cancelación rechazada', '', 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error al rechazar la cancelación', '', 'error');
                    }
                }
            });
        }
    });
}

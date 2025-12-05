// async function detallesIdPedido() {
    
//     let respuesta = await postFetchData(
//         "ajaxcall/caja.ajax.php?funct=ajaxGuardarCambios",
//         [],
//     );

//     if (respuesta.success) {
//         Swal.fire({
//             position: 'top-end',
//             icon: 'success',
//             title: 'Cambios guardados correctamente',
//             showConfirmButton: false,
//             timer: 1500,
//         });
//         setTimeout(async function() {
//             try {
//                 let datos2 = new FormData();
//                 datos2.append("idPedido0", datos.get('idPedido0'));

//                 let pdfResponse = await fetch("ajaxcall/caja.ajax.php?funct=ajaxGenerarPDFByidPedido", {
//                     method: 'POST',
//                     body: datos2
//                 });

//                 if (pdfResponse.ok) {
//                     let pdfUrl = await pdfResponse.text();

//                     let iframe = document.createElement('iframe');
//                     iframe.style.position = 'fixed';
//                     iframe.style.right = '0';
//                     iframe.style.bottom = '0';
//                     iframe.style.width = '0';
//                     iframe.style.height = '0';
//                     iframe.style.border = 'none';
//                     iframe.src = pdfUrl;
//                     document.body.appendChild(iframe);

                    

//                     iframe.onload = function() {
//                         iframe.contentWindow.print();
//                         setTimeout(() => document.body.removeChild(iframe), 1000); // Opcional, para limpiar el iframe después
//                     };

//                 } else {
//                     console.error('Error al generar el PDF.');
//                     Swal.fire({
//                         position: 'top-end',
//                         icon: 'error',
//                         title: 'Error al generar el PDF',
//                         showConfirmButton: false,
//                         timer: 1500,
//                     });
//                 }
//             } catch (error) {
//                 console.error('Error en la solicitud de generación de PDF:', error);
//                 Swal.fire({
//                     position: 'top-end',
//                     icon: 'error',
//                     title: 'Error en la solicitud de generación de PDF',
//                     showConfirmButton: false,
//                     timer: 1500,
//                 });
//             }
//         }, 1000);
//     } else {
//         Swal.fire({
//             position: 'top-end',
//             icon: 'error',
//             title: 'Error al guardar los cambios',
//             showConfirmButton: false,
//             timer: 1500,
//         });
//     }
// }


function verTicket(idPedido) {
    // Asume que los PDFs están almacenados en la carpeta "brulestikets" con un formato de nombre específico
    //let pdfUrl = `/proyectos/sisPlayaDelCarmen/brulestikets/ticket_${idPedido}.pdf`;
    let pdfUrl = `/proyectos/sisPlayaDelCarmen/brulestikets/ticket_${idPedido}.pdf`;
    // Abre el PDF en una nueva pestaña o ventana
    window.open(pdfUrl, '_blank');
}

$(document).on('click', '#btnVaciarPedidos', async function () {
    const result = await Swal.fire({
        title: "¿Estás seguro?",
        text: "Se eliminarán todos los pedidos con estatus 4 y sus datos relacionados.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar todo",
        cancelButtonText: "Cancelar",
    });

    if (result.isConfirmed) {
        let respuesta = await postFetchData(
            "ajaxcall/historialPedidos.ajax.php?funct=ajaxVaciarPedidosEstatus4",
            [],
            null
        );

        if (respuesta.success) {
            Swal.fire("Eliminado", "Los pedidos con estatus 4 fueron eliminados exitosamente.", "success");
            location.reload();
        } else {
            Swal.fire("Error", "Ocurrió un error al eliminar los pedidos.", "error");
        }
    }
});

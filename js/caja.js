$(document).on('click', '#btnVaciarHistorialCajas', async function () {
    const result = await Swal.fire({
        title: "¿Estás seguro?",
        text: "Se eliminarán todos los registros de la caja.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar todo",
        cancelButtonText: "Cancelar",
    });

    if (result.isConfirmed) {
        let respuesta = await postFetchData(
            "ajaxcall/historialCajas.ajax.php?funct=ajaxVaciarHistorialCaja",
            [],
            null
        );

        if (respuesta.success) {
            Swal.fire("Eliminado", "Los pedidos con estatus 4 fueron eliminados exitosamente.", "success");
            location.reload();
        } else {
            Swal.fire("Error", "Ocurrió un error al eliminar los pedidos.", "error");
        }
    }});

// async function showModalCreCuenta(idPedido) {
//     let datos = new FormData();
//     datos.append("idPedido", idPedido);

//     let respuesta = await postFetchData(
//         "ajaxcall/caja.ajax.php?funct=ajaxPedidosCerrados",
//         [],
//         datos
//     );

//     console.log(respuesta);

//     if (respuesta["success"] == true) {
//         let datosConsulta = respuesta["data"];
//         console.log(datosConsulta);

//         document.getElementById('pedidoForm').innerHTML = '';

//         datosConsulta.forEach((pedido, index) => {
//             let rowDiv = document.createElement('div');
//             rowDiv.className = 'row mb-3';

//             let precioUPlatillo = pedido.precioPlatillo ?? 0;
//             let cantidad = pedido.cantidad ?? 0;
//             let precioPlatillo = precioUPlatillo * cantidad;
//             let precioPlatilloEditable = (precioUPlatillo == 0) ? '' : 'readonly';

//             rowDiv.innerHTML = `
//                 <div class="col-md-3">
//                     <label for="nombrePlatillo${index}" class="form-label">Nombre Platillo</label>
//                     <input type="text" class="form-control" id="nombrePlatillo${index}" name="nombrePlatillo${index}" value="${pedido.nombrePlatillo}" readonly>
//                 </div>
//                 <div class="col-md-3">
//                     <label for="comentarioPlatillo${index}" class="form-label">Comentario Platillo</label>
//                     <input type="text" class="form-control" id="comentarioPlatillo${index}" name="comentarioPlatillo${index}" value="${pedido.comentarioPlatillo}" readonly>
//                 </div>
//                 <div class="col-md-1">
//                     <label for="cantidad${index}" class="form-label">UD</label>
//                     <input type="text" class="form-control cantidad" id="cantidad${index}" name="cantidad${index}" value="${cantidad}" readonly>
//                 </div>
//                 <div class="col-md-2">
//                     <label for="precioUPlatillo${index}" class="form-label">Precio UD</label>
//                     <input type="text" class="form-control precioU-platillo" id="precioUPlatillo${index}" name="precioUPlatillo${index}" value="${precioUPlatillo}" ${precioPlatilloEditable}>
//                 </div>
//                 <div class="col-md-3">
//                     <label for="precioPlatillo${index}" class="form-label">Precio Platillo</label>
//                     <input type="text" class="form-control precio-platillo" id="precioPlatillo${index}" name="precioPlatillo${index}" value="${precioPlatillo.toFixed(2)}" readonly>
//                 </div>
//                 <input type="hidden" id="idDetallePedido${index}" name="idDetallePedido${index}" value="${pedido.idDetallePedidos}">
//                 <input type="hidden" id="idPedido${index}" name="idPedido${index}" value="${pedido.idPedido}">
//                 <input type="hidden" id="idMesa${index}" name="idMesa${index}" value="${pedido.idMesa}">
//                 <input type="hidden" id="estatus${index}" name="estatus${index}" value="${pedido.estatus}">
        
//             `;

//             document.getElementById('pedidoForm').appendChild(rowDiv);
//         });

//         let totalDiv = document.createElement('div');
//         totalDiv.className = 'row mt-3';
//         totalDiv.innerHTML = `
//             <div class="col-md-12">
//                 <label for="totalPrecio" class="form-label">Total Precio</label>
//                 <input type="text" class="form-control" id="totalPrecio" name="totalPrecio" value="0" readonly>
//             </div>
//         `;
//         document.getElementById('pedidoForm').appendChild(totalDiv);

//         function calcularTotal() {
//             let total = 0;
//             document.querySelectorAll('.precio-platillo').forEach(input => {
//                 let precio = parseFloat(input.value);
//                 if (!isNaN(precio)) {
//                     total += precio;
//                 }
//             });
//             document.getElementById('totalPrecio').value = total.toFixed(2);
//         }

//         calcularTotal();

//         document.querySelectorAll('.precioU-platillo').forEach(input => {
//             input.addEventListener('input', () => {
//                 let index = input.id.match(/\d+/)[0];
//                 let cantidadInput = document.getElementById(`cantidad${index}`);
//                 let precioPlatilloInput = document.getElementById(`precioPlatillo${index}`);
                
//                 let cantidad = parseFloat(cantidadInput.value);
//                 let precioU = parseFloat(input.value);
//                 let precioT = cantidad * precioU;

//                 precioPlatilloInput.value = precioT.toFixed(2);
//                 calcularTotal();
//             });
//         });

//         $("#modalCreCuenta").modal('show');
//     } else {
//         alertify.error("El registro no fue exitoso, intentar nuevamente.");
//     }
// }


/*
async function showModalCreCuenta(idPedido) {
    let datos = new FormData();
    datos.append("idPedido", idPedido);

    let respuesta = await postFetchData(
        "ajaxcall/caja.ajax.php?funct=ajaxPedidosCerrados",
        [],
        datos
    );

    if (respuesta["success"] == true) {
        let datosConsulta = respuesta["data"];
        console.log(datosConsulta);

        document.getElementById('pedidoForm').innerHTML = '';

        datosConsulta.forEach((pedido, index) => {
            let rowDiv = document.createElement('div');
            rowDiv.className = 'row mb-3';

            
            // Estilo especial si el estatusPlatillo es 4 (cancelado)
            let rowStyle = '';
            if (pedido.EstatusPlatillo === 4) {
                rowStyle = 'bg-danger text-white'; // Clases de Bootstrap para resaltar en rojo
            }

            let precioUPlatillo = pedido.precioPlatillo ?? 0;
            let cantidad = pedido.cantidad ?? 0;
            let precioPlatillo = precioUPlatillo * cantidad;
            let precioPlatilloEditable = (precioUPlatillo == 0) ? '' : 'readonly';

            


            rowDiv.innerHTML = `
                <div class="col-md-3 ${rowStyle}">
                    <label for="nombrePlatillo${index}" class="form-label">Nombre Platillo</label>
                    <input type="text" class="form-control" id="nombrePlatillo${index}" name="nombrePlatillo${index}" value="${pedido.nombrePlatillo}" readonly>
                </div>
                <div class="col-md-3 ${rowStyle}">
                    <label for="comentarioPlatillo${index}" class="form-label">Comentario Platillo</label>
                    <input type="text" class="form-control" id="comentarioPlatillo${index}" name="comentarioPlatillo${index}" value="${pedido.comentarioPlatillo}" readonly>
                </div>
                <div class="col-md-1 ${rowStyle}">
                    <label for="cantidad${index}" class="form-label">UD</label>
                    <input type="text" class="form-control cantidad" id="cantidad${index}" name="cantidad${index}" value="${cantidad}" readonly>
                </div>
                <div class="col-md-2 ${rowStyle}">
                    <label for="precioUPlatillo${index}" class="form-label">Precio UD</label>
                    <input type="text" class="form-control precioU-platillo" id="precioUPlatillo${index}" name="precioUPlatillo${index}" value="${precioUPlatillo}" ${precioPlatilloEditable}>
                </div>
                <div class="col-md-3 ${rowStyle}">
                    <label for="precioPlatillo${index}" class="form-label">Precio Platillo</label>
                    <input type="text" class="form-control precio-platillo" id="precioPlatillo${index}" name="precioPlatillo${index}" value="${precioPlatillo.toFixed(2)}" readonly>
                </div>
                <input type="hidden" id="idDetallePedido${index}" name="idDetallePedido${index}" value="${pedido.idDetallePedidos}">
                <input type="hidden" id="idPedido${index}" name="idPedido${index}" value="${pedido.idPedido}">
                <input type="hidden" id="idMesa${index}" name="idMesa${index}" value="${pedido.idMesa}">
                <input type="hidden" id="estatusPlatillo${index}" name="estatusPlatillo${index}" value="${pedido.EstatusPlatillo}">
            `;

            document.getElementById('pedidoForm').appendChild(rowDiv);
        });

        let totalDiv = document.createElement('div');
        totalDiv.className = 'row mt-3';
        totalDiv.innerHTML = `
            <div class="col-md-12">
                <label for="totalPrecio" class="form-label">Total Precio</label>
                <input type="text" class="form-control" id="totalPrecio" name="totalPrecio" value="0" readonly>
            </div>
        `;
        document.getElementById('pedidoForm').appendChild(totalDiv);

        function calcularTotal() {
            let total = 0;
            document.querySelectorAll('.precio-platillo').forEach(input => {
                let index = input.id.match(/\d+/)[0];
                let estatusPlatillo = document.getElementById(`estatusPlatillo${index}`).value;

       

                // Excluir los registros con estatusPlatillo = 4
                if (parseInt(estatusPlatillo) !== 4) {
                    let precio = parseFloat(input.value);
                    if (!isNaN(precio)) {
                        total += precio;
                    }
                }
            });
            document.getElementById('totalPrecio').value = total.toFixed(2);
        }

        calcularTotal();

        document.querySelectorAll('.precioU-platillo').forEach(input => {
            input.addEventListener('input', () => {
                let index = input.id.match(/\d+/)[0];
                let cantidadInput = document.getElementById(`cantidad${index}`);
                let precioPlatilloInput = document.getElementById(`precioPlatillo${index}`);
                
                let cantidad = parseFloat(cantidadInput.value);
                let precioU = parseFloat(input.value);
                let precioT = cantidad * precioU;

                precioPlatilloInput.value = precioT.toFixed(2);
                calcularTotal();
            });
        });

        $("#modalCreCuenta").modal('show');
    } else {
        alertify.error("El registro no fue exitoso, intentar nuevamente.");
    }
}*/

async function showModalCreCuenta(idPedido) {
    let datos = new FormData();
    datos.append("idPedido", idPedido);

    let respuesta = await postFetchData(
        "ajaxcall/caja.ajax.php?funct=ajaxPedidosCerrados",
        [],
        datos
    );

    if (respuesta["success"] == true) {
        let datosConsulta = respuesta["data"];

        document.getElementById('pedidoForm').innerHTML = '';

        datosConsulta.forEach((pedido, index) => {
            let rowDiv = document.createElement('div');
            rowDiv.className = 'row mb-3';
            
            console.log(pedido.EstatusPlatillo);

            // Estilo especial si el estatusPlatillo es 4 (cancelado)
            let rowStyle = '';
            if (pedido.EstatusPlatillo == 4) {
                console.log("Entro en estatus platillo");
                rowStyle = 'bg-danger text-white'; // Clases de Bootstrap para resaltar en rojo
            }

            // Cambiar clase si el estatusPlatillo es 4
            let precioUPlatilloClass = pedido.EstatusPlatillo === 4 ? 'precioU-platilloCancelado' : 'precioU-platillo';

            let precioUPlatillo = pedido.precioPlatillo ?? 0;
            let cantidad = pedido.cantidad ?? 0;
            let precioPlatillo = precioUPlatillo * cantidad;
            let precioPlatilloEditable = (precioUPlatillo == 0) ? '' : 'readonly';

            rowDiv.innerHTML = `
                <div class="col-md-3 ${rowStyle}">
                    <label for="nombrePlatillo${index}" class="form-label">Nombre Platillo</label>
                    <input type="text" class="form-control" id="nombrePlatillo${index}" name="nombrePlatillo${index}" value="${pedido.nombrePlatillo}" readonly>
                </div>
                <div class="col-md-3 ${rowStyle}">
                    <label for="comentarioPlatillo${index}" class="form-label">Comentario Platillo</label>
                    <input type="text" class="form-control" id="comentarioPlatillo${index}" name="comentarioPlatillo${index}" value="${pedido.comentarioPlatillo}" readonly>
                </div>
                <div class="col-md-1 ${rowStyle}">
                    <label for="cantidad${index}" class="form-label">UD</label>
                    <input type="text" class="form-control cantidad" id="cantidad${index}" name="cantidad${index}" value="${cantidad}" readonly>
                </div>
                <div class="col-md-2 ${rowStyle}">
                    <label for="precioUPlatillo${index}" class="form-label">Precio UD</label>
                    <input type="text" class="form-control ${precioUPlatilloClass}" id="precioUPlatillo${index}" name="precioUPlatillo${index}" value="${precioUPlatillo}" ${precioPlatilloEditable}>
                </div>
                <div class="col-md-3 ${rowStyle}">
                    <label for="precioPlatillo${index}" class="form-label">Precio Platillo</label>
                    <input type="text" class="form-control precio-platillo" id="precioPlatillo${index}" name="precioPlatillo${index}" value="${precioPlatillo.toFixed(2)}" readonly>
                </div>
                <input type="hidden" id="idDetallePedido${index}" name="idDetallePedido${index}" value="${pedido.idDetallePedidos}">
                <input type="hidden" id="idPedido${index}" name="idPedido${index}" value="${pedido.idPedido}">
                <input type="hidden" id="idMesa${index}" name="idMesa${index}" value="${pedido.idMesa}">
                <input type="hidden" id="estatusPlatillo${index}" name="estatusPlatillo${index}" value="${pedido.EstatusPlatillo}">
            `;

            document.getElementById('pedidoForm').appendChild(rowDiv);
        });

        let totalDiv = document.createElement('div');
        totalDiv.className = 'row mt-3';
        totalDiv.innerHTML = `
            <div class="col-md-12">
                <label for="totalPrecio" class="form-label">Total Precio</label>
                <input type="text" class="form-control" id="totalPrecio" name="totalPrecio" value="0" readonly>
            </div>
        `;
        document.getElementById('pedidoForm').appendChild(totalDiv);

        function calcularTotal() {
            let total = 0;
            document.querySelectorAll('.precio-platillo').forEach(input => {
                let index = input.id.match(/\d+/)[0];
                let estatusPlatillo = document.getElementById(`estatusPlatillo${index}`).value;

                // Excluir los registros con estatusPlatillo = 4
                if (parseInt(estatusPlatillo) !== 4) {
                    let precio = parseFloat(input.value);
                    if (!isNaN(precio)) {
                        total += precio;
                    }
                }
            });
            document.getElementById('totalPrecio').value = total.toFixed(2);
        }

        calcularTotal();

        document.querySelectorAll('.precioU-platillo, .precioU-platilloCancelado').forEach(input => {
            input.addEventListener('input', () => {
                let index = input.id.match(/\d+/)[0];
                let cantidadInput = document.getElementById(`cantidad${index}`);
                let precioPlatilloInput = document.getElementById(`precioPlatillo${index}`);
                
                let cantidad = parseFloat(cantidadInput.value);
                let precioU = parseFloat(input.value);
                let precioT = cantidad * precioU;

                precioPlatilloInput.value = precioT.toFixed(2);
                calcularTotal();
            });
        });

        $("#modalCreCuenta").modal('show');
    } else {
        alertify.error("El registro no fue exitoso, intentar nuevamente.");
    }
}












// async function guardarCambios() {
//     // Aplicar validación al formulario con Validate.js
//     $("#pedidoForm").validate({
//         rules: {
//             ...getDynamicRules() // Reglas dinámicas para todos los `precioUPlatillo`
//         },
//         messages: {
//             ...getDynamicMessages() // Mensajes personalizados para los campos dinámicos
//         },
//         errorElement: "div",
//         errorClass: "invalid-feedback",
//         errorPlacement: function (error, element) {
//             // Insertar el mensaje de error justo después del campo de entrada
//             error.insertAfter(element);
//         },
//         highlight: function (element) {
//             $(element).addClass("is-invalid"); // Añadir clase de error al campo
//         },
//         unhighlight: function (element) {
//             $(element).removeClass("is-invalid"); // Remover clase de error si es válido
//         }
//     });

//     // Verificar si el formulario es válido
//     if (!$("#pedidoForm").valid()) {
//         return;
//     }

//     // Continuar con la ejecución si el formulario es válido
//     let datos = new FormData(document.getElementById("pedidoForm"));

//     let respuesta = await postFetchData(
//         "ajaxcall/caja.ajax.php?funct=ajaxGuardarCambios",
//         [],
//         datos
//     );

//     if (respuesta.success) {
//         Swal.fire({
//             position: "top-end",
//             icon: "success",
//             title: "Cambios guardados correctamente",
//             showConfirmButton: false,
//             timer: 1500,
//         });
//         setTimeout(async function () {
//             try {
//                 let datos2 = new FormData();
//                 datos2.append("idPedido0", datos.get("idPedido0"));

//                 let pdfResponse = await fetch(
//                     "ajaxcall/caja.ajax.php?funct=ajaxGenerarPDFByidPedido",
//                     {
//                         method: "POST",
//                         body: datos2
//                     }
//                 );

//                 if (pdfResponse.ok) {
//                     let pdfUrl = await pdfResponse.text();

//                     let iframe = document.createElement("iframe");
//                     iframe.style.position = "fixed";
//                     iframe.style.right = "0";
//                     iframe.style.bottom = "0";
//                     iframe.style.width = "0";
//                     iframe.style.height = "0";
//                     iframe.style.border = "none";
//                     iframe.src = pdfUrl;
//                     document.body.appendChild(iframe);

//                     iframe.onload = function () {
//                         iframe.contentWindow.print();
//                         setTimeout(
//                             () => document.body.removeChild(iframe),
//                             1000
//                         ); // Opcional, para limpiar el iframe después
//                     };
//                 } else {
//                     console.error("Error al generar el PDF.");
//                     Swal.fire({
//                         position: "top-end",
//                         icon: "error",
//                         title: "Error al generar el PDF",
//                         showConfirmButton: false,
//                         timer: 1500,
//                     });
//                 }
//             } catch (error) {
//                 console.error(
//                     "Error en la solicitud de generación de PDF:",
//                     error
//                 );
//                 Swal.fire({
//                     position: "top-end",
//                     icon: "error",
//                     title: "Error en la solicitud de generación de PDF",
//                     showConfirmButton: false,
//                     timer: 1500,
//                 });
//             }
//         }, 1000);
//     } else {
//         Swal.fire({
//             position: "top-end",
//             icon: "error",
//             title: "Error al guardar los cambios",
//             showConfirmButton: false,
//             timer: 1500,
//         });
//     }
// }

async function guardarCambios() {
    // Aplicar validación al formulario con Validate.js
    $("#pedidoForm").validate({
        rules: {
            ...getDynamicRules() // Reglas dinámicas para todos los `precioUPlatillo`
        },
        messages: {
            ...getDynamicMessages() // Mensajes personalizados para los campos dinámicos
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        errorPlacement: function (error, element) {
            // Insertar el mensaje de error justo después del campo de entrada
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass("is-invalid"); // Añadir clase de error al campo
        },
        unhighlight: function (element) {
            $(element).removeClass("is-invalid"); // Remover clase de error si es válido
        }
    });

    // Verificar si el formulario es válido
    if (!$("#pedidoForm").valid()) {
        console.error("El formulario no es válido. Verifica los campos.");
        return;
    }

    try {
        // Guardar cambios
        let datos = new FormData(document.getElementById("pedidoForm"));
        let respuesta = await postFetchData(
            "ajaxcall/caja.ajax.php?funct=ajaxGuardarCambios",
            [],
            datos
        );

        if (!respuesta.success) {
            console.error("Error al guardar los cambios:", respuesta.message || "Sin mensaje.");
            return;
        }

        console.log("Cambios guardados correctamente.");

        // Generar el ticket
        let datos2 = new FormData();
        datos2.append("idPedido0", datos.get("idPedido0"));

        let pdfResponse = await fetch(
            "ajaxcall/caja.ajax.php?funct=ajaxGenerarPDFByidPedido",
            {
                method: "POST",
                body: datos2
            }
        );

        // let pdfResponse2 = await fetch(
        //     "ajaxcall/caja.ajax.php?funct=ajaxGenerarPDFByidPedido",
        //     {
        //         method: "POST",
        //         body: datos2
        //     }
        // );

        if (!pdfResponse.ok) {
            console.error("Error al generar el ticket. Respuesta no OK.");
            return;
        }

        let pdfUrl = await pdfResponse.text();

        console.log("Ticket generado correctamente:", pdfUrl);

        // Mostrar Swal.fire solo si todo salió bien
        Swal.fire({
            position: "top-end",
            icon: "success",
            title: "Cambios guardados y ticket generado correctamente",
            showConfirmButton: false,
            timer: 1500,
        });

        setTimeout(function () {
            location.reload();
          }, 1000);

    } catch (error) {
        console.error("Error general:", error);
    }
}


async function guardarCambiosPed() {
    try {
        // Aplicar validación al formulario con Validate.js
        $("#pedidoFormPed").validate({
            rules: {
                ...getDynamicRulesPed() // Reglas dinámicas para los `precioUPlatilloPed`
            },
            messages: {
                ...getDynamicMessagesPed() // Mensajes personalizados para los campos dinámicos
            },
            errorElement: "div",
            errorClass: "invalid-feedback",
            errorPlacement: function (error, element) {
                error.insertAfter(element); // Insertar el mensaje de error justo después del campo de entrada
            },
            highlight: function (element) {
                $(element).addClass("is-invalid"); // Añadir clase de error al campo
            },
            unhighlight: function (element) {
                $(element).removeClass("is-invalid"); // Remover clase de error si es válido
            }
        });

        // Verificar si el formulario es válido
        if (!$("#pedidoFormPed").valid()) {
            console.log("El formulario no es válido. Verifica los campos.");
            return;
        }

        // Guardar cambios
        let datos = new FormData(document.getElementById("pedidoFormPed"));
        let respuesta = await postFetchData(
            "ajaxcall/caja.ajax.php?funct=ajaxGuardarCambiosPed",
            [],
            datos
        );

        if (!respuesta.success) {
            console.log("Error al guardar los cambios:", respuesta.message || "Sin mensaje.");
            return;
        }

        console.log("Cambios guardados correctamente:", respuesta);

        // Generar el ticket
        let datos2 = new FormData();
        datos2.append("idPedido0", datos.get("idPedidoPed0"));

        let pdfResponse = await fetch(
            "ajaxcall/caja.ajax.php?funct=ajaxGenerarPDFByidPedidoPed",
            {
                method: "POST",
                body: datos2
            }
        );

        if (!pdfResponse.ok) {
            console.log("Error al generar el ticket. Respuesta no OK.");
            return;
        }

        let pdfUrl = await pdfResponse.text();
        console.log("Ticket generado correctamente:", pdfUrl);

        // Mostrar mensaje de éxito
        /*Swal.fire({
            position: "top-end",
            icon: "success",
            title: "Cambios guardados y ticket generado correctamente",
            showConfirmButton: false,
            timer: 1500,
        });*/

        setTimeout(function () {
            window.location.href = "pedidoRapido";
        }, 1000);
    } catch (error) {
        if (typeof error === 'object' && error !== null && 'message' in error) {
            console.log("Error general:", error.message); // Si tiene un mensaje, lo muestra
        } else {
            console.log("Error general:", error); // Si no, imprime lo que sea que haya en error
        }
    }
    
}


// Reglas dinámicas para campos `precioUPlatilloPed`
function getDynamicRulesPed() {
    let rules = {};
    $(".precioU-platilloPed").each(function () {
        let index = $(this).attr("id").match(/\d+/)[0]; // Obtener el índice del campo
        let estatusPlatillo = $(`#estatusPlatilloPed${index}`).val(); // Obtener el estatus

        // Solo agregar reglas si el estatus no es 4
        if (parseInt(estatusPlatillo) !== 4) {
            rules[$(this).attr("name")] = {
                required: true,
                min: 1
            };
        }
    });
    return rules;
}
// Mensajes dinámicos para campos `precioUPlatilloPed`
function getDynamicMessagesPed() {
    let messages = {};
    $(".precioU-platilloPed").each(function () {
        let index = $(this).attr("id").match(/\d+/)[0]; // Obtener el índice del campo
        let estatusPlatillo = $(`#estatusPlatilloPed${index}`).val(); // Obtener el estatus

        // Solo agregar mensajes si el estatus no es 4
        if (parseInt(estatusPlatillo) !== 4) {
            messages[$(this).attr("name")] = {
                required: "El precio es obligatorio.",
                min: "El precio debe ser mayor a 0."
            };
        }
    });
    return messages;
}






// Reglas dinámicas para campos `precioUPlatillo`
function getDynamicRules() {
    let rules = {};
    $(".precioU-platillo").each(function () {
        let index = $(this).attr("id").match(/\d+/)[0]; // Obtener el índice del campo
        let estatusPlatillo = $(`#estatusPlatillo${index}`).val(); // Obtener el estatus

        // Solo agregar reglas si el estatus no es 4
        if (parseInt(estatusPlatillo) !== 4) {
            rules[$(this).attr("name")] = {
                required: true,
                min: 1
            };
        }
    });
    return rules;
}

// Mensajes dinámicos para campos `precioUPlatillo`
function getDynamicMessages() {
    let messages = {};
    $(".precioU-platillo").each(function () {
        let index = $(this).attr("id").match(/\d+/)[0]; // Obtener el índice del campo
        let estatusPlatillo = $(`#estatusPlatillo${index}`).val(); // Obtener el estatus

        // Solo agregar mensajes si el estatus no es 4
        if (parseInt(estatusPlatillo) !== 4) {
            messages[$(this).attr("name")] = {
                required: "El precio es obligatorio.",
                min: "El precio debe ser mayor a 0."
            };
        }
    });
    return messages;
}

// Aplicar el formato cuando el usuario escriba en el campo montoEntregado
document.getElementById("PagoCon").addEventListener("input", function (event) {
    let inputValue = event.target.value.replace(/,/g, ""); // Eliminar comas previas
    if (!isNaN(inputValue) && inputValue !== "") {
        event.target.value = formatNumberWithCommas(inputValue);
    }
});

async function showModalsaldarCuenta(idPedido, precioTotal) {
    $("#idPedido").val(idPedido);
    $("#precioTotal").val(formatNumberWithCommas(precioTotal));
    $("#modalSaldarCuenta").modal('show');

    // Selecciona los elementos necesarios
    let pagoConInput = document.getElementById('PagoCon');
    let precioTotalInput = document.getElementById('precioTotal');
    let cambioInput = document.getElementById('cambio');

    function calcularCambio() {
        let pagoCon = parseFloat(removeCommas(pagoConInput.value)) || 0;
        let precioTotal = parseFloat(removeCommas(precioTotalInput.value)) || 0;
        let cambio = pagoCon - precioTotal;
        cambioInput.value = formatNumberWithCommas(cambio >= 0 ? cambio : 0);
    }
    pagoConInput.addEventListener('input', calcularCambio);
}

/* Validar y saldar cuenta */
async function validarYSaldarCuenta() {
    // Verificar si el formulario es válido antes de proceder
    if (validateSaldarCuenta()) {
        await saldarCuenta();
    }
}

/* Validar formulario de saldar cuenta */
function validateSaldarCuenta() {
    // Agregar regla personalizada para validar que PagoCon >= precioTotal
    $.validator.addMethod("pagoConMayorQueTotal", function (value, element) {
        const precioTotal = parseFloat(removeCommas($("#precioTotal").val()));
        const pagoCon = parseFloat(removeCommas(value));
        return pagoCon >= precioTotal; // Validar que PagoCon sea mayor o igual a precioTotal
    }, "El monto de pago no puede ser menor que el total.");

    // Aplicar validación al formulario
    $("#formSaldarCuenta").validate({
        rules: {
            precioTotal: { 
                required: true, 
                number: true, 
                min: 1,
                normalizer: function(value) {
                    return removeCommas(value); // Eliminar comas antes de validar
                } // Cierre correcto de la función normalizer
            },

            PagoCon: { 
                required: true, 
                number: true, 
                min: 1,
                pagoConMayorQueTotal: true, // Usar la nueva regla personalizada
                normalizer: function(value) {
                    return removeCommas(value); // Eliminar comas antes de validar
                } // Cierre correcto de la función normalizer
            },
            
        },
        messages: {
            precioTotal: {
                required: "El total es obligatorio.",
                number: "Por favor, ingrese un número válido.",
                min: "El total debe ser mayor a 0."
            },
            PagoCon: {
                required: "El monto del pago es obligatorio.",
                number: "Por favor, ingrese un número válido.",
                min: "El monto del pago debe ser mayor a 0.",
                pagoConMayorQueTotal: "El monto de pago no puede ser menor que el total."
            },
            cambio: {
                required: "El cambio es obligatorio.",
                number: "Por favor, ingrese un número válido.",
                min: "El cambio no puede ser negativo."
            }
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        errorPlacement: function (error, element) {
            // Insertar el mensaje de error justo después del campo de entrada
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass('is-invalid'); // Añadir clase de error al campo
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid'); // Remover clase de error si es válido
        }
    });

    // Retornar si el formulario es válido o no
    return $("#formSaldarCuenta").valid();
}


async function saldarCuenta() {  
    let datos = new FormData();
    datos.append("idPlatillo", $("#idPlatillo").val());
    datos.append("idPedido", $("#idPedido").val());
    datos.append("precio_total", removeCommas($("#precioTotal").val()));
    datos.append("PagoCon", removeCommas($("#PagoCon").val()));
    datos.append("cantidad", $("#cantidad").val());
    datos.append("comentarios", $("#comentarios").val());
    datos.append("cambio", removeCommas($("#cambio").val()));
    datos.append("idCaja", $("#idCaja").val());
    datos.append("idUsuario", $("#idUsuario").val());
    datos.append("idTipoPago", $("#tipoPagoSelect").val());


    let respuesta = await postFetchData(
        "ajaxcall/caja.ajax.php?funct=ajaxSaldarCuenta",
        [],
        datos
      );

      if (respuesta.success) {
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: 'Cuenta saldada',
            showConfirmButton: false,
            timer: 1500,
        });
        setTimeout(function() {
            location.reload();
          }, 1000);
          
    } else {
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'Error al saldar cuenta',
            showConfirmButton: false,
            timer: 1500,
        });
    }
    
}



// Función para verificar si hay una caja abierta
async function verificarCajaAbierta(idUsuario) {
    let datos = new FormData();
    datos.append("idUsuario", idUsuario); // Asegúrate de que $idUsuario esté disponible en el contexto

    let respuesta = await postFetchData(
        "ajaxcall/caja.ajax.php?funct=ajaxVerificarCajaAbierta",
        [],
        datos
    );



    if (respuesta.success && respuesta.idCaja) {
        window.location.href = "caja?id=" + respuesta.idCaja;
    } else {
        // Mostrar modal para seleccionar una caja si no hay ninguna abierta
        //$('#modalSeleccionarCaja').modal('show');
        console.log("no hay caja abierta");
    }
}
// Aplicar el formato cuando el usuario escriba en el campo montoEntregado
document.getElementById("montoInicial").addEventListener("input", function (event) {
    let inputValue = event.target.value.replace(/,/g, ""); // Eliminar comas previas
    if (!isNaN(inputValue) && inputValue !== "") {
        event.target.value = formatNumberWithCommas(inputValue);
    }
  });


/* Validar y abrir caja */
async function validarYAbrirCaja() {
    if (validateAbrirCaja()) {
        await abrirCaja();
    }
}

/* Validar formulario de abrir caja */
function validateAbrirCaja() {
    $.validator.addMethod("montoMayorQueCero", function (value, element) {
        return parseFloat(value.replace(/,/g, '')) > 0; // Validar que el monto inicial sea mayor a 0
    }, "El monto inicial debe ser mayor a 0.");

    $("#formAbrirCaja").validate({
        rules: {
            montoInicial: {
                required: true,
                number: true,
                montoMayorQueCero: true
            }
        },
        messages: {
            montoInicial: {
                required: "El monto inicial es obligatorio.",
                number: "Por favor, ingrese un número válido.",
                montoMayorQueCero: "El monto inicial debe ser mayor a 0."
            }
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        errorPlacement: function (error, element) {
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        }
    });

    return $("#formAbrirCaja").valid();
}

/* Función para abrir caja con monto */
async function abrirCaja() {
    let montoSinComas = $("#montoInicial").val().replace(/,/g, ''); // Quitar comas antes de enviar
    let datos = new FormData();
    datos.append("idCaja", $("#idCajaSeleccionada").val());
    datos.append("montoInicial", montoSinComas);
    datos.append("idUsuario", $("#idUsuario").val());

    let respuesta = await postFetchData(
        "ajaxcall/caja.ajax.php?funct=ajaxAbrirCaja",
        [],
        datos
    );

    if (respuesta.success) {
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: 'Caja abierta exitosamente',
            showConfirmButton: false,
            timer: 1500,
        });
        setTimeout(function() {
            location.reload();
          }, 1000);
    } else {
        Swal.fire({
            position: 'top-end',
            icon: 'error',
            title: 'Error al abrir la caja',
            showConfirmButton: false,
            timer: 1500,
        });
    }

    // var idCaja = document.getElementById('idCajaSeleccionada').value;
    // var montoInicial = document.getElementById('montoInicial').value;

    // if (montoInicial) {
    //     window.location.href = 'caja.php?id=' + idCaja + '&montoInicial=' + montoInicial;
    // } else {
    //     alert('Por favor, ingresa un monto inicial.');
    // }
}


// Mantener la funcionalidad de capturar el id de la caja seleccionada
$('#modalMontoInicial').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var idCaja = button.data('id');
    var modal = $(this);
    modal.find('#idCajaSeleccionada').val(idCaja);
});



/*
async function solicitarCierreCaja(idUsuario, idCaja) {
    let datos = new FormData();
    datos.append("idUsuario", idUsuario);
    datos.append("idCaja", idCaja);

    let respuesta = await postFetchData("ajaxcall/caja.ajax.php?funct=ajaxSolicitarCorteCaja", [], datos);

    if (respuesta.success) {
        Swal.fire({
            title: 'Corte de Caja',
            html: `
                <div>
                    <label for="montoAEntregar">Monto a Entregar:</label>
                    <input type="number" id="montoAEntregar" class="swal2-input" value="${respuesta.montoT}" readonly>
                </div>
                <div>
                    <label for="montoEntregado">Monto Entregado:</label>
                    <input type="number" id="montoEntregado" class="swal2-input" placeholder="Ingrese el monto entregado" oninput="calcularDiferencia()">
                </div>
                <div>
                    <label for="saldoFaltante">Saldo Faltante:</label>
                    <input type="number" id="saldoFaltante" class="swal2-input" readonly>
                </div>
                <div>
                    <label for="saldoSobrante">Saldo Sobrante:</label>
                    <input type="number" id="saldoSobrante" class="swal2-input" readonly>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Confirmar',
            preConfirm: () => {
                let montoEntregado = parseFloat(document.getElementById('montoEntregado').value) || 0;
                let saldoFaltante = parseFloat(document.getElementById('saldoFaltante').value) || 0;
                let saldoSobrante = parseFloat(document.getElementById('saldoSobrante').value) || 0;

                return {
                    montoEntregado: montoEntregado,
                    saldoFaltante: saldoFaltante,
                    saldoSobrante: saldoSobrante
                };
            }
        }).then(async (result) => {
            if (result.isConfirmed) {
                datos.append("montoEntregado", result.value.montoEntregado);
                datos.append("saldoFaltante", result.value.saldoFaltante);
                datos.append("saldoSobrante", result.value.saldoSobrante);

                let cierreRespuesta = await postFetchData("ajaxcall/caja.ajax.php?funct=ajaxCerrarCaja", [], datos);

                if (cierreRespuesta.success) {
                    Swal.fire('Éxito', 'La caja ha sido cerrada correctamente', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire('Error', 'Hubo un problema al cerrar la caja', 'error');
                }
            }
        });
    } else {
        Swal.fire('Error', 'No se pudo obtener el monto total de la caja', 'error');
    }
}*/



/*
function calcularDiferencia() {
    let montoEntregado = parseFloat(document.getElementById('montoEntregado').value) || 0;
    let montoAEntregar = parseFloat(document.getElementById('montoAEntregar').value) || 0;
    let saldoFaltante = montoAEntregar > montoEntregado ? montoAEntregar - montoEntregado : 0;
    let saldoSobrante = montoEntregado > montoAEntregar ? montoEntregado - montoAEntregar : 0;

    document.getElementById('saldoFaltante').value = saldoFaltante.toFixed(2);
    document.getElementById('saldoSobrante').value = saldoSobrante.toFixed(2);
}*/


function mostrarModalAgregarGasto(cajaId) {
    document.getElementById('cajaId').value = cajaId;
    $('#modalAgregarGasto').modal('show');
}
/*
async function agregarGasto() {
    let form = document.getElementById('formAgregarGasto');
    let datos = new FormData(form);
    
    let respuesta = await fetch('ajaxcall/caja.ajax.php?funct=ajaxAgregarGasto', {
        method: 'POST',
        body: datos
    });
    
    let resultado = await respuesta.json();
    
    if (resultado.success) {
        Swal.fire('Éxito', 'Gasto agregado correctamente', 'success');
        setTimeout(() => {
            location.reload();
        }, 1500);
    } else {
        Swal.fire('Error', 'Hubo un problema al agregar el gasto', 'error');
    }
}*/


/* Aplicar formato al input mientras se escribe */
document.getElementById('gastoMonto').addEventListener('input', function (e) {
    let rawValue = e.target.value.replace(/,/g, ''); // Elimina comas existentes
    if (!isNaN(rawValue) && rawValue !== "") {
        e.target.value = formatNumberWithCommas(rawValue);
    }
});

/* Validar y agregar gasto */
async function validarYAgregarGasto() {
    // Verificar si el formulario es válido antes de agregar el gasto
    if (validateAgregarGasto()) {
      await agregarGasto();
    }
  }
  
  /* Validar formulario de agregar gasto */
  function validateAgregarGasto() {
    // Aplicar validación al formulario
    $("#formAgregarGasto").validate({
      rules: {
        gastoMonto: { required: true, number:true, min: 1, normalizer: function(value) {
                    return removeCommas(value); // Eliminar comas antes de validar
                } },
        gastoConcepto: { required: true, minlength: 3 }
      },
      messages: {
        gastoMonto: { 
          required: "El monto del gasto es obligatorio.",
          number: "Por favor, ingrese un número válido.",
          min: "El monto debe ser mayor a 0."
        },
        gastoConcepto: { 
          required: "El concepto del gasto es obligatorio.",
          minlength: "El concepto debe tener al menos 3 caracteres."
        }
      },
      errorElement: "div",
      errorClass: "invalid-feedback",
      errorPlacement: function (error, element) {
        // Insertar el mensaje de error justo después del campo de entrada
        error.insertAfter(element);
      },
      highlight: function (element) {
        $(element).addClass('is-invalid'); // Añadir clase de error al campo
      },
      unhighlight: function (element) {
        $(element).removeClass('is-invalid'); // Remover clase de error si es válido
      }
    });
  
    // Retornar si el formulario es válido o no
    return $("#formAgregarGasto").valid();
  }
  
  /* Función para agregar gasto */
  async function agregarGasto() {
      let form = document.getElementById('formAgregarGasto');
      let datos = new FormData(form);
      
    // Asegurar que el monto se envíe sin comas
    let montoInput = document.getElementById('gastoMonto');
    datos.set('gastoMonto', removeCommas(montoInput.value));
      let respuesta = await fetch('ajaxcall/caja.ajax.php?funct=ajaxAgregarGasto', {
          method: 'POST',
          body: datos
      });
      
      let resultado = await respuesta.json();
      
      
      if (resultado.success) {
          Swal.fire('Éxito', 'Gasto agregado correctamente', 'success');
          setTimeout(() => {
              location.reload();
          }, 1500);
      } else {
          Swal.fire('Error', 'Hubo un problema al agregar el gasto', 'error');
      }
  }
  


// Función para mostrar el modal de cierre de caja
async function mostrarModalSolicitarCierreCaja(idUsuario, idCaja) {
    let datos = new FormData();
    datos.append("idUsuario", idUsuario);
    datos.append("idCaja", idCaja);

    // Realiza la solicitud para obtener el monto a entregar
    let respuesta = await postFetchData("ajaxcall/caja.ajax.php?funct=ajaxSolicitarCorteCaja", [], datos);

    if (respuesta.success) {
        // Llenar los campos del modal con la información obtenida
        document.getElementById('idUsuarioCierre').value = idUsuario;
        document.getElementById('idCajaCierre').value = idCaja;
        document.getElementById('montoAEntregar').value = formatNumberWithCommas(respuesta.montoT);
        document.getElementById('fechaApertura').value = respuesta.fechaApertura;
        document.getElementById('montoInicial').value = respuesta.montoInicial;
        document.getElementById('Ttransferencia').value = respuesta.Ttransferencia;
        document.getElementById('Ttarjeta').value = respuesta.Ttarjeta;


        // Mostrar el modal
        $('#modalSolicitarCierreCaja').modal('show');
    } else {
        Swal.fire('Error', 'No se pudo obtener el monto total de la caja', 'error');
    }
}

// Mostrar el modal para solicitar el cierre de caja con los datos iniciales
async function mostrarModalCerrarCaja(idUsuario, idCaja) {
    let datos = new FormData();
    datos.append("idUsuario", idUsuario);
    datos.append("idCaja", idCaja);

    let respuesta = await postFetchData("ajaxcall/caja.ajax.php?funct=ajaxSolicitarCorteCaja", [], datos);

    if (respuesta.success) {
        // Asignar los valores recibidos al formulario del modal
        document.getElementById("montoAEntregar").value = respuesta.montoT;
        document.getElementById("idCajaCierre").value = idCaja;
        document.getElementById("idUsuarioCierre").value = idUsuario;

        // Mostrar el modal
        $('#modalSolicitarCierreCaja').modal('show');
    } else {
        Swal.fire('Error', 'No se pudo obtener el monto total de la caja', 'error');
    }
}

// Función para formatear números con comas como separadores de miles
function formatNumberWithCommas(value) {
    return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Función para eliminar las comas antes de enviar el dato al backend
function removeCommas(value) {
    return value.replace(/,/g, "");
}

// Aplicar el formato cuando el usuario escriba en el campo montoEntregado
document.getElementById("montoEntregado").addEventListener("input", function (event) {
    let inputValue = event.target.value.replace(/,/g, ""); // Eliminar comas previas
    if (!isNaN(inputValue) && inputValue !== "") {
        event.target.value = formatNumberWithCommas(inputValue);
    }
    calcularDiferencia(); // Asegurar que la diferencia se calcule correctamente
});

// Función para validar y cerrar caja con eliminación de comas antes del envío
async function validarYCerrarCaja() {
    // Validar el formulario antes de proceder
    if (validateCierreCaja()) {
        // Crear un nuevo FormData y agregar los datos necesarios
        let datos = new FormData();
        
        datos.append("idUsuario", document.getElementById("idUsuarioCierre").value);
        datos.append("idCaja", document.getElementById("idCajaCierre").value);
        datos.append("montoAEntregar", removeCommas(document.getElementById("montoAEntregar").value));
        datos.append("montoEntregado", removeCommas(document.getElementById("montoEntregado").value));
        datos.append("saldoFaltante", removeCommas(document.getElementById("saldoFaltante").value));
        datos.append("saldoSobrante", removeCommas(document.getElementById("saldoSobrante").value));
        datos.append("fechaApertura", document.getElementById("fechaApertura").value);
        datos.append("montoInicial", removeCommas(document.getElementById("montoInicial").value));
        datos.append("Ttransferencia", removeCommas(document.getElementById("Ttransferencia").value));
        datos.append("Ttarjeta", removeCommas(document.getElementById("Ttarjeta").value));

        // Mostrar confirmación si hay saldo faltante o sobrante
        let saldoFaltante = parseFloat(removeCommas(datos.get("saldoFaltante"))) || 0;
        let saldoSobrante = parseFloat(removeCommas(datos.get("saldoSobrante"))) || 0;

        if (saldoFaltante > 0 || saldoSobrante > 0) {
            let confirmMessage = saldoFaltante > 0
                ? `El saldo faltante es de $${saldoFaltante.toFixed(2)}. ¿Desea continuar?`
                : `El saldo sobrante es de $${saldoSobrante.toFixed(2)}. ¿Desea continuar?`;

            const confirmResult = await Swal.fire({
                title: 'Confirmación',
                text: confirmMessage,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, continuar',
                cancelButtonText: 'Cancelar'
            });

            if (!confirmResult.isConfirmed) {
                return; // Si el usuario no confirma, no continuar
            }
        }

        // Verificar los datos que se van a enviar
        console.log("Verificando datos a enviar:");
        for (let [key, value] of datos.entries()) {
            console.log(`${key}: ${value}`);
        }

        // Enviar datos para cerrar la caja si todo es válido
        try {
            let cierreRespuesta = await postFetchData("ajaxcall/caja.ajax.php?funct=ajaxCerrarCaja", [], datos);
            if (cierreRespuesta.success) {
                Swal.fire('Éxito', 'La caja ha sido cerrada correctamente', 'success');
                setTimeout(() => window.location.href = "cajas", 1500);
            } else {
                Swal.fire('Error', 'Hubo un problema al cerrar la caja', 'error');
            }
        } catch (error) {
            console.error('Error al cerrar la caja:', error);
            Swal.fire('Error', 'Ocurrió un error al procesar la solicitud', 'error');
        }
    }
}



// Validación del formulario de cierre de caja
function validateCierreCaja() {
    $("#formCierreCaja").validate({
        rules: {
            montoEntregado: {
                required: true,
                number: true, // Asegura que solo se acepten números
                min: 1,
                normalizer: function(value) {
                    return removeCommas(value); // Eliminar comas antes de validar
                }
            }
        },
        messages: {
            montoEntregado: {
                required: "Por favor, ingrese un monto válido.",
                min: "El monto entregado debe ser mayor a 0.",
                number: "Solo se permiten números." // Este es el mensaje cuando se ingresan letras
            }
        },
        errorElement: "div",
        errorClass: "invalid-feedback",
        errorPlacement: function (error, element) {
            // Insertar el mensaje de error justo después del campo de entrada
            error.insertAfter(element);
        },
        highlight: function (element) {
            $(element).addClass('is-invalid'); // Añadir clase de error al campo
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid'); // Remover clase de error si es válido
        }
    });

    // Retornar si el formulario es válido o no
    return $("#formCierreCaja").valid();
}

// Calcular la diferencia entre monto a entregar y monto entregado
function calcularDiferencia() {
    const montoAEntregar = parseFloat(removeCommas(document.getElementById('montoAEntregar').value)) || 0;
    const montoEntregado = parseFloat(removeCommas(document.getElementById('montoEntregado').value)) || 0;

    let saldoFaltante = 0;
    let saldoSobrante = 0;

    if (montoEntregado < montoAEntregar) {
        saldoFaltante = montoAEntregar - montoEntregado;
    } else if (montoEntregado > montoAEntregar) {
        saldoSobrante = montoEntregado - montoAEntregar;
    }

    // Aplicar formato con comas a los valores antes de mostrarlos en los inputs
    document.getElementById('saldoFaltante').value = saldoFaltante > 0 ? formatNumberWithCommas(saldoFaltante) : 0;
    document.getElementById('saldoSobrante').value = saldoSobrante > 0 ? formatNumberWithCommas(saldoSobrante) : 0;
}


/* Llamada para las notificaciones */
async function checkConfirmedAccounts() {
    try {
        let response = await fetch("ajaxcall/caja.ajax.php?funct=checkConfirmedAccounts");
        let data = await response.json();

        if (data.total > 0) {
            // Actualizar número en el menú lateral
            updateConfirmedAccountsNotification(data.total);

            // Mostrar notificación emergente siempre que haya cuentas confirmadas
            showConfirmedAccountsNotification(data.total);

        } else {
            // Si no hay cuentas confirmadas, oculta el badge
            updateConfirmedAccountsNotification(0);
        }
    } catch (error) {
        console.error("Error al obtener cuentas confirmadas:", error);
    }
}

/* Actualizar badge en el menú lateral */
function updateConfirmedAccountsNotification(count) {
    const confirmedAccountsNotificationText = document.getElementById('confirmedAccountsNotificationText');

    if (count > 0) {
        confirmedAccountsNotificationText.textContent = count;
        confirmedAccountsNotificationText.style.display = 'inline'; // Muestra el badge en el ícono
    } else {
        confirmedAccountsNotificationText.style.display = 'none'; // Oculta si no hay notificaciones
    }
}

/* Mostrar notificación emergente */
function showConfirmedAccountsNotification(count) {
    // Reproducir sonido de notificación
    let audio = new Audio('upload/sounds/notificacion.mp3'); // Cambia la ruta si el archivo está en otro lugar
    audio.play();

    // Mostrar notificación emergente con Toastr
    toastr.info('¡Tienes ' + count + ' cuentas confirmadas pendientes!', 'Notificación', {
        timeOut: 3000, // Duración en milisegundos
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right'
    });
}

// Llamar a la función inicialmente
checkConfirmedAccounts();

// Configurar intervalo para verificar cada 4 segundos
setInterval(checkConfirmedAccounts, 4000);




async function reinprimirTiket(idPedido) {
    try {
        let formData = new FormData();
        formData.append("idPedido", idPedido);

        let response = await fetch("ajaxcall/caja.ajax.php?funct=ajaxReimprimirTiket", {
            method: "POST",
            body: formData,
        });

        let result = await response.json();
       

        if (result===true) {
            Swal.fire({
                icon: "success",
                title: "Reimprimiendo Tiket...",
                showConfirmButton: false,
                timer: 1500,
            });
        } else {
            Swal.fire({
                icon: "error",
                title: "Error al reimprimir",
                text: result.msg || "Ocurrió un error al intentar reimprimir.",
            });
        }
    } catch (error) {
        console.error("Error:", error);
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudo completar la solicitud. Revisa la consola para más detalles.",
        });
    }
}

//funcion para ver los detalles de una caja 
function verDetalleHistorialCaja(idHistorialCaja, fechaApertura, fechaCierre, idHistorialCajaUsuario) {
    // Redireccionar a la vista con los parámetros en la URL
    window.location.href = "detalleHistorialCaja?idHistorialCaja=" + idHistorialCaja + "&fechaApertura=" + fechaApertura + "&fechaCierre=" + fechaCierre+ "&idHistorialCajaUsuario=" + idHistorialCajaUsuario;
}

$(document).ready(function() {
    // ...existing code...

    async function cargarTiposPago() {
        try {
            let response = await $.ajax({
                url: 'ajaxcall/caja.ajax.php?funct=ajaxObtenerTiposPago',
                method: 'GET'
            });
            let tiposPago = JSON.parse(response);
            let select = $('#tipoPagoSelect');
            select.empty();
            tiposPago.forEach(function(tipo) {
                let option = $('<option>', {
                    value: tipo.idcat_tipo_pago,
                    text: tipo.nombre
                });
                select.append(option);
            });
            select.val(1); // Set default value to 1 (efectivo)
        } catch (error) {
            console.error("Error al cargar tipos de pago:", error);
        }
    }

    window.showModalsaldarCuenta = async function(idPedido, precioTotal) {
    $("#idPedido").val(idPedido);
    $("#precioTotal").val(formatNumberWithCommas(precioTotal));
    await cargarTiposPago(); // Load payment types before showing the modal
    $("#modalSaldarCuenta").modal('show');

    // Selecciona los elementos necesarios
    let pagoConInput = document.getElementById('PagoCon');
    let precioTotalInput = document.getElementById('precioTotal');
    let cambioInput = document.getElementById('cambio');

    function calcularCambio() {
        let pagoCon = parseFloat(removeCommas(pagoConInput.value)) || 0;
        let precioTotal = parseFloat(removeCommas(precioTotalInput.value)) || 0;
        let cambio = pagoCon - precioTotal;
        // Modificación aquí: usas toFixed(2) para limitar a dos decimales
        let cambioFormateado = (cambio >= 0 ? cambio : 0).toFixed(2);
        cambioInput.value = formatNumberWithCommas(cambioFormateado);
    }
    pagoConInput.addEventListener('input', calcularCambio);
}
    // ...existing code...
});





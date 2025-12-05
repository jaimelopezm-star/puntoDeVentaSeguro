$(document).ready(function() {
    $('#tipoEntrega').change(function() {
        var tipoEntrega = $(this).val();
        if (tipoEntrega === 'domicilio') {
            $('#direccionGroup').show();  // Mostrar dirección si es envío a domicilio
        } else {
            $('#direccionGroup').hide();  // Ocultar dirección si es para llevar
        }
    });
});

function btnAgregarPedido() {
    window.location.href = "pedido";
}

function showModalAgregarPla(idPlatillo,nombrePlatillo, precio) {
    $("#modalDetalleAgrePlatillo").modal('show');
    $("#nombrePlatillo").val(nombrePlatillo);
    $("#idPlatillo").val(idPlatillo);
    $("#precioPlatillo").val(precio);
    
}

function showModalAgregarPlaPed(idPlatillo,nombrePlatillo, precio) {
  $("#modalDetalleAgrePlatilloPed").modal('show');
  $("#nombrePlatillo").val(nombrePlatillo);
  $("#idPlatillo").val(idPlatillo);
  $("#precioPlatillo").val(precio);
  
}


function showModalEditarPlatilloM(nombrePlatilloEdit,  idDetallePedidosEdit, cantidadEdit, comentarioPlaEdit) {
  $("#ModalEditarPlatilloM").modal('show');
  $("#idPedidoEdit").val(idDetallePedidosEdit);

  $("#nombrePlatilloEdit").val(nombrePlatilloEdit);
  $("#cantidadEdit").val(cantidadEdit);
  $("#comentariosEdit").val(comentarioPlaEdit);
  
}


// Función para validar el formulario y guardar el pedido
async function validarFormularioYguardarPedido(ids) {
  if (validatePedidoForm()) {
    await guardarPedido(ids);
  }
}

// Función de validación del formulario usando jQuery Validate
function validatePedidoForm() {
  // Agregar una regla de validación personalizada para la fecha y hora
  $.validator.addMethod("minDateTime", function(value, element) {
    // Obtener la fecha y hora actuales
    const now = new Date();
    const inputDate = new Date(value);

    // Validar que la fecha ingresada sea mayor o igual al momento actual
    return this.optional(element) || inputDate >= now;
  }, "La fecha y hora deben ser posteriores a la actual.");

  // Configuración de la validación con jQuery Validate
  $("#pedidoForm").validate({
    rules: {
      nombre: {
        required: true,
        minlength: 2
      },
      telefono: {
        required: true,
        digits: true,
        minlength: 10,
        maxlength: 10
      },
      tipoEntrega: {
        required: true
      },
      direccion: {
        required: function() {
          return $("#tipoEntrega").val() === "domicilio";
        },
        minlength: 5
      },
      fechaHoraEntrega: {
        required: true,
        date: true,
        minDateTime: true // Aplicar la nueva regla de validación personalizada
      }
    },
    messages: {
      nombre: {
        required: "Por favor, ingresa tu nombre",
        minlength: "El nombre debe tener al menos 2 caracteres"
      },
      telefono: {
        required: "Por favor, ingresa tu teléfono",
        digits: "El teléfono debe contener solo números",
        minlength: "El teléfono debe tener 10 dígitos",
        maxlength: "El teléfono debe tener 10 dígitos"
      },
      tipoEntrega: {
        required: "Por favor, selecciona el tipo de entrega"
      },
      direccion: {
        required: "Por favor, ingresa la dirección",
        minlength: "La dirección debe tener al menos 5 caracteres"
      },
      fechaHoraEntrega: {
        required: "Por favor, selecciona la fecha y hora de entrega",
        date: "Ingresa una fecha y hora válida",
        minDateTime: "La fecha y hora deben ser iguales o posteriores al momento actual"
      }
    },
    errorElement: "div",
    errorClass: "invalid-feedback",
    errorPlacement: function(error, element) {
      // Insertar el mensaje de error justo después del campo de entrada
      error.insertAfter(element);
    },
    highlight: function(element) {
      $(element).addClass('is-invalid'); // Añadir clase de error al campo
    },
    unhighlight: function(element) {
      $(element).removeClass('is-invalid'); // Remover clase de error si es válido
    }
  });

  // Devuelve verdadero si el formulario es válido
  let isValid = $("#pedidoForm").valid();
  console.log("Formulario válido:", isValid); // Para depuración
  return isValid;
}


async function guardarPedido(ids) {
    let nombre = $("#nombre").val();
    let telefono = $("#telefono").val();
    let tipoEntrega = $("#tipoEntrega").val();
    let direccion = tipoEntrega === "domicilio" ? $("#direccion").val() : "";
    let fechaHoraEntrega = $("#fechaHoraEntrega").val();
    let idUsuario = $("#idUsuarioInfP").val();

    if (!fechaHoraEntrega) {
        alertify.error("Por favor, selecciona la fecha y hora de entrega.");
        return;
    }

    let datos = new FormData();
    datos.append("nombre", nombre);
    datos.append("telefono", telefono);
    datos.append("tipoEntrega", tipoEntrega);
    datos.append("direccion", direccion);
    datos.append("horaEntrega", fechaHoraEntrega);  // Enviamos la fecha y hora combinadas
    datos.append("idUsuario", idUsuario);

    // Solo agregar los IDs si hay alguno
    if (ids && ids.length > 0) {
        datos.append("ids", ids);
    }

    let respuesta = await postFetchData("ajaxcall/pedidos.ajax.php?funct=ajaxGuardarPedido", [], datos);
    if (respuesta.success) {
        Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: 'Pedido guardado correctamente',
            showConfirmButton: false,
            timer: 1500
        });

        //console.log(respuesta);

        // Redirigir a la misma ruta con el ID del pedido
        // Redirigir a la misma ruta con el ID del pedido y el ID de datos del pedido
setTimeout(function() {
  window.location.href = `pedido?id=${respuesta.idDatosPedido}&idPedido=${respuesta.idPedido}`;
}, 1500);


        /*setTimeout(function() {
            window.location.href = `pedido?id=${respuesta.pedidoId}`;
        }, 1500);*/
    } else {
        alertify.error("Error al guardar el pedido.");
    }
}

/*Aqui es el de actualizar */
// Función para validar el formulario y actualizar el pedido
async function validarFormularioYactualizarPedido(idPedido, idPedidoRaiz, ids) {
  if (validatePedidoForm()) {
      await actualizarPedido(idPedido, idPedidoRaiz, ids);
  }
}

// Función para actualizar el pedido
async function actualizarPedido(idPedido, idPedidoRaiz, ids) {
  let nombre = $("#nombre").val();
  let telefono = $("#telefono").val();
  let tipoEntrega = $("#tipoEntrega").val();
  let direccion = tipoEntrega === "domicilio" ? $("#direccion").val() : "";
  let fechaHoraEntrega = $("#fechaHoraEntrega").val();
  let idUsuario = $("#idUsuarioInfP").val();

  if (!fechaHoraEntrega) {
      alertify.error("Por favor, selecciona la fecha y hora de entrega.");
      return;
  }

  let datos = new FormData();
  datos.append("idPedido", idPedido);
  datos.append("idPedidoRaiz", idPedidoRaiz);
  datos.append("nombre", nombre);
  datos.append("telefono", telefono);
  datos.append("tipoEntrega", tipoEntrega);
  datos.append("direccion", direccion);
  datos.append("horaEntrega", fechaHoraEntrega);  // Enviamos la fecha y hora combinadas
  datos.append("idUsuario", idUsuario);

  // Solo agregar los IDs si hay alguno
  if (ids && ids.length > 0) {
      datos.append("ids", ids);
  }

  let respuesta = await postFetchData("ajaxcall/pedidos.ajax.php?funct=ajaxActualizarPedido", [], datos);
  if (respuesta.success) {
      Swal.fire({
          position: 'top-end',
          icon: 'success',
          title: 'Pedido actualizado correctamente',
          showConfirmButton: false,
          timer: 1500
      });

      // Recargar la página con los valores actualizados
      setTimeout(function () {
        window.location.reload(); // Recarga la página actual
      }, 1500);
  } else {
      alertify.error("Error al actualizar el pedido.");
  }
}





// Función para confirmar los platillos del pedido
// async function confirmarPlatillo(ids, idPedido, idPedidoRaiz) {
//     console.log("ID Pedido:", idPedido); // Verifica si el ID del pedido se recibe correctamente.

//     if (!idPedido|| idPedido==0) {
//       Swal.fire({
//         icon: 'warning',
//         title: 'Por favor, llena la informacion del pedido.',
//         showConfirmButton: false,
//         timer: 2000
//     });
    
//         return;
//     }

//     const idsArray = ids.split(',');
//     const result = await Swal.fire({
//         title: "¿Estás seguro de que quieres confirmar los platillos?",
//         text: "Esta acción no se puede deshacer",
//         icon: "warning",
//         showCancelButton: true,
//         confirmButtonColor: "#3085d6",
//         cancelButtonColor: "#d33",
//         cancelButtonText: "Cancelar",
//         confirmButtonText: "Sí, confirmar!",
//     });

//     if (result.isConfirmed) {
//         let allSuccessful = true;

//         for (const id of idsArray) {
//             let datos = new FormData();
//             datos.append("idDetallePedidos", id);
//             datos.append("pedidoId", idPedido);
//             datos.append("idPedidoRaiz", idPedidoRaiz);

//             let respuesta = await postFetchData(
//                 "ajaxcall/pedidos.ajax.php?funct=ajaxConfirmarPlatilloPed",
//                 [],
//                 datos
//             );

//             if (!respuesta.success) {
//                 allSuccessful = false;
//                 break;
//             }
//         }

//         if (allSuccessful) {
//             Swal.fire({
//                 position: 'top-end',
//                 icon: 'success',
//                 title: 'Platillo(s) confirmado(s) correctamente',
//                 showConfirmButton: false,
//                 timer: 1500,
//             });
//             setTimeout(function() {
//                 location.reload();
//             }, 1000);
//         } else {
//             alertify.error("El registro no fue exitoso, intentar nuevamente.");
//         }
//     }
// }

// async function confirmarPlatillo(ids, idPedido, idPedidoRaiz) {
//   const idsArray = ids.split(',');

//   const result = await Swal.fire({
//     title: "¿Qué deseas hacer?",
//     text: "Selecciona una opción para confirmar los pedidos",
//     icon: "warning",
//     showCancelButton: true,
//     showDenyButton: true,
//     confirmButtonText: "Confirmar e Imprimir",
//     denyButtonText: "Solo Confirmar",
//     cancelButtonText: "Cancelar",
//     confirmButtonColor: "#3085d6",
//     denyButtonColor: "#28a745",
//     cancelButtonColor: "#d33",
//   });

//   if (result.isConfirmed || result.isDenied) {
//     let allSuccessful = true;

//     // Primera iteración para confirmar los platillos
//     for (const id of idsArray) {
//       let datos = new FormData();
//       datos.append("idDetallePedidos", id);
//       datos.append("idPedido", idPedido);
//       datos.append("idPedidoRaiz", idPedidoRaiz);

//       let respuesta = await postFetchData(
//         "ajaxcall/pedidos.ajax.php?funct=ajaxConfirmarPlatilloPed",
//         [],
//         datos
//       );

//       if (!respuesta.success) {
//         allSuccessful = false;
//         break;
//       }
//     }

//     if (allSuccessful) {
//       if (result.isConfirmed) {
//         // Si seleccionaron "Confirmar e Imprimir"
//         let confirmImpresion = new FormData();
//         confirmImpresion.append("idPedido", idPedidoRaiz);

//         let respuestaImpresion = await postFetchData(
//           "ajaxcall/pedidos.ajax.php?funct=ajaxConfirmarImpresion",
//           [],
//           confirmImpresion
//         );

//         if (respuestaImpresion.success) {
//           let allPrinted = true;

//           for (const id of idsArray) {
//             let datosRegistro = new FormData();
//             datosRegistro.append("idDetallePedidos", id);
//             datosRegistro.append("idPedido", idPedido);

//             let respuestaRegistro = await postFetchData(
//               "ajaxcall/mesa.ajax.php?funct=ajaxConfirmarRegistroImpreso",
//               [],
//               datosRegistro
//             );

//             if (!respuestaRegistro.success) {
//               allPrinted = false;
//               break;
//             }
//           }

//           if (allPrinted) {
//             Swal.fire({
//               position: "top-end",
//               icon: "success",
//               title: "Platillo Confirmado e Impreso Correctamente",
//               showConfirmButton: false,
//               timer: 1500,
//             });

//             setTimeout(function () {
//               location.reload();
//             }, 1000);
//           } else {
//             Swal.fire({
//               icon: "error",
//               title: "Error",
//               text: "Ocurrió un error al confirmar los registros impresos. Intenta nuevamente.",
//             });
//           }
//         } else {
//           Swal.fire({
//             icon: "error",
//             title: "Error",
//             text: "Ocurrió un error al confirmar la impresión. Intenta nuevamente.",
//           });
//         }
//       } else if (result.isDenied) {
//         // Si seleccionaron "Solo Confirmar"
//         Swal.fire({
//           position: "top-end",
//           icon: "success",
//           title: "Platillo Confirmado Correctamente",
//           showConfirmButton: false,
//           timer: 1500,
//         });

//         setTimeout(function () {
//           location.reload();
//         }, 1000);
//       }
//     } else {
//       Swal.fire({
//         icon: "error",
//         title: "Error",
//         text: "El registro no fue exitoso. Intenta nuevamente.",
//       });
//     }
//   }
// }


// Función principal que se encarga de confirmar los platillos y gestionar la impresión
async function confirmarPlatillo(ids, idPedido, idPedidoRaiz) {
  // Convertimos el string de IDs a un array de IDs
  const idsArray = ids.split(',');

  // Mostramos un cuadro de confirmación con tres opciones
  const result = await Swal.fire({
    title: "¿Qué deseas hacer?",
    text: "Selecciona una opción para confirmar los pedidos",
    icon: "warning",
    showCancelButton: true,
    showDenyButton: true,
    confirmButtonText: "Confirmar e Imprimir",
    denyButtonText: "Solo Confirmar",
    cancelButtonText: "Cancelar",
    confirmButtonColor: "#3085d6",
    denyButtonColor: "#28a745",
    cancelButtonColor: "#d33",
  });

  // Si el usuario confirma o deniega la opción
  if (result.isConfirmed || result.isDenied) {
    // Llamamos a la función que confirma los platillos
    let allSuccessful = await confirmarPlatillos(idsArray, idPedido, idPedidoRaiz);

    // Si todos los platillos se confirmaron correctamente
    if (allSuccessful) {
      // Si el usuario seleccionó "Confirmar e Imprimir"
      if (result.isConfirmed) {
        // Llamamos a la función para manejar la confirmación y la impresión
        await manejarConfirmacionImpresion(idsArray, idPedido, idPedidoRaiz, true);
      } else if (result.isDenied) {
        // Si el usuario seleccionó "Solo Confirmar", solo confirmamos, no imprimimos
        await manejarConfirmacionImpresion(idsArray, idPedido, idPedidoRaiz, false);
      }
    } else {
      // Si hubo un error en la confirmación de los platillos, mostramos un mensaje de error
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "El registro no fue exitoso. Intenta nuevamente.",
      });
    }
  }
}

// Función principal que se encarga de confirmar los platillos y gestionar la impresión
async function confirmarPlatillo(ids, idPedido, idPedidoRaiz) {
    // Convertimos el string de IDs a un array de IDs
    const idsArray = ids.split(',');

    // Mostramos un cuadro de confirmación con tres opciones al usuario
    const result = await Swal.fire({
        title: "¿Qué deseas hacer?",
        text: "Selecciona una opción para confirmar los pedidos",
        icon: "warning",
        showCancelButton: true, // Mostrar botón de Cancelar
        showDenyButton: true,   // Mostrar botón de "Solo Confirmar"
        confirmButtonText: "Confirmar e Imprimir",
        denyButtonText: "Solo Confirmar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: "#3085d6",
        denyButtonColor: "#28a745",
        cancelButtonColor: "#d33",
    });

    // Si el usuario decide confirmar o solo confirmar (no cancelar)
    if (result.isConfirmed || result.isDenied) {
        // --- PASO 1: Validar el inventario de TODOS los platillos de una vez ---
        // Preparamos los datos para la verificación de inventario
        let datosInventario = new FormData();
        datosInventario.append("idPedido", idPedido);
        // Enviamos el array de IDs de detalle de pedidos como un string JSON
        datosInventario.append("idsDetallePedidos", JSON.stringify(idsArray));

        // Realizamos la llamada AJAX al backend para verificar el inventario
        // Usamos el endpoint que tú mencionaste: "ajaxcall/mesa.ajax.php?funct=ajaxVerificarInventarioCompleto"
        let respuestaVerificacionInventario = await postFetchData(
            "ajaxcall/mesa.ajax.php?funct=ajaxVerificarInventarioCompleto",
            [],
            datosInventario
        );

        // Si la verificación de inventario NO fue exitosa (el backend reporta problemas de stock)
        if (!respuestaVerificacionInventario.success) {
            // Mostramos un mensaje de error específico del inventario
            Swal.fire({
                icon: "error",
                title: "Inventario Insuficiente",
                // Mostrar el mensaje detallado que viene del backend, o un mensaje genérico si no lo hay
                text: respuestaVerificacionInventario.msg || "No se pudo verificar el inventario o no hay suficiente stock. Intenta de nuevo.",
            });
            return; // Detenemos la ejecución de la función aquí, no se procede con la confirmación
        }

        // --- PASO 2: Si el inventario es suficiente, procedemos a confirmar los platillos individualmente ---
        // Llamamos a la función `confirmarPlatillos` para cambiar el estatus de cada platillo
        // (Esta función ahora asume que el inventario ya fue verificado y solo se encargará de la reducción y estatus)
        let allSuccessfulConfirm = await confirmarPlatillos(idsArray, idPedido, idPedidoRaiz);

        // Si todos los platillos se confirmaron correctamente (estatus y reducción de inventario)
        if (allSuccessfulConfirm) {
            // --- PASO 3: Manejar la confirmación de impresión o solo archivo ---
            // Si el usuario seleccionó "Confirmar e Imprimir"
            if (result.isConfirmed) {
                // Llamamos a la función para manejar la confirmación y la impresión (true para imprimir)
                await manejarConfirmacionImpresion(idsArray, idPedido, idPedidoRaiz, true);
            } else if (result.isDenied) {
                // Si el usuario seleccionó "Solo Confirmar", solo confirmamos (false para no imprimir)
                await manejarConfirmacionImpresion(idsArray, idPedido, idPedidoRaiz, false);
            }
        } else {
            // Si hubo un error durante la confirmación individual de los platillos
            // (esto ya no sería por inventario insuficiente, sino por otro problema en el backend)
            Swal.fire({
                icon: "error",
                title: "Error de Confirmación",
                text: "No todos los platillos pudieron ser confirmados. Intenta nuevamente.",
            });
        }
    }
}

// Función para confirmar los platillos de la lista (cambia estatus y reduce inventario)
// Esta función ahora asume que la verificación de inventario ya se realizó exitosamente.
async function confirmarPlatillos(idsArray, idPedido, idPedidoRaiz) {
    let allSuccessful = true;

    // Iteramos sobre cada platillo en el array de IDs de detalle de pedido
    for (const id of idsArray) {
        let datos = new FormData();
        datos.append("idDetallePedidos", id);
        datos.append("idPedido", idPedido);
        datos.append("idPedidoRaiz", idPedidoRaiz);
        // Si 'id' es el idDetallePedidos, y necesitas el idPlatillo por separado,
        // asegúrate de que este 'id' sea realmente el idPlatillo o que el backend lo obtenga.
        // Si el backend ya lo puede obtener de idDetallePedidos, esta línea puede ser redundante.
        datos.append("idPlatillo", id); // Revisa si esto es correcto en tu lógica

        // Enviamos los datos para confirmar el platillo (cambiar estatus y reducir inventario)
        let respuesta = await postFetchData(
            "ajaxcall/pedidos.ajax.php?funct=ajaxConfirmarPlatilloPed",
            [],
            datos
        );

        // Si alguna respuesta de confirmación individual falla
        if (!respuesta.success) {
            allSuccessful = false; // Marcamos que hubo un error
            // Opcional: podrías mostrar un Swal.fire aquí si quieres un mensaje específico
            // para cada falla individual, aunque el Swal final en confirmarPlatillo ya cubre esto.
            break; // Salimos del bucle si un platillo no se pudo confirmar
        }
    }

    // Devolvemos si la confirmación fue exitosa para todos los platillos
    return allSuccessful;
}

// Función para manejar la confirmación de los platillos y la impresión (según el tipo)
// Permanece SIN CAMBIOS.
async function manejarConfirmacionImpresion(idsArray, idPedido, idPedidoRaiz, imprimir) {
    // Preparamos los datos para confirmar la impresión o archivo de impresión
    let confirmImpresion = new FormData();
    confirmImpresion.append("idPedido", idPedidoRaiz); // Usamos idPedidoRaiz aquí

    // Realizamos la solicitud para confirmar la impresión o solo archivo
    let respuestaImpresion = await postFetchData(
        imprimir ? "ajaxcall/pedidos.ajax.php?funct=ajaxConfirmarImpresion" : "ajaxcall/pedidos.ajax.php?funct=ajaxConfirmarArchivoImpresion",
        [],
        confirmImpresion
    );

    // Confirmamos el cambio de estatus del pedido general (usando mesa.ajax.php)
    let respuestaEditarPedidoEstatus1 = await postFetchData(
        "ajaxcall/mesa.ajax.php?funct=ajaxEditarPedidoEstatus1",
        [],
        confirmImpresion
    );

    // Si la confirmación de la impresión/archivo fue exitosa
    if (respuestaImpresion.success) {
        // Confirmamos los registros de impresión de los platillos individualmente
        let allPrinted = await confirmarRegistrosImpresos(idsArray, idPedido);

        // Si todos los platillos fueron confirmados como impresos/registrados
        if (allPrinted) {
            // Mostramos un mensaje de éxito general
            Swal.fire({
                position: "top-end",
                icon: "success",
                title: imprimir ? "Platillo Confirmado e Impreso Correctamente" : "Platillo Confirmado Correctamente",
                showConfirmButton: false,
                timer: 1500,
            });

            // Recargamos la página después de un breve retraso
            setTimeout(function () {
                location.reload();
            }, 1000);
        } else {
            // Si hubo un error al confirmar los registros impresos
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "Ocurrió un error al confirmar los registros impresos. Intenta nuevamente.",
            });
        }
    } else {
        // Si hubo un error al confirmar la impresión o archivo de impresión (la primera llamada)
        Swal.fire({
            icon: "error",
            title: "Error",
            text: `Ocurrió un error al ${imprimir ? "confirmar la impresión" : "confirmar el archivo de impresión"}. Intenta nuevamente.`,
        });
    }
}


// Función para confirmar que cada platillo se haya registrado correctamente como impreso
async function confirmarRegistrosImpresos(idsArray, idPedido) {
  let allPrinted = true;

  // Iteramos sobre cada platillo en el array de IDs
  for (const id of idsArray) {
    let datosRegistro = new FormData();
    datosRegistro.append("idDetallePedidos", id);
    datosRegistro.append("idPedido", idPedido);

    // Enviamos los datos para confirmar el registro de impresión
    let respuestaRegistro = await postFetchData(
      "ajaxcall/mesa.ajax.php?funct=ajaxConfirmarRegistroImpreso",
      [],
      datosRegistro
    );

    // Si alguna respuesta falla, paramos y marcamos que hubo un error
    if (!respuestaRegistro.success) {
      allPrinted = false;
      break;
    }
  }

  // Devolvemos si todos los registros de impresión fueron exitosos
  return allPrinted;
}



// Mostrar/Ocultar campo de dirección basado en el tipo de entrega seleccionado
$("#tipoEntrega").on("change", function() {
  if ($(this).val() === "domicilio") {
    $("#direccionGroup").show();
    $("#direccion").attr("required", true);
  } else {
    $("#direccionGroup").hide();
    $("#direccion").attr("required", false);
  }
});
  



/*********************************************************************** /  
 * 
 *  
 * *******************Estos son para la vista de Pedido*****************
 * 
 * 
  /*********************************************************************/

// Función para validar el formulario y agregar el platillo
async function validarYAgregarPlatilloPedido() {
  if (validateFormAgregarPlatillo()) {
    await agregarPlatilloPedido();
  }
}

// Función de validación del formulario usando jQuery Validate
function validateFormAgregarPlatillo() {
  // Configuración de la validación con jQuery Validate
  $("#modalDetalleAgrePlatilloPed form").validate({
    rules: {
      cantidad: {
        required: true,
        number: true,
        min: 1
      },
    },
    messages: {
      cantidad: {
        required: "Por favor, ingresa la cantidad",
        number: "La cantidad debe ser un número válido",
        min: "La cantidad debe ser al menos 1"
      },
    },
    errorElement: "div",
    errorClass: "invalid-feedback",
    errorPlacement: function(error, element) {
      // Insertar el mensaje de error justo después del campo de entrada
      error.insertAfter(element);
    },
    highlight: function(element) {
      $(element).addClass('is-invalid'); // Añadir clase de error al campo
    },
    unhighlight: function(element) {
      $(element).removeClass('is-invalid'); // Remover clase de error si es válido
    }
  });

  // Devuelve verdadero si el formulario es válido
  return $("#modalDetalleAgrePlatilloPed form").valid();
}

// Función para agregar el platillo al backend
async function agregarPlatilloPedido() {//este es 2 
  let datos = new FormData();
  datos.append("idPlatillo", $("#idPlatillo").val());
  datos.append("cantidad", $("#cantidad").val());
  datos.append("precioPlatillo", $("#precioPlatillo").val());
  datos.append("comentarios", $("#comentarios").val());
  datos.append("idUsuario", $("#idUsuario").val());
  datos.append("idMesa", $("#idMesa").val());

  datos.append("idPedido", $("#idPedido").val());
  datos.append("idDatos_pedido", $("#idDatos_pedido").val());



  let respuesta = await postFetchData(
    "ajaxcall/pedidos.ajax.php?funct=ajaxAgregarPlatilloPedido",
    [],
    datos
  );

  if (respuesta["success"] == 1) {
    Swal.fire({
      position: 'top-end',
      icon: 'success',
      title: 'Platillo Agregado Correctamente',
      showConfirmButton: false,
      timer: 1500,
    });
    setTimeout(function () {
      location.reload();
  }, 1500);
  } else {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'El registro no fue exitoso, intente nuevamente.'
    });
  }
}


// Función para validar el formulario y editar el platillo
async function validarYEditarPlatilloMesa() {
  if (validateFormEditarPlatilloMesa()) {
    await editarPlatilloMesa();
  }
}

// Función de validación del formulario usando jQuery Validate
function validateFormEditarPlatilloMesa() {
  // Configuración de la validación con jQuery Validate
  $("#ModalEditarPlatilloM form").validate({
    rules: {
      cantidadEdit: {
        required: true,
        number: true,
        min: 1
      },
      comentariosEdit: {
        required: true,
        minlength: 5
      }
    },
    messages: {
      cantidadEdit: {
        required: "Por favor, ingresa la cantidad",
        number: "La cantidad debe ser un número válido",
        min: "La cantidad debe ser al menos 1"
      },
      comentariosEdit: {
        required: "Por favor, ingresa un comentario",
        minlength: "El comentario debe tener al menos 5 caracteres"
      }
    },
    errorElement: "div",
    errorClass: "invalid-feedback",
    errorPlacement: function(error, element) {
      // Insertar el mensaje de error justo después del campo de entrada
      error.insertAfter(element);
    },
    highlight: function(element) {
      $(element).addClass('is-invalid'); // Añadir clase de error al campo
    },
    unhighlight: function(element) {
      $(element).removeClass('is-invalid'); // Remover clase de error si es válido
    }
  });

  // Devuelve verdadero si el formulario es válido
  return $("#ModalEditarPlatilloM form").valid();
}

// Función para editar el platillo en el backend
async function editarPlatilloMesa() {
  let datos = new FormData();
  datos.append("idDetallePedidos", $("#idPedidoEdit").val());
  datos.append("cantidad", $("#cantidadEdit").val());
  datos.append("comentarioPlatillo", $("#comentariosEdit").val());

  // Enviar los datos al backend
  let respuesta = await postFetchData(
    "ajaxcall/mesa.ajax.php?funct=ajaxEditarPlatilloMesa",
    [],
    datos
  );

  // Verificar la respuesta del servidor
  if (respuesta.success == 1) {
    Swal.fire({
      position: 'top-end',
      icon: 'success',
      title: 'Platillo Editado Correctamente',
      showConfirmButton: false,
      timer: 1500,
    });
    setTimeout(function() {
      location.reload();
    }, 1000);
  } else {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'El registro no fue exitoso, intente nuevamente.'
    });
  }
}


async function confirmarMesaJSPed(ids, idsCambiarStatus, idPedido) {
  const idsArray = ids.split(',');
  const idsArrayCamStatu = idsCambiarStatus.split(',');

  const result = await swal.fire({
      title: "¿Estás seguro que quieres confirmar la mesa?",
      text: "Esta acción no se puede deshacer",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      cancelButtonText: "Cancelar",
      confirmButtonText: "Sí, confirmar!",
  });

  if (result.isConfirmed) {
      let allSuccessful = true;

      // Proceso de eliminación
      for (const id of idsArray) {
          let datos = new FormData();
          datos.append("idDetallePedidos", id);

          let respuesta = await postFetchData(
              "ajaxcall/mesa.ajax.php?funct=ajaxEliminarPlaNoConf",
              [],
              datos
          );

          if (!respuesta.success) {
              allSuccessful = false;
              break;
          }
      }

      // Proceso de confirmación
      for (const idCs of idsArrayCamStatu) {
          let datos = new FormData();
          datos.append("idDetallePedidos", idCs);

          let respuesta = await postFetchData(
              "ajaxcall/mesa.ajax.php?funct=ajaxConfirmarPlatilloM",
              [],
              datos
          );

          if (!respuesta.success) {
              allSuccessful = false;
              break;
          }
      }

      if (allSuccessful) {
          let datosCM = new FormData();
          datosCM.append("idPedido", idPedido);

          let confirmarMesa = await postFetchData(
              "ajaxcall/mesa.ajax.php?funct=ajaxConfirmarM",
              [],
              datosCM
          );

          if (!confirmarMesa.success) {
              allSuccessful = false;
          }

          if (allSuccessful) {
              let datos = new FormData();
              datos.append("idPedido", idPedido);

              let respuesta = await postFetchData(
                  "ajaxcall/caja.ajax.php?funct=ajaxPedidosCerrados",
                  [],
                  datos
              );

              if (respuesta.success === true) {
                  let datosConsulta = respuesta.data;
                  console.log(datosConsulta);

                  document.getElementById('pedidoFormPed').innerHTML = '';

                  datosConsulta.forEach((pedido, index) => {
                      let rowDiv = document.createElement('div');
                      rowDiv.className = 'row mb-3';

                      let rowStyle = '';
                      if (pedido.EstatusPlatillo == 4) {
                          rowStyle = 'bg-danger text-white';
                      }

                        let precioUPlatilloClass = pedido.EstatusPlatillo === 4
                            ? 'precioU-platilloCanceladoPed'
                            : 'precioU-platilloPed';

                      let precioUPlatillo = pedido.precioPlatillo ?? 0;
                      let cantidad = pedido.cantidad ?? 0;
                      let precioPlatillo = precioUPlatillo * cantidad;
                      let precioPlatilloEditable = (precioUPlatillo == 0) ? '' : 'readonly';

                      rowDiv.innerHTML = `
                          <div class="col-md-3 ${rowStyle}">
                              <label for="nombrePlatilloPed${index}" class="form-label">Nombre Platillo</label>
                              <input type="text" class="form-control" id="nombrePlatilloPed${index}" name="nombrePlatilloPed${index}" value="${pedido.nombrePlatillo}" readonly>
                          </div>
                          <div class="col-md-3 ${rowStyle}">
                              <label for="comentarioPlatilloPed${index}" class="form-label">Comentario</label>
                              <input type="text" class="form-control" id="comentarioPlatilloPed${index}" name="comentarioPlatilloPed${index}" value="${pedido.comentarioPlatillo}" readonly>
                          </div>
                          <div class="col-md-1 ${rowStyle}">
                              <label for="cantidadPed${index}" class="form-label">UD</label>
                              <input type="text" class="form-control cantidadPed" id="cantidadPed${index}" name="cantidadPed${index}" value="${cantidad}" readonly>
                          </div>
                          <div class="col-md-2 ${rowStyle}">
                              <label for="precioUPlatilloPed${index}" class="form-label">Precio UD</label>
                              <input type="text" class="form-control ${precioUPlatilloClass}" id="precioUPlatilloPed${index}" name="precioUPlatilloPed${index}" value="${precioUPlatillo}" ${precioPlatilloEditable}>
                          </div>
                          <div class="col-md-3 ${rowStyle}">
                              <label for="precioPlatilloPed${index}" class="form-label">Precio Platillo</label>
                              <input type="text" class="form-control precio-platilloPed" id="precioPlatilloPed${index}" name="precioPlatilloPed${index}" value="${precioPlatillo.toFixed(2)}" readonly>
                          </div>
                          <input type="hidden" id="idDetallePedidoPed${index}" name="idDetallePedidoPed${index}" value="${pedido.idDetallePedidos}">
                          <input type="hidden" id="idPedidoPed${index}" name="idPedidoPed${index}" value="${pedido.idPedido}">
                          <input type="hidden" id="idMesaPed${index}" name="idMesaPed${index}" value="${pedido.idMesa}">
                          <input type="hidden" id="estatusPlatilloPed${index}" name="estatusPlatilloPed${index}" value="${pedido.EstatusPlatillo}">
                      `;

                      document.getElementById('pedidoFormPed').appendChild(rowDiv);
                  });

                  let totalDiv = document.createElement('div');
                  totalDiv.className = 'row mt-3';
                  totalDiv.innerHTML = `
                      <div class="col-md-12">
                          <label for="totalPrecioPed" class="form-label">Total Precio</label>
                          <input type="text" class="form-control" name="totalPrecioPed" id="totalPrecioPed" value="0" readonly>
                      </div>
                  `;
                  document.getElementById('pedidoFormPed').appendChild(totalDiv);

                  function calcularTotal() {
                      let total = 0;
                      document.querySelectorAll('.precio-platilloPed').forEach(input => {
                          let index = input.id.match(/\d+/)[0];
                          let estatusPlatillo = document.getElementById(`estatusPlatilloPed${index}`).value;

                          // Excluir los registros con estatusPlatillo = 4
                          if (parseInt(estatusPlatillo) !== 4) {
                              let precio = parseFloat(input.value);
                              if (!isNaN(precio)) {
                                  total += precio;
                              }
                          }
                      });
                      document.getElementById('totalPrecioPed').value = total.toFixed(2);
                  }

                  calcularTotal();

                    // Agregar event listeners para los campos de "Precio UD"
                    document.querySelectorAll('.precioU-platilloPed, .precioU-platilloCanceladoPed').forEach(input => {
                        input.addEventListener('input', () => {
                            let index = input.id.match(/\d+/)[0];
                            let cantidadInput = document.getElementById(`cantidadPed${index}`);
                            let precioPlatilloInput = document.getElementById(`precioPlatilloPed${index}`);
                            
                            let cantidad = parseFloat(cantidadInput.value);
                            let precioU = parseFloat(input.value);
                            let precioT = cantidad * precioU;

                          precioPlatilloInput.value = precioT.toFixed(2);
                          calcularTotal();
                      });
                  });

                  $('#modalCreCuentaPed').modal('show');
              }
          }
      }
  }
}


// $("#selectPlatilloPed").on("change", async function () {
//   const select = $(this);
//   const selected = select.find("option:selected");

//   const idPlatillo = selected.val();
//   const nombrePlatillo = selected.data("nombre");
//   const precioPlatillo = selected.data("precio");
//   const idUsuario = $("#idUsuario").val();
//   const idMesa = $("#idMesa").val(); // Usar el ID de la mesa actual

//   if (idPlatillo === "") return;

//   // Mostrar spinner en el select (asumiendo que tienes una función showSpinner)
//   showSpinner(this);

//   // Guardar estado original en caso de error
//   const originalValue = select.val();

//   try {
//     let datos = new FormData();
//     datos.append("idPlatillo", idPlatillo);
//     datos.append("cantidad", 1); // valor por defecto
//     datos.append("precioPlatillo", precioPlatillo);
//     datos.append("comentarios", "");
//     datos.append("idUsuario", idUsuario);
//     datos.append("idMesa", idMesa);
//     datos.append("idPedido", $("#idPedido").val());
//     datos.append("idDatos_pedido", $("#idDatos_pedido").val());

//     const response = await fetch("ajaxcall/pedidos.ajax.php?funct=ajaxAgregarPlatilloPedido", {
//       method: "POST",
//       body: datos,
//     });

//     if (!response.ok) {
//       const error = await response.text();
//       throw new Error(error);
//     }

//     const respuesta = await response.json();

//     if (respuesta["success"] != 1) {
//       throw new Error(respuesta["msg"] || "No se pudo agregar el platillo.");
//     }

//     // ✅ Platillo agregado exitosamente
//     Swal.fire({
//       position: 'top-end',
//       icon: 'success',
//       title: 'Platillo Agregado',
//       showConfirmButton: false,
//       timer: 500,
//     });

//     select.val("").trigger("change"); // limpiar el select

//     // Construir la nueva fila para la tabla de pedidos
//     const nuevaFila = `
//       <tr>
//         <td>${nombrePlatillo}</td>
//         <td>
//           <div class="input-group input-group-sm">
//             <div class="input-group-prepend">
//               <button class="btn btn-danger btn-sm" onclick="cambiarCantidadPed('${respuesta["idDetalle"]}', -1)">
//                 <i class="fas fa-minus"></i>
//               </button>
//             </div>
//              <input type="text" class="form-control text-center" value="1" readonly style="max-width: 40px;" data-detalle-id="${respuesta["idDetalle"]}">
//             <div class="input-group-append">
//               <button class="btn btn-success btn-sm" onclick="cambiarCantidadPed('${respuesta["idDetalle"]}', 1)">
//                 <i class="fas fa-plus"></i>
//               </button>
//             </div>
//           </div>
//         </td>
//         <td>
//           <input
//             type="text"
//             class="form-control form-control-sm comentario-input"
//             value=""
//             onchange="actualizarComentario('${respuesta["idDetalle"]}', this.value)">
//         </td>
//         <td>$${parseFloat(precioPlatillo).toFixed(2)}</td>
//         <td>
//           <div class="btn-group">
//             <button class="btn btn-danger" onclick="eliminarPlatilloMesa('${respuesta["idDetalle"]}')">
//               <i class="fa-solid fa fa-trash"></i>
//             </button>
//             <button class="btn btn-warning" data-toggle="modal" data-target="#modalEditarPlatilloPedido" onclick="showModalEditarPlatilloPedidoM('${nombrePlatillo}', '${respuesta["idDetalle"]}', '1', '')">
//               <i class="fa-solid fa fa-pen"></i>
//             </button>
//           </div>
//         </td>
//       </tr>
//     `;

//     // Agregar correctamente a DataTable o tabla normal (asumiendo que tienes una tabla con la clase 'tablaPedidos')
//     const tablaPedidos = $('.tablaPedidos').DataTable();

//     if (tablaPedidos) {
//       tablaPedidos.row.add($(nuevaFila)).draw(false);
//     } else {
//       const tablaComandaPedidos = document.querySelector('.tablaPedidos tbody');
//       if (tablaComandaPedidos) {
//         tablaComandaPedidos.insertAdjacentHTML('beforeend', nuevaFila);
//       } else {
//         throw new Error('No se encontró el tbody de la tabla .tablaPedidos');
//       }
//     }
    

//     actualizarTotalCuentaP(); // ✅ (Asumiendo que esta función actualiza el total del pedido)
//         // 👇 Nuevo código para mostrar el botón
//     if ($("#idPedido").val() && $('.tablaPedidos tbody tr').length > 0) {
//       $("button[name='confirmarPedidosP']").show();
//     }

//   } catch (error) {
//     // Si falla, restaurar select y alertar
//     select.val(originalValue).trigger("change");
//     Swal.fire({
//       icon: "error",
//       title: "Error al agregar platillo",
//       text: error.message || "Error de conexión. Intenta nuevamente.",
//     });
//   } finally {
//     hideSpinner(this); // Siempre ocultar spinner (asumiendo que tienes una función hideSpinner)
//   }
// });





// function actualizarTotalCuentaP() {
//   let total = 0;

//   // Procesar la primera tabla (Pedidos Pendientes)
//   const tablaPedidos = document.querySelector('.tablaPedidos tbody');
//   if (tablaPedidos) {
//     const filasPedidos = tablaPedidos.querySelectorAll('tr');
//     filasPedidos.forEach(fila => {
//       const inputCantidad = fila.querySelector('input[type="text"]');
//       const tdPrecioUnitario = fila.querySelector('td:nth-child(4)');

//       if (inputCantidad && tdPrecioUnitario) {
//         const cantidad = parseInt(inputCantidad.value);
//         const precioUnitarioTexto = tdPrecioUnitario.textContent.replace('$', '').trim();
//         const precioUnitario = parseFloat(precioUnitarioTexto === 'Precio variable' ? 0 : precioUnitarioTexto);
//         total += cantidad * precioUnitario;
//       }
//     });
//   }

//   // Procesar la segunda tabla (Platillos Confirmados)
//   const tablaConfirmadosBody = document.querySelector('.tablaConfirmadosP tbody'); // Seleccionamos la segunda tabla por su nueva clase
//   if (tablaConfirmadosBody) {
//     const filasConfirmados = tablaConfirmadosBody.querySelectorAll('tr');
//     filasConfirmados.forEach(fila => {
//       const tdCantidad = fila.querySelector('td:nth-child(2)');
//       const tdPrecioUnitario = fila.querySelector('td:nth-child(4)');

//       if (tdCantidad && tdPrecioUnitario) {
//         const cantidadTexto = tdCantidad.textContent.trim();
//         const cantidad = parseInt(cantidadTexto);
//         const precioUnitarioTexto = tdPrecioUnitario.textContent.replace('$', '').trim();
//         const precioUnitario = parseFloat(precioUnitarioTexto === 'Precio variable' ? 0 : precioUnitarioTexto);

//         if (!isNaN(cantidad) && !isNaN(precioUnitario)) {
//           total += cantidad * precioUnitario;
//         } else {
//           console.warn("Cantidad o precio unitario no válido encontrado en la tabla de confirmados:", cantidad, precioUnitario);
//         }
//       }
//     });
//   } else {
//     console.warn("No se encontró la tabla de platillos confirmados para calcular el total.");
//   }

//   const elementoTotal = document.getElementById('totalCuentaP');
//   if (elementoTotal) {
//     elementoTotal.textContent = `$${total.toFixed(2)}`;
//   } else {
//     console.warn('No se encontró el elemento con ID totalCuenta para mostrar el total.');
//   }
// }

// document.addEventListener('DOMContentLoaded', actualizarTotalCuentaP);



// function actualizarTotalCuentaP() {
//   let total = 0;

//   // Procesar la primera tabla (Pedidos Pendientes)
//   const tablaPedidos = document.querySelector('.tablaPedidos tbody');
//   if (tablaPedidos) {
//     const filasPedidos = tablaPedidos.querySelectorAll('tr');
//     filasPedidos.forEach(fila => {
//       const inputCantidad = fila.querySelector('input[type="text"]');
//       const tdPrecioUnitario = fila.querySelector('td:nth-child(4)');

//       if (inputCantidad && tdPrecioUnitario) {
//         const cantidad = parseInt(inputCantidad.value);
//         const precioUnitarioTexto = tdPrecioUnitario.textContent.replace('$', '').trim();
//         const precioUnitario = parseFloat(precioUnitarioTexto === 'Precio variable' ? 0 : precioUnitarioTexto);
//         total += cantidad * precioUnitario;
//       }
//     });
//   }

//   // Procesar la segunda tabla (Platillos Confirmados)
//   const tablaConfirmadosBody = document.querySelector('.tablaConfirmadosP tbody');
//   if (tablaConfirmadosBody) {
//     const filasConfirmados = tablaConfirmadosBody.querySelectorAll('tr');
//     filasConfirmados.forEach(fila => {
//       // Verificar si la fila tiene la clase 'table-danger' (cancelado)
//       if (!fila.classList.contains('table-danger')) {
//         const tdCantidad = fila.querySelector('td:nth-child(2)');
//         const tdPrecioUnitario = fila.querySelector('td:nth-child(4)');

//         if (tdCantidad && tdPrecioUnitario) {
//           const cantidadTexto = tdCantidad.textContent.trim();
//           const cantidad = parseInt(cantidadTexto);
//           const precioUnitarioTexto = tdPrecioUnitario.textContent.replace('$', '').trim();
//           const precioUnitario = parseFloat(precioUnitarioTexto === 'Precio variable' ? 0 : precioUnitarioTexto);

//           if (!isNaN(cantidad) && !isNaN(precioUnitario)) {
//             total += cantidad * precioUnitario;
//           } else {
//             console.warn("Cantidad o precio unitario no válido encontrado en la tabla de confirmados:", cantidad, precioUnitario);
//           }
//         }
//       }
//     });
//   } else {
//     console.warn("No se encontró la tabla de platillos confirmados para calcular el total.");
//   }

//   const elementoTotal = document.getElementById('totalCuentaP');
//   if (elementoTotal) {
//     elementoTotal.textContent = `$${total.toFixed(2)}`;
//   } else {
//     console.warn('No se encontró el elemento con ID totalCuentaP para mostrar el total.');
//   }
// }


function actualizarTotalCuentaP() {
    let total = 0;
    
    // Sumar los precios totales de la tabla
    $('.tablaPedidos tbody tr').each(function() {
        const precioTotal = parseFloat($(this).find('.precioT-input').val()) || 0;
        total += precioTotal;
    });
    
    // Sumar los precios totales de los platillos confirmados (si los hay)
    $('.tablaPlatillosConfirmados tbody tr').each(function() {
        const precioTotal = parseFloat($(this).find('.precioT-input').val()) || 0;
        total += precioTotal;
    });
    
    // Actualizar el elemento HTML
    $('#totalCuentaP').text('$' + total.toFixed(2));
    
    // Mostrar advertencia si hay precios en 0
    const hayPreciosCero = $('.precioT-input').filter(function() {
        return parseFloat($(this).val()) === 0;
    }).length > 0;
    
    $('.text-warning').toggle(hayPreciosCero);
    
    return total;
}


document.addEventListener('DOMContentLoaded', actualizarTotalCuentaP);
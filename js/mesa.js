function showModalAgregarPlaM(idPlatillo,nombrePlatillo, mesaId, precio) {
  $("#modalDetalleAgrePlatillo").modal('show');
  $("#nombrePlatillo").val(nombrePlatillo);
  $("#idPlatillo").val(idPlatillo);
  $("#idMesa").val(mesaId);
  $("#precioPlatillo").val(precio);
  
}

function showModalEditarPlatilloM(nombrePlatilloEdit,  idDetallePedidosEdit, cantidadEdit, comentarioPlaEdit) {
$("#ModalEditarPlatilloM").modal('show');
$("#idPedidoEdit").val(idDetallePedidosEdit);

$("#nombrePlatilloEdit").val(nombrePlatilloEdit);
$("#cantidadEdit").val(cantidadEdit);
$("#comentariosEdit").val(comentarioPlaEdit);

}


/* Validar y agregar platillo */
async function validarYAgregarPlatillo() {
// Verificar si el formulario es válido antes de agregar el platillo
if (validateAgregarPlatillo()) {
  await agregarPlatilloMesa();
}
}

/* Función para agregar platillo */
async function agregarPlatilloMesa() {//este es uno 
let datos = new FormData();
datos.append("idPlatillo", $("#idPlatillo").val());
datos.append("cantidad", $("#cantidad").val());
datos.append("precioPlatillo", $("#precioPlatillo").val());
datos.append("comentarios", $("#comentarios").val());
datos.append("idUsuario", $("#idUsuario").val());
datos.append("idMesa", $("#idMesa").val());





let respuesta = await postFetchData(
  "ajaxcall/mesa.ajax.php?funct=ajaxAgregarPlatilloMesa",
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

/* Validar formulario de agregar platillo */
function validateAgregarPlatillo() {
// Aplicar validación al formulario
$("#modalDetalleAgrePlatillo form").validate({
  rules: {
    idPlatillo: { required: true },
    cantidad: { required: true, min: 1 },
    precioPlatillo: { required: true, min: 0 },
  },
  messages: {
    idPlatillo: { required: "Seleccione un platillo." },
    cantidad: { 
      required: "Ingrese una cantidad.", 
      min: "La cantidad debe ser al menos 1.",
      number: "Por favor, ingrese un número válido." // Mensaje personalizado en español 
    },
    precioPlatillo: { 
      required: "El precio es obligatorio.", 
      min: "El precio debe ser mayor a 0." 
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

// Retornar si el formulario es válido o no
return $("#modalDetalleAgrePlatillo form").valid();
}


// Función para validar el formulario y editar el platillo en mesa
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
      number: "La cantidad debe ser un número",
      min: "La cantidad debe ser mayor a 0"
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
let isValid = $("#ModalEditarPlatilloM form").valid();
console.log("Formulario válido:", isValid); // Para depuración
return isValid;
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
  alertify.error("El registro no fue exitoso, intenta nuevamente.");
}
}


//ELIMINAR PLATILLO Mesa
async function eliminarPlatilloMesa(idDetallePedidos){

swal
    .fire({
      title: "¿Estas seguro que quieres eliminar?",
      text: "No podra recuperar los datos una vez eliminado",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      cancelButtonText: "Cancelar",
      confirmButtonText: "Si, borrar!",
    })
    .then(async (result) => {
      if (result.value) {

      let datos = new FormData();
      
      datos.append("idDetallePedidos", idDetallePedidos);


      let respuesta = await postFetchData(
          "ajaxcall/mesa.ajax.php?funct=eliminarPlatilloMesa",
          [],
          datos
        );
        console.log(respuesta);
        if(respuesta["success"]==1){
          Swal.fire({
            position: 'top-end',
            icon: 'success',
            title: 'Registro Actualizado',
            showConfirmButton: false,
            timer: 1500
          });
          setTimeout(function() {
            location.reload();
          }, 1000);
        }else{
          alertify.error("El registro no fue exitoso, intentar nuevamente.");
        }
  }
  });
}

//este esta fallando 
// async function confirmarPlatilloM(ids, idPedido) {
//   const idsArray = ids.split(',');

//   const result = await swal.fire({
//     title: "¿Estas seguro que quieres confirmar los pedidos?",
//     text: "Esta acción no se puede deshacer",
//     icon: "warning",
//     showCancelButton: true,
//     confirmButtonColor: "#3085d6",
//     cancelButtonColor: "#d33",
//     cancelButtonText: "Cancelar",
//     confirmButtonText: "Si, confirmar!",
//   });

//   if (result.isConfirmed) {
//     let allSuccessful = true;
//     let datosConsulta = new FormData();
//     datosConsulta.append("idPedido", idPedido); 
//     let consultaIdPedido = await postFetchData(
//       "ajaxcall/mesa.ajax.php?funct=ajaxVerificarIdPedido",
//       [],
//       datosConsulta
//     );
  



//     for (const id of idsArray) {
//       let datos = new FormData();
//       datos.append("idDetallePedidos", id);
//       datos.append("idPedido", idPedido); // Añadir el idPedido para la generación del PDF

//       let respuesta = await postFetchData(
//         "ajaxcall/mesa.ajax.php?funct=ajaxConfirmarPlatillo",
//         [],
//         datos
//       );

//       console.log("el primero"+ allSuccessful);

//       if (!respuesta.success) {
//         allSuccessful = false;
//         console.log("el segundo"+ allSuccessful);
//         break;
//       }
//     }

//     console.log("el tercero"+ allSuccessful);

//     if (allSuccessful) {
//       Swal.fire({
//         position: 'top-end',
//         icon: 'success',
//         title: 'Platillo Agregado Correctamente',
//         showConfirmButton: false,
//         timer: 1500,
//       });
//       setTimeout(function() {
//         location.reload();
//       }, 1000);
//     } else {
//       alertify.error("El registro no fue exitoso, intentar nuevamente.");
//     }
//   }
// }

/*********************************************************
* Función principal: confirmarPlatilloM
*********************************************************/
// Funciones existentes sin cambios
async function confirmarPlatilloM(ids, idPedido) {
    const idsArray = ids.split(',');

    // Preguntar al usuario si desea imprimir o solo confirmar
    const result = await Swal.fire({
        title: "¿Qué acción deseas realizar?",
        text: "Selecciona una opción",
        icon: "question",
        showCancelButton: true,
        showDenyButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        denyButtonColor: "#28a745",
        cancelButtonText: "Cancelar",
        confirmButtonText: "Confirmar e imprimir",
        denyButtonText: "Solo confirmar",
    });

    if (result.isConfirmed || result.isDenied) {
        const imprimir = result.isConfirmed;
        await verificarYConfirmar(idsArray, idPedido, imprimir);
    }
}

async function verificarYConfirmar(idsArray, idPedido, imprimir) {
    let datosVerificacion = new FormData();
    datosVerificacion.append("idPedido", idPedido);

    // Verificar número de comensales antes de confirmar el platillo
    let respuestaVerificacion = await postFetchData(
        "ajaxcall/mesa.ajax.php?funct=ajaxVerificarNumComensales",
        [],
        datosVerificacion
    );

    let numComensales = null;

    if (respuestaVerificacion.success && respuestaVerificacion.numComensales < 1) {
        // Si no hay comensales registrados, pedir la cantidad antes de continuar
        const { value } = await Swal.fire({
            title: "Número de comensales",
            input: "number",
            inputLabel: "Ingrese el número de comensales",
            inputPlaceholder: "Ej: 4",
            showCancelButton: true,
            inputValidator: (value) => (!value || value <= 0 ? "Debe ingresar un número válido" : null),
        });

        if (value) numComensales = value;
        else return; // Si el usuario cancela, detener el flujo
    }

    await continuarFlujoConfirmacion(idsArray, idPedido, numComensales, imprimir);
}

async function continuarFlujoConfirmacion(idsArray, idPedido, numComensales, imprimir) {
    // --- PASO 1: Validar el inventario de TODOS los platillos de una vez ---
    let datosInventario = new FormData();
    datosInventario.append("idPedido", idPedido);
    datosInventario.append("idsDetallePedidos", JSON.stringify(idsArray)); // Enviar todos los IDs como un JSON string

    // Llamada AJAX a la nueva función de verificación de inventario en el backend
    let respuestaVerificacionInventario = await postFetchData(
        "ajaxcall/mesa.ajax.php?funct=ajaxVerificarInventarioCompleto", // Nuevo endpoint en PHP
        [],
        datosInventario
    );

    if (!respuestaVerificacionInventario.success) {
        // Si la verificación de inventario falla para CUALQUIER platillo/insumo, mostrar error y detener.
        Swal.fire({
            icon: "error",
            title: "Inventario Insuficiente",
            // Mostrar el mensaje detallado que viene del backend
            text: respuestaVerificacionInventario.msg || "No se pudo verificar el inventario. Intenta de nuevo."
        });
        return; // Detener el flujo
    }

    // --- PASO 2: Si el inventario es suficiente, proceder a confirmar cada platillo ---
    // Este bucle solo se ejecuta si la verificación global de inventario fue exitosa.
    let allSuccessful = true;
    for (const id of idsArray) {
        let datos = new FormData();
        datos.append("idDetallePedidos", id);
        datos.append("idPedido", idPedido);
        if (numComensales !== null) datos.append("numComensales", numComensales);

        // Llamada AJAX a la función de confirmación (que ahora solo actualiza estatus y reduce inventario)
        let respuesta = await postFetchData(
            "ajaxcall/mesa.ajax.php?funct=ajaxConfirmarPlatillo", // Llama a la función existente que ahora usa ctrConfirmarPlatilloFinal
            [],
            datos
        );

        if (!respuesta.success) {
            allSuccessful = false;
            // Mensaje de error si falla la confirmación o reducción (no debería ser por inventario insuficiente)
            Swal.fire({
                icon: "error",
                title: "Error al Confirmar",
                text: respuesta.msg || "Hubo un problema al confirmar un platillo. Intenta nuevamente."
            });
            break; // Si hay un error, detener el proceso
        }
    }

    if (!allSuccessful) {
        // Mensaje de error general si alguna confirmación individual falló
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No todos los platillos pudieron ser confirmados. Revisa los detalles."
        });
        return;
    }

    // --- PASO 3: Finalizar el proceso después de confirmar todos los platillos ---
    await finalizarConfirmacion(idsArray, idPedido, imprimir);
}

// Función existente sin cambios
async function finalizarConfirmacion(idsArray, idPedido, imprimir) {
    let confirmImpresion = new FormData();
    confirmImpresion.append("idPedido", idPedido);

    // Determinar si solo se confirma o también se imprime
    let funcionConfirmar = imprimir ? "ajaxConfirmarImpresion" : "ajaxConfirmarCreacionArchivo";

    await postFetchData(`ajaxcall/mesa.ajax.php?funct=${funcionConfirmar}`, [], confirmImpresion);
    await postFetchData("ajaxcall/mesa.ajax.php?funct=ajaxEditarPedidoEstatus1", [], confirmImpresion);

    let allPrinted = true;

    // Confirmar que cada platillo se haya registrado correctamente como impreso
    for (const id of idsArray) {
        let datosRegistro = new FormData();
        datosRegistro.append("idDetallePedidos", id);
        datosRegistro.append("idPedido", idPedido);

        let respuestaRegistro = await postFetchData(
            "ajaxcall/mesa.ajax.php?funct=ajaxConfirmarRegistroImpreso",
            [],
            datosRegistro
        );

        if (!respuestaRegistro.success) {
            allPrinted = false;
            break; // Si hay un error, detener el proceso
        }
    }

    if (!allPrinted) {
        Swal.fire({ icon: "error", title: "Error", text: "Error al confirmar los registros impresos." });
        return;
    }

    // Mostrar mensaje de éxito según la opción elegida
    Swal.fire({
        position: "top-end",
        icon: "success",
        title: imprimir ? "Platillo Agregado Correctamente" : "Platillo Confirmado Correctamente",
        showConfirmButton: false,
        timer: 1500,
    });

    setTimeout(() => location.reload(), 1000); // Recargar la página tras un breve tiempo
}

function aumentarNumComensales(idPedido) {
// Mostrar un SweetAlert para que el usuario ingrese el número de comensales
Swal.fire({
    title: 'Aumentar número de comensales',
    input: 'number',
    inputLabel: 'Ingrese el número de comensales a agregar',
    inputPlaceholder: 'Ej: 5',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Aumentar',
    cancelButtonText: 'Cancelar',
    inputValidator: (value) => {
        if (!value || value <= 0) {
            return 'Debe ingresar un número válido mayor que 0';
        }
    }
}).then((result) => {
    if (result.isConfirmed) {
        const cantidad = parseInt(result.value); // Obtener el número ingresado

        // Llamar a una función AJAX para aumentar numComensales
        let datos = new FormData();
        datos.append("idPedido", idPedido);
        datos.append("cantidad", cantidad); // Enviar la cantidad ingresada

        fetch("ajaxcall/mesa.ajax.php?funct=ajaxAumentarNumComensales", {
            method: "POST",
            body: datos
        })
        .then(response => response.json())
        .then(respuesta => {
            if (respuesta.success) {
                // Actualizar el valor en la interfaz
                let numComensalesElement = document.getElementById("numComensales");
                let nuevoValor = parseInt(numComensalesElement.textContent) + cantidad;
                numComensalesElement.textContent = nuevoValor;

                Swal.fire({
                    icon: 'success',
                    title: 'Comensales aumentados',
                    text: `Se agregaron ${cantidad} comensales correctamente.`,
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo aumentar el número de comensales.',
                });
            }
        })
        .catch(error => {
            console.error("Error:", error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Ocurrió un error al procesar la solicitud.',
            });
        });
    }
});
}

 //este esta funcionando
  async function confirmarMesaJS(ids, idsCambiarStatus, idPedido) {
    const idsArray = ids.split(',');
    const idsArrayCamStatu = idsCambiarStatus.split(',');

    const result = await swal.fire({
        title: "¿Estas seguro que quieres confirmar la mesa?",
        text: "Esta acción no se puede deshacer",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        cancelButtonText: "Cancelar",
        confirmButtonText: "Si, confirmar!",
    });

    if (result.isConfirmed) {
        let allSuccessful = true;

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
          
              if (respuesta["success"] == true) {
                  let datosConsulta = respuesta["data"];
                  console.log(datosConsulta);
          
                  document.getElementById('pedidoForm').innerHTML = '';
          
                  datosConsulta.forEach((pedido, index) => {
                      let rowDiv = document.createElement('div');
                      rowDiv.className = 'row mb-3';
          
                      //Estilo especial si el estatusPlatillo es 4 (cancelado)
                      let rowStyle = '';
                      if (pedido.EstatusPlatillo === 4) {
                          rowStyle = 'bg-danger text-white'; // Clases de Bootstrap para resaltar en rojo
                      }
          
                      //Cambiar clase si el estatusPlatillo es 4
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
          
                          //Excluir los registros con estatusPlatillo = 4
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
            } else {
                alertify.error("El registro no fue exitoso, intentar nuevamente.");
            }
        } else {
            alertify.error("Error al eliminar platillos, intentar nuevamente.");
        }
    }
  }







async function solicitarCancelacion(idDetallePedidos) {
const result = await Swal.fire({
    title: "¿Estás seguro que quieres solicitar la cancelación?",
    text: "Esta acción no se puede deshacer",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    cancelButtonText: "Cancelar",
    confirmButtonText: "Sí, solicitar cancelación"
});

if (result.isConfirmed) {
    let datos = new FormData();
    datos.append("idDetallePedidos", idDetallePedidos);

    let respuesta = await postFetchData(
        "ajaxcall/mesa.ajax.php?funct=ajaxSolicitarCancelacion",
        [],
        datos
    );

    if (respuesta.success) {
        Swal.fire({
            position: "top-end",
            icon: "success",
            title: "Cancelación solicitada",
            showConfirmButton: false,
            timer: 1500
        });
        setTimeout(function() {
            location.reload();
        }, 1000);
    } else {
        alertify.error("Error al solicitar cancelación, intenta nuevamente.");
    }
}
}



document.addEventListener("DOMContentLoaded", function () { 
// Agregar método personalizado para consultar si la mesa existe
$.validator.addMethod(
  "mesaNoExistente",
  function (value, element) {
    let existe = false;

    // Hacer una consulta AJAX para verificar si la mesa existe
    $.ajax({
      url: "ajaxcall/mesa.ajax.php?funct=ajaxVerificarMesa", // URL del servidor
      type: "POST",
      data: { numMesa: value }, // Enviar el nombre de la mesa
      dataType: "json",
      async: false, // Hacer la solicitud síncrona para esperar la respuesta
      success: function (response) {
        existe = !response.success; // Si "success" es true, la mesa existe
      },
      error: function () {
        console.error("Error al consultar la base de datos.");
        existe = false; // Por seguridad, asumimos que existe
      },
    });

    return existe; // true si la mesa NO existe, false si existe
  },
  "La mesa ya existe." // Mensaje de error
);

// Validar el formulario
$("#formCrearMesa").validate({
  rules: {
    nombreMesa: {
      required: true,
      minlength: 2,
      mesaNoExistente: true, // Agregar la regla personalizada
    },
  },
  messages: {
    nombreMesa: {
      required: "Por favor, ingrese el nombre de la mesa.",
      minlength: "El nombre de la mesa debe tener al menos 2 caracteres.",
    },
  },
  errorElement: "div",
  errorClass: "invalid-feedback",
  highlight: function (element) {
    $(element).addClass("is-invalid");
  },
  unhighlight: function (element) {
    $(element).removeClass("is-invalid");
  },
  submitHandler: function (form) {
    // Lógica después de validar correctamente
    const nombreMesa = $("#nombreMesa").val();

    // Enviar los datos mediante AJAX para crear la mesa
    $.ajax({
      url: "ajaxcall/mesa.ajax.php?funct=ajaxCrearMesa", // Endpoint para crear la mesa
      type: "POST",
      data: { numMesa: nombreMesa },
      dataType: "json",
      success: function (response) {
        if (response.success) {
          alert(`Mesa ${nombreMesa} creada correctamente.`);
          window.location.href = `mesa?id=${encodeURIComponent(nombreMesa)}`; // Redirigir
        } else {
          alert("Error al crear la mesa. Inténtelo de nuevo.");
        }
      },
      error: function () {
        alert("Error en la solicitud. Por favor, inténtelo más tarde.");
      },
    });
  },
});
});



function verMesa(idMesa) {
console.log(idMesa)
// Codificar el idMesa para manejar caracteres especiales
window.location.href = `mesa?id=${encodeURIComponent(idMesa)}`;
}




// $("#selectPlatillo").on("change", async function () {
//   const select = $(this);
//   const selected = select.find("option:selected");

//   const idPlatillo = selected.val();
//   const nombrePlatillo = selected.data("nombre");
//   const precioPlatillo = selected.data("precio");
//   const idUsuario = $("#idUsuario").val();
//   const idMesa = $("#idMesaOculto").val();

//   if (idPlatillo === "") return;

//   // Mostrar spinner en el select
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

//     const response = await fetch("ajaxcall/mesa.ajax.php?funct=ajaxAgregarPlatilloMesa", {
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

//     // Construir la nueva fila
//     const nuevaFila = `
//       <tr class="">
//         <td>${nombrePlatillo}</td>
//         <td>
//           <div class="input-group input-group-sm">
//             <div class="input-group-prepend">
//               <button class="btn btn-danger btn-sm" onclick="cambiarCantidad('${respuesta["idDetalle"]}', -1)">
//                 <i class="fas fa-minus"></i>
//               </button>
//             </div>
//             <input type="text" class="form-control text-center" value="1" readonly style="max-width: 40px;">
//             <div class="input-group-append">
//               <button class="btn btn-success btn-sm" onclick="cambiarCantidad('${respuesta["idDetalle"]}', 1)">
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
//             <button class="btn btn-danger btn-sm" onclick="eliminarPlatilloMesa('${respuesta["idDetalle"]}')">
//               <i class="fa-solid fa fa-trash"></i>
//             </button>
//             <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEditarPlatillo" onclick="showModalEditarPlatilloM('${nombrePlatillo}', '${respuesta["idDetalle"]}', '1', '')">
//               <i class="fa-solid fa fa-pen"></i>
//             </button>
//           </div>
//         </td>
//       </tr>
//     `;

//     // Agregar correctamente a DataTable o tabla normal
//     const tablaMesa = $('.tablaMesa').DataTable();

//     if (tablaMesa) {
//       tablaMesa.row.add($(nuevaFila)).draw(false);
//     } else {
//       const tablaComandaMesa = document.querySelector('.tablaMesa tbody');
//       if (tablaComandaMesa) {
//         tablaComandaMesa.insertAdjacentHTML('beforeend', nuevaFila);
//       } else {
//         throw new Error('No se encontró el tbody de la tabla .tablaMesa');
//       }
//     }

//     actualizarTotalCuenta(); // ✅ Actualizar el total de la cuenta
    
//     // Mostrar el botón de imprimir comanda después de agregar un platillo
//     mostrarBotonImprimirComanda();

//   } catch (error) {
//     // Si falla, restaurar select y alertar
//     select.val(originalValue).trigger("change");
//     Swal.fire({
//       icon: "error",
//       title: "Error al agregar platillo",
//       text: error.message || "Error de conexión. Intenta nuevamente.",
//     });
//   } finally {
//     hideSpinner(this); // Siempre ocultar spinner
//   }
// });

// // Función para mostrar/ocultar el botón de imprimir comanda
// function mostrarBotonImprimirComanda() {
//   const tabla = $('.tablaMesa').DataTable();
//   let filas = 0;
  
//   if (tabla) {
//     filas = tabla.rows().count();
//   } else {
//     filas = $('.tablaMesa tbody tr').length;
//   }
  
//   const botonContainer = $('.tablaMesa').closest('.card-body').find('.d-flex.justify-content-center');
  
//   if (filas > 0) {
//     if (botonContainer.length === 0) {
//       // Si no existe el contenedor del botón, lo creamos
//       const nuevoBoton = `
//         <div class="d-flex justify-content-center align-items-center mt-2">
//           <form method="post">
//             <button type="button" name="confirmarPedidos" class="btn btn-success btn-sm"
//               onclick="confirmarPlatilloM('${respuesta["idDetalle"]}', '${idPedido}')">
//               Imprimir Comanda
//             </button>
//           </form>
//         </div>
//       `;
//       $('.tablaMesa').closest('.card-body').append(nuevoBoton);
//     } else {
//       // Si ya existe, simplemente lo mostramos
//       botonContainer.show();
//     }
//   } else {
//     // Si no hay filas, ocultamos el botón
//     if (botonContainer.length > 0) {
//       botonContainer.hide();
//     }
//   }
// }

// // Llamar a la función al cargar la página para verificar el estado inicial
// $(document).ready(function() {
//   mostrarBotonImprimirComanda();
// });




// Configuración básica
const CONFIG = {
  API_ENDPOINTS: {
    UPDATE_QUANTITY: "ajaxcall/pedidos.ajax.php?funct=actualizarCantidad",
    UPDATE_COMMENT: "ajaxcall/pedidos.ajax.php?funct=actualizarComentario"
  },
  VALIDATION: {
    MIN_QUANTITY: 1,
    MAX_COMMENT_LENGTH: 100
  },
  SPINNER_HTML: '<div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Cargando...</span></div>'
};

// Función para mostrar spinner
function showSpinner(element) {
  element.insertAdjacentHTML('afterend', CONFIG.SPINNER_HTML);
  element.disabled = true;
}

// Función para ocultar spinner
function hideSpinner(element) {
  const spinner = element.nextElementSibling;
  if (spinner && spinner.classList.contains('spinner-border')) {
    spinner.remove();
  }
  element.disabled = false;
}

// Función para cambiar cantidad (versión simplificada)
async function cambiarCantidad(idDetalle, cambio) {
  const row = document.querySelector(`button[onclick*="${idDetalle}"]`).closest('tr');
  const input = row.querySelector('input[type="text"]');
  const originalValue = parseInt(input.value);
  const newValue = originalValue + cambio;

  // Validación básica
  if (newValue < CONFIG.VALIDATION.MIN_QUANTITY) {
    alert(`La cantidad no puede ser menor a ${CONFIG.VALIDATION.MIN_QUANTITY}`);
    return;
  }

  // Bloquear controles y mostrar spinners
  input.disabled = true;
  row.querySelectorAll('button').forEach(btn => {
    showSpinner(btn);
  });

  // Actualizar UI inmediatamente
  input.value = newValue;

  try {
    const response = await fetch(CONFIG.API_ENDPOINTS.UPDATE_QUANTITY, {
      method: "POST",
      body: new URLSearchParams({ idDetalle, cambio })
    });

    if (!response.ok) {
      const error = await response.text();
      throw new Error(error);
    }

    const result = await response.json();
    
    if (!result.success) {
      throw new Error(result.message || "Error al actualizar");
    }

    // ✅ Actualizar el total de la cuenta después de la actualización exitosa
    actualizarTotalCuenta();

  } catch (error) {
    // Revertir cambios en caso de error
    input.value = originalValue;
    alert(`Error: No se pudo actualizar. Por favor recarga la página e intenta nuevamente.\n${error.message}`);
    return;
  } finally {
    // Restaurar controles y ocultar spinners
    input.disabled = false;
    row.querySelectorAll('button').forEach(btn => {
      hideSpinner(btn);
    });
  }
}

async function actualizarComentario(idDetalle, nuevoComentario) {
  const input = document.querySelector(`input[onchange*="${idDetalle}"]`);
  const originalValue = input.value;

  if (nuevoComentario.length > CONFIG.VALIDATION.MAX_COMMENT_LENGTH) {
    alert(`El comentario no puede exceder ${CONFIG.VALIDATION.MAX_COMMENT_LENGTH} caracteres`);
    input.value = originalValue;
    return;
  }

  showSpinner(input);

  try {
    const response = await fetch(CONFIG.API_ENDPOINTS.UPDATE_COMMENT, {
      method: "POST",
      body: new URLSearchParams({ idDetalle, nuevoComentario })
    });

    if (!response.ok) {
      const error = await response.text();
      throw new Error(error);
    }

    const result = await response.json();
    
    if (!result.success) {
      throw new Error(result.message || "Error al actualizar");
    }

    // ✅ Obtener la tabla y la fila correspondiente
    const tabla = $('.tablas').DataTable();
    let fila = $(input).closest('tr');
    if (fila.hasClass('child')) fila = fila.prev();

    let rowData = tabla.row(fila).data();

    // 🔁 Obtener la cantidad actual desde el input en la columna de cantidad
    const cantidad = $(fila).find('td:eq(1) input').val() || "1";

    // 🔄 Reconstruir el HTML de cantidad (índice 1) y comentario (índice 2)
    rowData[1] = `
      <div class="input-group input-group-sm">
          <div class="input-group-prepend">
              <button class="btn btn-danger btn-sm" onclick="cambiarCantidad('${idDetalle}', -1)">
                  <i class="fas fa-minus"></i>
              </button>
          </div>
          <input type="text" class="form-control text-center" value="${cantidad}" readonly style="max-width: 40px;">
          <div class="input-group-append">
              <button class="btn btn-success btn-sm" onclick="cambiarCantidad('${idDetalle}', 1)">
                  <i class="fas fa-plus"></i>
              </button>
          </div>
      </div>
    `;

    rowData[2] = `
      <input 
        type="text" 
        class="form-control form-control-sm comentario-input" 
        value="${nuevoComentario}" 
        onchange="actualizarComentario('${idDetalle}', this.value)">
    `;

    // 🧠 Reemplazar la fila con el nuevo contenido
    tabla.row(fila).data(rowData).invalidate().draw(false);

  } catch (error) {
    input.value = originalValue;
    alert(`Error: No se pudo guardar el comentario. Por favor recarga la página e intenta nuevamente.\n${error.message}`);
  } finally {
    hideSpinner(input);
  }
}

async function actualizarComentarioPed(idDetalle, nuevoComentario) {
  const input = document.querySelector(`input[onchange*="${idDetalle}"]`);
  const originalValue = input.value;

  if (nuevoComentario.length > CONFIG.VALIDATION.MAX_COMMENT_LENGTH) {
    alert(`El comentario no puede exceder ${CONFIG.VALIDATION.MAX_COMMENT_LENGTH} caracteres`);
    input.value = originalValue;
    return;
  }

  showSpinner(input);

  try {
    const response = await fetch(CONFIG.API_ENDPOINTS.UPDATE_COMMENT, {
      method: "POST",
      body: new URLSearchParams({ idDetalle, nuevoComentario })
    });

    if (!response.ok) {
      const error = await response.text();
      throw new Error(error);
    }

    const result = await response.json();

    if (!result.success) {
      throw new Error(result.message || "Error al actualizar");
    }

    // ✅ Obtener la tabla y la fila correspondiente
    const tabla = $('.tablaPedidos').DataTable();
    let fila = $(input).closest('tr');
    if (fila.hasClass('child')) fila = fila.prev();

    let rowData = tabla.row(fila).data();

    // 🔁 Obtener la cantidad actual desde el input en la columna de cantidad
    const cantidad = $(fila).find('td:eq(1) input').val() || "1";

    // 🔄 Reconstruir el HTML de cantidad (índice 1) y comentario (índice 2)
    rowData[1] = `
      <div class="input-group input-group-sm">
          <div class="input-group-prepend">
              <button class="btn btn-danger btn-sm" onclick="cambiarCantidadPed('${idDetalle}', -1)">
                  <i class="fas fa-minus"></i>
              </button>
          </div>
           <input type="text" class="form-control text-center" value="${cantidad}" readonly style="max-width: 40px;" data-detalle-id="${idDetalle}">
          <div class="input-group-append">
              <button class="btn btn-success btn-sm" onclick="cambiarCantidadPed('${idDetalle}', 1)">
                  <i class="fas fa-plus"></i>
              </button>
          </div>
      </div>
    `;

    rowData[2] = `
  <input 
    type="text" 
    class="form-control form-control-sm comentario-input" 
    value="${nuevoComentario}" 
    onchange="actualizarComentarioPed('${idDetalle}', this.value)">
`;

    tabla.row(fila).data(rowData).invalidate().draw(false);

  } catch (error) {
    input.value = originalValue;
    alert(`Error: No se pudo guardar el comentario. Por favor recarga la página e intenta nuevamente.\n${error.message}`);
  } finally {
    hideSpinner(input);
  }
}


// Función para cambiar cantidad (versión simplificada)
// async function cambiarCantidadPed(idDetalle, cambio) {
//   console.log('ID Detalle:', idDetalle, 'Cambio:', cambio);
//   const input = document.querySelector(`input[data-detalle-id="${idDetalle}"]`);
//   let row = null;

//   if (input) {
//     row = input.closest('tr');
//     console.log('Input de cantidad encontrado (por data-detalle-id):', input);
//     console.log('Fila encontrada (desde input):', row);
//     if (!row) {
//       console.error('No se encontró la fila TR padre del input de cantidad.');
//       return;
//     }
//   } else {
//     console.error('No se encontró el input de cantidad con data-detalle-id:', idDetalle);
//     return;
//   }

//   // Resto de la función (validación, API call, etc.)
//   const originalValue = parseInt(input.value);
//   const newValue = originalValue + cambio;
//   console.log('Valor original:', originalValue, 'Nuevo valor:', newValue);

//   if (newValue < CONFIG.VALIDATION.MIN_QUANTITY) {
//     alert(`La cantidad no puede ser menor a ${CONFIG.VALIDATION.MIN_QUANTITY}`);
//     return;
//   }

//   input.disabled = true;
//   row.querySelectorAll('button').forEach(btn => {
//     if (typeof showSpinner === 'function') showSpinner(btn);
//     else console.warn('showSpinner no definido.');
//   });
//   input.value = newValue;

//   try {
//     const response = await fetch(CONFIG.API_ENDPOINTS.UPDATE_QUANTITY, {
//       method: "POST",
//       body: new URLSearchParams({ idDetalle, cambio })
//     });

//     if (!response.ok) {
//       const error = await response.text();
//       throw new Error(error);
//     }

//     const result = await response.json();
    
//     if (!result.success) {
//       throw new Error(result.message || "Error al actualizar");
//     }

//     // ✅ Actualizar el total de la cuenta después de la actualización exitosa
//     actualizarTotalCuentaP();
    

//   } catch (error) {
//     input.value = originalValue;
//     alert(`Error: No se pudo actualizar. Por favor recarga la página e intenta nuevamente.\n${error.message}`);
//     return;
//   } finally {
//     input.disabled = false;
//     row.querySelectorAll('button').forEach(btn => {
//       if (typeof hideSpinner === 'function') hideSpinner(btn);
//       else console.warn('hideSpinner no definido.');
//     });
//   }
// }


// funciona pero no acrualiza en la base de datos
async function cambiarCantidadPed(idDetalle, cambio) {
  console.log('ID Detalle:', idDetalle, 'Cambio:', cambio);
  const input = document.querySelector(`input[data-detalle-id="${idDetalle}"]`);
  let row = null;

  if (input) {
    row = input.closest('tr');
    console.log('Input de cantidad encontrado (por data-detalle-id):', input);
    console.log('Fila encontrada (desde input):', row);
    if (!row) {
      console.error('No se encontró la fila TR padre del input de cantidad.');
      return;
    }
  } else {
    console.error('No se encontró el input de cantidad con data-detalle-id:', idDetalle);
    return;
  }

  // Obtener el precio unitario (PU) de la columna correspondiente (índice 3)
  const puElement = row.querySelector('td:nth-child(4)');
  const puText = puElement.textContent.replace('$', '').replace('Precio variable', '0').trim();
  const pu = parseFloat(puText) || 0;

  // Obtener la unidad de medida de la columna oculta (índice 6)
  const unidadMedidaElement = row.querySelector('td:nth-child(7)');
  const unidadMedida = unidadMedidaElement ? unidadMedidaElement.textContent.trim() : 'U';

  const originalValue = parseInt(input.value);
  let newValue = originalValue + cambio;
  console.log('Valor original:', originalValue, 'Nuevo valor:', newValue);

  // Validación según unidad de medida
  switch(unidadMedida.toUpperCase()) {
    case 'U': // Unidad
    case 'DC': // Docena
      newValue = Math.max(CONFIG.VALIDATION.MIN_QUANTITY, newValue);
      if (unidadMedida.toUpperCase() === 'DC') {
        newValue = Math.max(newValue, 12); // Mínimo 1 docena
      }
      break;
      
    default: // Para unidades fraccionarias
      newValue = Math.max(0.01, newValue); // Mínimo 0.01
      newValue = parseFloat(newValue.toFixed(2)); // Redondear a 2 decimales
  }

  // Calcular nuevo precio total
  const nuevoPrecioT = pu * newValue;

  // Bloquear controles
  input.disabled = true;
  row.querySelectorAll('button').forEach(btn => {
    if (typeof showSpinner === 'function') showSpinner(btn);
    else console.warn('showSpinner no definido.');
  });

  // Actualizar UI inmediatamente
  input.value = newValue;
  
  // Actualizar el campo de precio total (columna 5)
  const precioTInput = row.querySelector('td:nth-child(5) input.precioT-input');
  if (precioTInput) {
    precioTInput.value = nuevoPrecioT.toFixed(2);
  }

  try {
    const formData = new FormData();
    formData.append("idDetalle", idDetalle);
    formData.append("cambio", cambio);
    formData.append("nuevaCantidad", newValue);
    formData.append("nuevoPrecioT", nuevoPrecioT.toFixed(2));
    formData.append("unidadMedida", unidadMedida);

    const response = await fetch(CONFIG.API_ENDPOINTS.UPDATE_QUANTITY, {
      method: "POST",
      body: formData
    });

    if (!response.ok) {
      const error = await response.text();
      throw new Error(error);
    }

    const result = await response.json();
    
    if (!result.success) {
      throw new Error(result.message || "Error al actualizar");
    }

    // Actualizar el total de la cuenta
    actualizarTotalCuentaP();
    
    // Mostrar notificación de éxito si Swal está disponible
    if (typeof Swal !== 'undefined') {
      
    }

  } catch (error) {
    // Revertir cambios en caso de error
    input.value = originalValue;
    if (precioTInput) {
      const precioAnterior = pu * originalValue;
      precioTInput.value = precioAnterior.toFixed(2);
    }
    
    console.error('Error al actualizar:', error);
    alert(`Error: No se pudo actualizar. Por favor recarga la página e intenta nuevamente.\n${error.message}`);
    return;
  } finally {
    // Restaurar controles
    input.disabled = false;
    row.querySelectorAll('button').forEach(btn => {
      if (typeof hideSpinner === 'function') hideSpinner(btn);
      else console.warn('hideSpinner no definido.');
    });
  }
}

// function actualizarTotalCuenta() {
//   let total = 0;
//   const tablaPedidos = document.querySelector('.tablas tbody');

//   if (tablaPedidos) {
//       const filas = tablaPedidos.querySelectorAll('tr');
//       filas.forEach(fila => {
//           const inputCantidad = fila.querySelector('input[type="text"]');
//           const tdPrecioUnitario = fila.querySelector('td:nth-child(4)');

//           if (inputCantidad && tdPrecioUnitario) {
//               const cantidad = parseInt(inputCantidad.value);
//               const precioUnitarioTexto = tdPrecioUnitario.textContent.replace('$', '').trim();
//               const precioUnitario = parseFloat(precioUnitarioTexto === 'Precio variable' ? 0 : precioUnitarioTexto);

//               total += cantidad * precioUnitario;
//           }
//       });
//   }

//   const elementoTotal = document.getElementById('totalCuenta');
//   if (elementoTotal) {
//       elementoTotal.textContent = `$${total.toFixed(2)}`;
//   } else {
//       console.warn('No se encontró el elemento con ID totalCuenta para mostrar el total.');
//   }
// }

function actualizarTotalCuenta() {
  let total = 0;

  // Procesar la primera tabla (Pedidos Pendientes)
  const tablaPedidos = document.querySelector('.tablaMesa tbody');
  if (tablaPedidos) {
    const filasPedidos = tablaPedidos.querySelectorAll('tr');
    filasPedidos.forEach(fila => {
      // Verificar si la fila NO tiene la clase 'table-danger' (no cancelado)
      if (!fila.classList.contains('table-danger')) {
        const inputCantidad = fila.querySelector('input[type="text"]');
        const tdPrecioUnitario = fila.querySelector('td:nth-child(4)');

        if (inputCantidad && tdPrecioUnitario) {
          const cantidad = parseInt(inputCantidad.value);
          const precioUnitarioTexto = tdPrecioUnitario.textContent.replace('$', '').trim();
          const precioUnitario = parseFloat(precioUnitarioTexto === 'Precio variable' ? 0 : precioUnitarioTexto);
          total += cantidad * precioUnitario;
        }
      }
    });
  }

  // Procesar la segunda tabla (Platillos Confirmados)
  const tablaConfirmadosBody = document.querySelector('.tablaConfirmados tbody');
  if (tablaConfirmadosBody) {
    const filasConfirmados = tablaConfirmadosBody.querySelectorAll('tr');
    filasConfirmados.forEach(fila => {
      // Verificar si la fila NO tiene la clase 'table-danger' (no cancelado)
      if (!fila.classList.contains('table-danger')) {
        const tdCantidad = fila.querySelector('td:nth-child(2)');
        const tdPrecioUnitario = fila.querySelector('td:nth-child(4)');

        if (tdCantidad && tdPrecioUnitario) {
          const cantidadTexto = tdCantidad.textContent.trim();
          const cantidad = parseInt(cantidadTexto);
          const precioUnitarioTexto = tdPrecioUnitario.textContent.replace('$', '').trim();
          const precioUnitario = parseFloat(precioUnitarioTexto === 'Precio variable' ? 0 : precioUnitarioTexto);

          if (!isNaN(cantidad) && !isNaN(precioUnitario)) {
            total += cantidad * precioUnitario;
          } else {
            console.warn("Cantidad o precio unitario no válido encontrado en la tabla de confirmados:", cantidad, precioUnitario);
          }
        }
      }
    });
  } else {
    console.warn("No se encontró la tabla de platillos confirmados para calcular el total.");
  }

  const elementoTotal = document.getElementById('totalCuenta');
  if (elementoTotal) {
    elementoTotal.textContent = `$${total.toFixed(2)}`;
  } else {
    console.warn('No se encontró el elemento con ID totalCuenta para mostrar el total.');
  }
}

document.addEventListener('DOMContentLoaded', actualizarTotalCuenta);


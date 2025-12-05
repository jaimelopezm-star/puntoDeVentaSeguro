function btnAgregarPedidoRapido() {
  window.location.href = "pedidoRapido";
}

// Función para validar el formulario y guardar el pedido
async function validarFormularioYguardarPedidoRapido(ids) {
if (validatePedidoFormRapido()) {
  await guardarPedidoRapido(ids);
}
}

// Función de validación del formulario usando jQuery Validate
function validatePedidoFormRapido() {
// Configuración de la validación con jQuery Validate
$("#pedidoFormRapido").validate({
  rules: {
    nombre: {
      required: true,
      minlength: 2
    },
  },
  messages: {
    nombre: {
      required: "Por favor, ingresa tu nombre",
      minlength: "El nombre debe tener al menos 2 caracteres"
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
let isValid = $("#pedidoFormRapido").valid();
console.log("Formulario válido:", isValid); // Para depuración
return isValid;
}


async function guardarPedidoRapido(ids) {
  let nombre = $("#nombre").val();
  let idUsuario = $("#idUsuarioInfP").val();


  let datos = new FormData();
  datos.append("nombre", nombre);
  datos.append("idUsuario", idUsuario);

  // Solo agregar los IDs si hay alguno
  if (ids && ids.length > 0) {
      datos.append("ids", ids);
  }

  let respuesta = await postFetchData("ajaxcall/pedidoRapido.ajax.php?funct=ajaxGuardarPedidoRapido", [], datos);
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
window.location.href = `pedidoRapido?id=${respuesta.idDatosPedido}&idPedido=${respuesta.idPedido}`;
}, 1500);


      /*setTimeout(function() {
          window.location.href = `pedido?id=${respuesta.pedidoId}`;
      }, 1500);*/
  } else {
      alertify.error("Error al guardar el pedido.");
  }
}






// Función principal que se encarga de confirmar los platillos y gestionar la impresión
async function confirmarPlatilloRapido(ids, idPedido, idPedidoRaiz) {
  // Convertimos el string de IDs a un array de IDs
  const idsArray = ids.split(',');

  // Mostramos un cuadro de confirmación con solo dos opciones
  const result = await Swal.fire({
    title: "¿Deseas confirmar e imprimir?",
    text: "Esta acción confirmará los pedidos y enviará a impresión.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Confirmar e Imprimir",
    cancelButtonText: "Cancelar",
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
  });

  // Si el usuario confirma
  if (result.isConfirmed) {
    // Llamamos a la función que confirma los platillos
    let allSuccessful = await confirmarPlatillosRapido(idsArray, idPedido, idPedidoRaiz);

    // Si todos los platillos se confirmaron correctamente
    if (allSuccessful) {
      // Confirmar e imprimir
      await manejarConfirmacionImpresionRapido(idsArray, idPedido, idPedidoRaiz, true);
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

// Función para confirmar los platillos de la lista
async function confirmarPlatillosRapido(idsArray, idPedido, idPedidoRaiz) {
  let allSuccessful = true;

  // Iteramos sobre cada platillo en el array de IDs
  for (const id of idsArray) {
    let datos = new FormData();
    datos.append("idDetallePedidos", id);
    datos.append("idPedido", idPedido);
    datos.append("idPedidoRaiz", idPedidoRaiz);
    datos.append("idPlatillo", id); // Asegúrate de que este campo se esté enviando

    // Enviamos los datos para confirmar el platillo
    let respuesta = await postFetchData(
      "ajaxcall/pedidoRapido.ajax.php?funct=ajaxConfirmarPlatilloPedRapido",
      [],
      datos
    );

    // Si alguna respuesta falla, paramos y marcamos que hubo un error
    if (!respuesta.success) {
      allSuccessful = false;
      break;
    }
  }

  // Devolvemos si la confirmación fue exitosa para todos los platillos
  return allSuccessful;
}

// Función para manejar la confirmación de los platillos y la impresión (solo imprime)
async function manejarConfirmacionImpresionRapido(idsArray, idPedido, idPedidoRaiz, imprimir) {
  // Preparamos los datos para confirmar la impresión
  let confirmImpresion = new FormData();
  confirmImpresion.append("idPedido", idPedidoRaiz);

  // Siempre realiza la solicitud para confirmar la impresión
  /*let respuestaImpresion = await postFetchData(
    "ajaxcall/pedidoRapido.ajax.php?funct=ajaxConfirmarImpresionRapido",
    [],
    confirmImpresion
  );*/

  // Confirmamos el cambio de estatus del pedido
  let respuestaEditarPedidoEstatus1 = await postFetchData(
    "ajaxcall/mesa.ajax.php?funct=ajaxEditarPedidoEstatus1",
    [],
    confirmImpresion
  );

  // Si la confirmación fue exitosa
  if (respuestaEditarPedidoEstatus1.success) {
    // Confirmamos los registros de impresión de los platillos
    let allPrinted = await confirmarRegistrosImpresosRapido(idsArray, idPedidoRaiz);

    // Si todos los platillos fueron confirmados como impresos
    if (allPrinted) {
      // Mostramos un mensaje de éxito
      Swal.fire({
        position: "top-end",
        icon: "success",
        title: "Platillo Confirmado e Impreso Correctamente",
        showConfirmButton: false,
        timer: 1500,
      });

      // Llamar a confirmarMesaJSPed antes de recargar la página
      // (idsArray, idsCambiarStatus, idPedido) => idsCambiarStatus puede ser igual a idsArray aquí
      await confirmarMesaJSPedRapido(idsArray.join(','), idsArray.join(','), idPedidoRaiz);

      // Recargamos la página después de un breve retraso
      setTimeout(function () {
        //location.reload();
      }, 1000);
    } else {
      // Si hubo un error al confirmar los registros impresos, mostramos un mensaje de error
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Ocurrió un error al confirmar los registros impresos. Intenta nuevamente.",
      });
    }
  } else {
    // Si hubo un error al confirmar la impresión, mostramos un mensaje de error
    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Ocurrió un error al confirmar la impresión. Intenta nuevamente.",
    });
  }
}

// Función para confirmar que cada platillo se haya registrado correctamente como impreso
async function confirmarRegistrosImpresosRapido(idsArray, idPedidoRaiz) {
  let allPrinted = true;

  // Iteramos sobre cada platillo en el array de IDs
  for (const id of idsArray) {
    let datosRegistro = new FormData();
    datosRegistro.append("idDetallePedidos", id);
    datosRegistro.append("idPedido", idPedidoRaiz);

    // Enviamos los datos para confirmar el registro de impresión
    console.log("hasta aqui bien:", id);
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

async function confirmarMesaJSPedRapido(ids, idsCambiarStatus, idPedidoRaiz) {
    const idsArray = ids.split(',');
    const idsArrayCamStatu = idsCambiarStatus.split(',');

        let allSuccessful = true;

        if (allSuccessful) {
            let datosCM = new FormData();
            datosCM.append("idPedido", idPedidoRaiz);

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
                datos.append("idPedido", idPedidoRaiz);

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

                    //$('#modalCreCuentaPed').modal('show');
                    await guardarCambiosPed();
                }
            }
        }
    
}




async function validarFormularioYactualizarPedidoRapido(idPedido, idPedidoRaiz, ids) {
if (validatePedidoFormRapido()) {
    await actualizarPedidoRapido(idPedido, idPedidoRaiz, ids);
}
}

// Función para actualizar el pedido
async function actualizarPedidoRapido(idPedido, idPedidoRaiz, ids) {
let nombre = $("#nombre").val();
let idUsuario = $("#idUsuarioInfP").val();


let datos = new FormData();
datos.append("idPedido", idPedido);
datos.append("idPedidoRaiz", idPedidoRaiz);
datos.append("nombre", nombre);
datos.append("idUsuario", idUsuario);

// Solo agregar los IDs si hay alguno
if (ids && ids.length > 0) {
    datos.append("ids", ids);
}

let respuesta = await postFetchData("ajaxcall/pedidoRapido.ajax.php?funct=ajaxActualizarPedidoRapido", [], datos);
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











// ...existing code...
async function cambiarCantidadPedRapido(idDetalle, cambio) {
  // Buscar el input de cantidad por data-detalle-id
  const input = document.querySelector(`input[data-detalle-id="${idDetalle}"]`);
  let row = null;

  if (input) {
    row = input.closest('tr');
    if (!row) {
      console.error('No se encontró la fila TR padre del input de cantidad.');
      return;
    }
  } else {
    console.error('No se encontró el input de cantidad con data-detalle-id:', idDetalle);
    return;
  }

  // Obtener el precio unitario (PU) de la columna PU (índice 5 en pedidoRapido.php)
  let pu = 0;
  // Buscar el PU en la celda que contiene el texto o badge
  const puCell = row.querySelector('td:nth-child(5)');
  if (puCell) {
    const puTexto = puCell.textContent.replace('$', '').replace('Precio variable', '0').trim();
    pu = parseFloat(puTexto) || 0;
  }

  // Obtener la unidad de medida del <td hidden> (índice 7)
  let unidadMedida = 'U';
  const unidadCell = row.querySelector('td:nth-child(7)');
  if (unidadCell) {
    unidadMedida = unidadCell.textContent.trim() || 'U';
  }

  const originalValue = parseFloat(input.value);
  let newValue = originalValue + cambio;

  // Validación según unidad de medida
  switch(unidadMedida.toUpperCase()) {
    case 'U': // Unidad
    case 'DC': // Docena
      newValue = Math.max(1, newValue);
      if (unidadMedida.toUpperCase() === 'DC') {
        newValue = Math.max(newValue, 12); // Mínimo 1 docena
      }
      newValue = Math.round(newValue);
      break;
    default: // Para unidades fraccionarias
      newValue = Math.max(0.01, newValue);
      newValue = parseFloat(newValue.toFixed(2));
  }

  // Calcular nuevo precio total
  const nuevoPrecioT = pu * newValue;

  // Bloquear controles
  input.disabled = true;
  row.querySelectorAll('button').forEach(btn => {
    if (typeof showSpinner === 'function') showSpinner(btn);
  });

  // Actualizar UI inmediatamente
  input.value = newValue;

  // Actualizar el campo de precio total (columna 4, input.precioT-input)
  const precioTInput = row.querySelector('td:nth-child(4) input.precioT-input');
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
    if (typeof actualizarTotalCuentaP === 'function') {
      actualizarTotalCuentaP();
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
    });
  }
}
// ...existing code...


// document.addEventListener("DOMContentLoaded", function () {
//     cargarHistorialGastos("dia"); // Cargar inicialmente con filtro por día

//     // Cargar historial de gastos según el filtro
//     document.getElementById("filtroHistorialGastos").addEventListener("change", function () {
//         let filtro = this.value;
//         cargarHistorialGastos(filtro);  // Actualizar la tabla de historial de gastos
//     });
// });

// Función para cargar el historial de gastos según el filtro (Día, Semana, Mes)
// function cargarHistorialGastos(filtro) {
//     let formData = new FormData();
//     formData.append("filtro", filtro);

//     // Realizamos la solicitud para obtener el historial de gastos
//     fetch('ajaxcall/historialGastos.ajax.php?funct=ajaxMostrarHistorialGastos', {
//         method: 'POST',
//         body: formData
//     })
//     .then(response => response.json())
//     .then(datos => {
//         console.log("Datos recibidos:", datos);

//         // Seleccionamos la tabla de historial de gastos por su ID
//         let tabla = document.querySelector('#tablaHistorialGastos tbody');
//         tabla.innerHTML = ''; // Limpiar la tabla antes de agregar nuevos registros

//         // Llenamos la tabla con los datos de los gastos
//         datos.forEach(gasto => {
//             let row = `
//                 <tr>
//                     <td>${gasto.idGastos}</td>
//                     <td>${gasto.fecha}</td>
//                     <td>${gasto.gastos_concepto}</td>
//                     <td>$${formatNumberWithCommas(gasto.gastos_monto)}</td>
//                     <td>
//                                         <div class="btn-group">
//                     <button class="btn btn-danger" onclick="eliminarGasto('${gasto.idGastos}')">
//                         <i class="fa-solid fa fa-trash"></i>
//                     </button>
//                 </div>
//                                     </td>
//                 </tr>
//             `;
//             tabla.innerHTML += row;
//         });
//     })
//     .catch(error => {
//         console.error("Error al cargar los datos de los gastos:", error);
//     });
// }


// Aplicar el formato cuando el usuario escriba en el campo montoEntregado


document.getElementById("gastoMontoH").addEventListener("input", function (event) {
  let inputValue = event.target.value.replace(/,/g, ""); // Eliminar comas previas
  if (!isNaN(inputValue) && inputValue !== "") {
      event.target.value = formatNumberWithCommas(inputValue);
  }
});


/* Validar y agregar gasto */
async function validarYAgregarGastoH() {
    // Verificar si el formulario es válido antes de agregar el gasto
    if (validateAgregarGastoH()) {
      await agregarGastoH();
    }
  }
  
  /* Validar formulario de agregar gasto */
  function validateAgregarGastoH() {
    // Aplicar validación al formulario
    $("#formAgregarGastoH").validate({
      rules: {
            gastoMontoH: {
                required: true,
                number: true,
                min: 1,
                normalizer: function (value) {
                    return removeCommas(value); // Eliminar comas antes de validar
                }
            },
            gastoConceptoH: {
                required: true,
                minlength: 3
            }
      },
      messages: {
        gastoMontoH: { 
          required: "El monto del gasto es obligatorio.",
          number: "Por favor, ingrese un número válido.",
          min: "El monto debe ser mayor a 0."
        },
        gastoConceptoH: { 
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
    return $("#formAgregarGastoH").valid();
  }
  
  /* Función para agregar gasto */
  async function agregarGastoH() {
    let form = document.getElementById('formAgregarGastoH');
    let datos = new FormData(form); // No pasa `cajaId` ahora

    // Asegurarse de que el monto del gasto no tenga comas antes de enviarlo
    datos.set("gastoMontoH", removeCommas(datos.get("gastoMontoH")));

    try {
        let respuesta = await fetch('ajaxcall/historialGastos.ajax.php?funct=ajaxAgregarGasto', {
            method: 'POST',
            body: datos
        });

    let resultado = await respuesta.json();

    console.log(resultado);

    if (resultado.success) {
      Swal.fire({
        position: 'top-end',
        icon: 'success',
        title: 'Gasto Agregado Correctamente',
        showConfirmButton: false,
        timer: 1500,
      });
      setTimeout(function() {
        location.reload();
      }, 1000);
    } else {
        Swal.fire('Error', 'Hubo un problema al agregar el gasto', 'error');
    }
    } catch (error) {
        console.error('Error al agregar el gasto:', error);
        Swal.fire('Error', 'Ocurrió un error al procesar la solicitud', 'error');
    }
}





async function eliminarGasto(idGasto) {
  const result = await Swal.fire({
      title: "¿Estás seguro?",
      text: "Se eliminará este registro de gasto. Esta acción no se puede deshacer.",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#3085d6",
      cancelButtonColor: "#d33",
      confirmButtonText: "Sí, eliminar",
      cancelButtonText: "Cancelar"
  });

  if (result.isConfirmed) {
      let datos = new FormData();
      datos.append("idGasto", idGasto);

      // Llamada AJAX utilizando Fetch
      let respuesta = await postFetchData(
          "ajaxcall/historialGastos.ajax.php?funct=ajaxEliminarGasto",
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
          Swal.fire("Error", "Ocurrió un error al eliminar el registro de gasto.", "error");
      }
  }
}

$(document).on('click', '#btnVaciarHistorialGastos', async function () {
    const result = await Swal.fire({
        title: "¿Estás seguro?",
        text: "Se eliminarán todos los gastos registrados. Esta acción no se puede deshacer.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar todo",
        cancelButtonText: "Cancelar",
    });

    if (result.isConfirmed) {
        let respuesta = await postFetchData(
            "ajaxcall/historialGastos.ajax.php?funct=ajaxVaciarHistorialGastos",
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




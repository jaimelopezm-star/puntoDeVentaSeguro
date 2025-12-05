// Aplicar el formato cuando el usuario escriba en el campo montoEntregado
document.getElementById("editarPrecio").addEventListener("input", function (event) {
  let inputValue = event.target.value.replace(/,/g, ""); // Eliminar comas previas
  if (!isNaN(inputValue) && inputValue !== "") {
      event.target.value = formatNumberWithCommas(inputValue);
  }
});

// Función para validar el formulario y editar el platillo
function validarYEditarPlatillo() {
  if (validateFormEditarPlatillo()) {
      editarPlatillos();
  }
}
// Función de validación del formulario usando jQuery Validate
function validateFormEditarPlatillo() {
  // Configuración de la validación con jQuery Validate
  $("#formEditarPlatillo").validate({
      rules: {
          editarPlatillo: {
              required: true,
              minlength: 2
          },

          editarPrecio: {
            number: true,
            normalizer: function (value) {
              return removeCommas(value); // Eliminar comas antes de validar
            }
        },
         
          editarCategoriaPlatillo: {
              required: true
          },
      },
      messages: {
          editarPlatillo: {
              required: "Por favor, ingresa el nombre del platillo",
              minlength: "El nombre debe tener al menos 2 caracteres"
          },
  
          editarCategoriaPlatillo: {
              required: "Por favor, selecciona una categoría"
          },

          editarPrecio: {
            number: "Por favor, ingrese un numero valido",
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
  return $("#formEditarPlatillo").valid();
}
// Función de para editarPlatillos 
async function editarPlatillos() {

  // if (validateGuardarInventarioProduccion()) {

    //$("#guardarInventarioProduccion").addClass("ocultarbtn");

    let datos = new FormData();
    datos.append("nombre", $("#editarPlatillo").val());
    datos.append("precio", removeCommas($("#editarPrecio").val()));
    datos.append("categoria", $("#editarCategoriaPlatillo").val());
    datos.append("descripcion", $("#editarDescripcion").val());
    datos.append("idplatillos", $("#idPlatillo").val());

    console.log($("#editarCategoriaPlatillo").val())


    datos.append("comentarios", $("#comentarios").val());
  
   let respuesta = await postFetchData(
      "ajaxcall/platillos.ajax.php?funct=editarPlatillo",
      [],
      datos
    );
    console.log(respuesta);
    if(respuesta["success"]==1){
      Swal.fire({
        position: 'top-end',
        icon: 'success',
        title: 'Platillo Editado Correctamente',
        showConfirmButton: false,
        timer: 1500,
      })
      setTimeout(function() {
        location.reload();
      }, 1000);
    }else{
      alertify.error("El registro no fue exitoso, intentar nuevamente.");
    }
}


// Aplicar el formato cuando el usuario escriba en el campo montoEntregado
document.getElementById("nuevoPrecio").addEventListener("input", function (event) {
  let inputValue = event.target.value.replace(/,/g, ""); // Eliminar comas previas
  if (!isNaN(inputValue) && inputValue !== "") {
      event.target.value = formatNumberWithCommas(inputValue);
  }
});

// Función para validar el formulario y agregar un nuevo platillo
async function validarYAgregarPlatilloNuevo() {
  if (validateFormAgregarPlatilloNuevo()) {
    await agregarPlatilloNuevo();
  }
}

// Función de validación del formulario usando jQuery Validate
function validateFormAgregarPlatilloNuevo() {
  // Configuración de la validación con jQuery Validate
  $("#formAgregarPlatilloNuevo").validate({
    rules: {
      nuevoPlatillo: {
        required: true,
        minlength: 2
      },
      nuevoPrecio: {
        number: true,
        normalizer: function (value) {
          return removeCommas(value); // Eliminar comas antes de validar
        }
      },
      
      CategoriaPlatillo: {
        required: true
      },
      
    },
    messages: {
      nuevoPlatillo: {
        required: "Por favor, ingresa el nombre del platillo",
        minlength: "El nombre debe tener al menos 2 caracteres"
      },
      CategoriaPlatillo: {
        required: "Por favor, selecciona una categoría"
      },
      nuevoPrecio: {
        number: "Por favor, agrege un numero valido"
      },
      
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

  // Devuelve verdadero si el formulario es válido
  return $("#formAgregarPlatilloNuevo").valid();
}

// Función para agregar el platillo al backend
async function agregarPlatilloNuevo() {
  let datos = new FormData();
  datos.append("nombre", $("#nuevoPlatillo").val());
  datos.append("precio", removeCommas($("#nuevoPrecio").val()));
  datos.append("categoria", $("#CategoriaPlatillo").val());
  datos.append("descripcion", $("#nuevoDescripcion").val());

  // Enviar los datos al backend
  let respuesta = await postFetchData(
    "ajaxcall/platillos.ajax.php?funct=guardarPlatillo",
    [],
    datos
  );

  // Verificar la respuesta del servidor
  if (respuesta.success == 1) {
    Swal.fire({
      position: 'top-end',
      icon: 'success',
      title: 'Platillo agregado correctamente',
      showConfirmButton: false,
      timer: 1500,
    });
    setTimeout(function () {
      location.reload();
    }, 1000);
  } else {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'El registro no fue exitoso, intenta nuevamente.'
    });
  }
}





async function btnEditarPlatillo(idPlatillo) {

  $idPlatillo = idPlatillo;
  var datos = new FormData();
  datos.append("idUsuario", idUsuario);
  datos.append("idPlatillo", idPlatillo);


  let respuesta = await postFetchData(
      "ajaxcall/platillos.ajax.php?funct=infoPlatilloById",
      [],
      datos
  );
  console.log(respuesta);

  if (respuesta.success) {
      $("#idPlatillo").val(respuesta.data[0].idplatillos);
      $("#editarPlatillo").val(respuesta.data[0].nombrePlatillo);
      $("#editarPrecio").val(respuesta.data[0].precio);
      $("#editarCategoriaPlatillo").val(respuesta.data[0].categoria);
      $("#editarDescripcion").val(respuesta.data[0].descripcion);
      
    }

  }


//ELIMINAR PLATILLO
async function eliminarPlatillo(idPlatillo){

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
        
        datos.append("idPlatillo", idPlatillo);


        let respuesta = await postFetchData(
            "ajaxcall/platillos.ajax.php?funct=eliminarPlatillo",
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



async function activarDesactivarPlatillo(idPlatillo, estadoPlatillo) {
  let datos = new FormData();

  datos.append("idPlatillo", idPlatillo);
  datos.append("estadoPlatillo", estadoPlatillo);

  let isActivated = await postFetchData(
    "ajaxcall/platillos.ajax.php?funct=activarDesactivarPlatillo",
    [],
    datos
  );

  if (isActivated.success) {
    // if (estadoUsuario == 0) {
    //   $("#btnActivarDesactivar_" + idUsuario).removeClass("btn-success");
    //   $("#btnActivarDesactivar_" + idUsuario).addClass("btn-danger");
    //   $("#btnActivarDesactivar_" + idUsuario).html("Desactivado");
    //   $("#btnActivarDesactivar_" + idUsuario).attr(
    //     "onClick",
    //     "activarDesactivarUsuario('" + idUsuario + "','1')"
    //   );
    // } else {
    //   $("#btnActivarDesactivar_" + idUsuario).addClass("btn-success");
    //   $("#btnActivarDesactivar_" + idUsuario).removeClass("btn-danger");
    //   $("#btnActivarDesactivar_" + idUsuario).html("Activado");
    //   $("#btnActivarDesactivar_" + idUsuario).attr(
    //     "onClick",
    //     "activarDesactivarUsuario('" + idUsuario + "','0')"
    //   );
    // }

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
    Swal.fire({
      position: 'top-end',
      icon: 'error',
      title: 'Error al actualizar',
      text: 'Ha ocurrido un error, intentalo mas tarde',
      showConfirmButton: false,
      timer: 1500
    });
  }

  
}


  
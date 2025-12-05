/**
 * Check if email is already registered
 * @param {email a revisar} email
 */
async function validarUsuarioExistente(email) {
  $(".alert").remove();

  if (email.value != "" && email.value != null) {
    var datos = new FormData();

    datos.append("email", email.value);

    let respuesta = await postFetchData(
      "ajaxcall/usuarios.ajax.php?funct=validarEmail",
      [],
      datos
    );
      console.log("Validate user",respuesta);
    if (respuesta.success) {
      $("#nuevoEmail")
      .parent()
      .after(
        "<div class='alert alert-warning'>El email '" +
        email.value +
          "' ya existe, elige uno diferente</div>"
      );
      $("#nuevoEmail").val("");
    }
  }
}

/**
 * Activate or deactivate user
 * @param {id user to update} idUsuario
 * @param {status user to update} estadoUsuario
 */
async function activarDesactivarUsuario(idUsuario, estadoUsuario) {
  let datos = new FormData();

  datos.append("idUsuario", idUsuario);
  datos.append("estadoUsuario", estadoUsuario);

  let isActivated = await postFetchData(
    "ajaxcall/usuarios.ajax.php?funct=activarDesactivarUsuario",
    [],
    datos
  );

  if (isActivated.success) {
    if (estadoUsuario == 0) {
      $("#btnActivarDesactivar_" + idUsuario).removeClass("btn-success");
      $("#btnActivarDesactivar_" + idUsuario).addClass("btn-danger");
      $("#btnActivarDesactivar_" + idUsuario).html("Desactivado");
      $("#btnActivarDesactivar_" + idUsuario).attr(
        "onClick",
        "activarDesactivarUsuario('" + idUsuario + "','1')"
      );
    } else {
      $("#btnActivarDesactivar_" + idUsuario).addClass("btn-success");
      $("#btnActivarDesactivar_" + idUsuario).removeClass("btn-danger");
      $("#btnActivarDesactivar_" + idUsuario).html("Activado");
      $("#btnActivarDesactivar_" + idUsuario).attr(
        "onClick",
        "activarDesactivarUsuario('" + idUsuario + "','0')"
      );
    }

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

/* Validar y agregar usuario */
async function validarYAgregarUsuario() {
  if (validateAgregarUsuario()) {
    await agregarUsuario();
  }
}

/* Función para agregar usuario */
async function agregarUsuario() {
  let datos = new FormData();
  datos.append("nuevoNombre", $("#nuevoNombre").val());
  datos.append("nuevoEmail", $("#nuevoEmail").val());
  datos.append("nuevoPassword", $("#nuevoPassword").val());
  datos.append("nuevoRol", $("#nuevoRol").val());
  datos.append("idUsuario", $("#idUsuario").val());

  let foto = $("#nuevaFoto")[0].files[0];
  if (foto) {
    datos.append("foto", foto);
  }

  let respuesta = await postFetchData(
    "ajaxcall/usuarios.ajax.php?funct=agregarUsuarios",
    [],
    datos
  );

  if (respuesta["success"] == 1) {
    Swal.fire({
      position: 'top-end',
      icon: 'success',
      title: 'Agregado Correctamente',
      showConfirmButton: false,
      timer: 1500,
    });
    setTimeout(function() {
      location.reload();
    }, 1000);
  } else {
    alertify.error("El registro no fue exitoso, intentar nuevamente.");
  }
}

/* Validar formulario de agregar usuario */
function validateAgregarUsuario() {
  $("#formAgregarUsuario").validate({
    rules: {
      nuevoNombre: { required: true },
      nuevoEmail: { required: true, email: true },
      nuevoPassword: { required: true, minlength: 6 },
      nuevoRol: { required: true }
    },
    messages: {
      nuevoNombre: { required: "El nombre es obligatorio" },
      nuevoEmail: { required: "El email es obligatorio", email: "Ingrese un email válido" },
      nuevoPassword: { required: "La contraseña es obligatoria", minlength: "La contraseña debe tener al menos 6 caracteres" },
      nuevoRol: { required: "Seleccione un rol" }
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

  return $("#formAgregarUsuario").valid();
}

/* Función para previsualizar la imagen seleccionada */
$("#nuevaFoto").change(function() {
  let reader = new FileReader();
  reader.onload = function(e) {
    $(".previsualizar").attr("src", e.target.result);
  }
  reader.readAsDataURL(this.files[0]);
});




/* Agregar Ver imagen en grande */
function verImagenEnGrandeUsuarios(urlImagen) {
  // Crea un elemento de imagen en el modal
  var $imagenEnGrande = $('<img src="' + urlImagen + '" class="img-fluid">');

  // Crea el contenido del modal
  var $modalContent = $('<div class="modal-content">').append($imagenEnGrande);

  // Crea el modal utilizando Bootstrap
  var $modalDialog = $('<div class="modal-dialog modal-dialog-centered">').append($modalContent);

  // Crea el modal utilizando Bootstrap
  var $modal = $('<div class="modal">').append($modalDialog);

  // Abre el modal
  $modal.modal('show');
}

/* Cuando cambia la imagen en el lector */
$(".nuevaFoto").change((data) => {
  var imagen = data.target.files[0];

  if (imagen["type"] != "image/jpeg" && imagen["type"] != "image/png") {
    $(".nuevaFoto").val("");

    swal.fire({
      icon: "error",
      title: "¡Error al subir la imagen!",
      text: "¡La imagen debe estar en formato PNG o JPG!",
      showConfirmButton: true,
      confirmButtonText: "Cerrar",
    });
  } else if (imagen["size"] > 2000000) {
    $(".nuevaFoto").val("");

    swal.fire({
      icon: "error",
      title: "¡Error al subir la imagen!",
      text: "¡La imagen no debe pesar más de 2MB!",
      showConfirmButton: true,
      confirmButtonText: "Cerrar",
    });
  } else {
    let datosImagen = new FileReader();

    datosImagen.readAsDataURL(imagen);

    $(datosImagen).on("load", (event) => {
      let rutaImagen = event.target.result;

      $(".previsualizar").attr("src", rutaImagen);
    });
  }
});

// Cuando le dan click al boton de editar usuario, dentro de la vista (tablas)
async function btnEditarUsuario(idUsuario) {
  var datos = new FormData();
  datos.append("idUsuario", idUsuario);

  let respuesta = await postFetchData(
      "ajaxcall/usuarios.ajax.php?funct=infoUserById",
      [],
      datos
  );
  console.log(respuesta);

  if (respuesta.success) {
      $("#editaridUsuario").val(respuesta.data[0].idUsuario);
      $("#editarNombre").val(respuesta.data[0].nombreUsuario);
      $("#editarEmail").val(respuesta.data[0].email);
      // NO cargar la contraseña por seguridad - el campo queda vacío
      $("#editarPassword").val("");
      $("#editarRol").val(respuesta.data[0].idRol);
      $("#idEditarFotoUsuario").val(respuesta.data[0].idFotosUsuarios);
  
      console.log(respuesta.data[0].url);
      console.log("aaaa");
  
      if (respuesta.data[0].url != "" && respuesta.data[0].url != null) {
      console.log("entro sss")
      $(".previsualizar").attr("src", respuesta.data[0].url);
      } else {
      $(".previsualizar").attr("src", "images/anonymous.png");
      }
    }

  }

//Cuando se le da en el boton de guardar dentro del modal de editar usuario
// Función para editar usuario
async function editarUsuario() {
  // Validar el formulario antes de enviar
  if ($("#formEditarUsuario").valid()) {
    let datos = new FormData();
    
    datos.append("idUsuario", $("#editaridUsuario").val());
    datos.append("nombreUsuario", $("#editarNombre").val());
    
    // Solo enviar password si se proporcionó uno nuevo
    let nuevoPassword = $("#editarPassword").val();
    if (nuevoPassword && nuevoPassword.trim() !== "") {
      datos.append("password", nuevoPassword);
    }
    
    datos.append("idRol", $("#editarRol").val());
    datos.append("idFotosUsuarios", $("#idEditarFotoUsuario").val());

    let foto = $("#editarFoto")[0].files[0];
    if (foto) {
      datos.append("foto", foto);
    }

    let respuesta = await postFetchData(
      "ajaxcall/usuarios.ajax.php?funct=editarUsuario",
      [],
      datos
    );
    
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
    } else {
      alertify.error("El registro no fue exitoso, intentar nuevamente.");
    }
  }
}

// Validar formulario de editar usuario
$(document).ready(function() {
  $("#formEditarUsuario").validate({
    rules: {
      editarNombre: {
        required: true
      },
      editarPassword: {
        minlength: 6
        // NO es required - es opcional al editar
      },
      editarRol: {
        required: true
      }
    },
    messages: {
      editarNombre: {
        required: "Por favor, ingrese el nombre."
      },
      editarPassword: {
        minlength: "La contraseña debe tener al menos 6 caracteres (dejar vacío para no cambiarla)."
      },
      editarRol: {
        required: "Seleccione un rol."
      }
    },
    errorElement: "div",
    errorPlacement: function(error, element) {
      error.addClass("invalid-feedback");
      element.closest(".input-group").append(error);
    },
    highlight: function(element) {
      $(element).addClass("is-invalid");
    },
    unhighlight: function(element) {
      $(element).removeClass("is-invalid");
    }
  });
});


//Cuando se le da en el boton de guardar dentro del modal de editar usuario
async function eliminarUsuario(idUsuario, url, idFotosUsuarios ){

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
        
        datos.append("idUsuario", idUsuario);

        datos.append("idFotosUsuarios", idFotosUsuarios);

        datos.append("foto", url);

        

        let respuesta = await postFetchData(
            "ajaxcall/usuarios.ajax.php?funct=eliminarUsuario",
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


function togglePasswordVisibility(fieldId, toggleButton) {
  // Obtener el input de contraseña por su ID
  const passwordField = document.getElementById(fieldId);
  const icon = toggleButton.querySelector("i");

  // Alternar el tipo de campo entre 'password' y 'text'
  if (passwordField.type === "password") {
      passwordField.type = "text";
      icon.classList.remove("fa-eye-slash");
      icon.classList.add("fa-eye");
  } else {
      passwordField.type = "password";
      icon.classList.remove("fa-eye");
      icon.classList.add("fa-eye-slash");
  }
}





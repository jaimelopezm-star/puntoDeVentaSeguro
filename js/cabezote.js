/**
 * CCAMBIAMOS ENTRE DARK Y LIGTH MODE Y ACTUALIZAMOS ICON
 */
function darkMode() {
  var body = document.body;
  var classBody = body.classList;
  var icon = document.getElementById("darkMode");

  if (classBody.contains("dark-mode")) {
    classBody.remove("dark-mode");
    localStorage.setItem("dark-mode", "false");
    icon.innerHTML = "<i class='fas fa-moon'></i>";
 
  } else {
    classBody.add("dark-mode");
    localStorage.setItem("dark-mode", "true");
    icon.innerHTML = "<i class='far fa-moon'></i>";
   
  }

}

/* -------------------------------------------------------------------------- */
/*            COLOCAMOS AUTOMATICAMENTE EL ULTIMO SELECCIONADO                */
/* -------------------------------------------------------------------------- */
var mode = localStorage.getItem("dark-mode");
var icon = document.getElementById("darkMode");
var body = document.body;

if (mode == "true") {
  body.classList.add("dark-mode");
  icon.innerHTML = "<i class='far fa-moon'></i>";
} else {
  body.classList.remove("dark-mode");
  icon.innerHTML = "<i class='fas fa-moon'></i>";
}



// nuevo
function checkCancellationRequests() {
  $.ajax({
      url: 'ajaxcall/mesa.ajax.php?funct=getCancellationRequests',
      method: 'GET',
      dataType: 'json',
      success: function(response) {
          var count = response.count;
          updateCancellationNotification(count);

          if (count > 0) {
              showNotificationEmergente(count);
          }
      },
      error: function(error) {
          console.log('Error al obtener las solicitudes de cancelación:', error);
      }
  });
}

function updateCancellationNotification(count) {
  /*if (count > 0) {
      $('#cancellationNotification').text(count).show();  // Para el menú contraído
      
  } else {
      $('#cancellationNotification').hide();  // Oculta si no hay solicitudes
      $('#cancellationNotificationText').hide();  // Oculta si no hay solicitudes
  }*/
      if (count > 0) {
        cancellationNotificationText.textContent = count;
        cancellationNotificationText.style.display = 'inline';  // Muestra el badge en el ícono
    } else {
        cancellationNotificationText.style.display = 'none';  // Oculta si no hay notificaciones
    }

}

function showNotificationEmergente(count) {
  // Reproducir sonido de notificación
  let audio = new Audio('upload/sounds/notificacion.mp3');  // Cambia la ruta si el archivo está en otro lugar
  audio.play();

  // Mostrar notificación emergente con SweetAlert como toast
  // Mostrar notificación con Toastr
  toastr.info('¡Tienes ' + count + ' solicitudes de cancelación pendientes!', 'Notificación', {
    timeOut: 3000,  // Duración en milisegundos
    closeButton: true,
    progressBar: true,
    positionClass: 'toast-top-right'
});
}


// Llamar a la función inicialmente
checkCancellationRequests();

// Configurar intervalo para verificar cada 30 segundos
setInterval(checkCancellationRequests, 4000);

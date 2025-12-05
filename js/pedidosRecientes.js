// Inicializamos la tabla de pedidos recientes si no está ya inicializada
let tablaPedidosRecientes = null;

$(document).ready(function() {
    if (!$.fn.DataTable.isDataTable('#tablaPedidosRecientes')) {
        tablaPedidosRecientes = $('#tablaPedidosRecientes').DataTable();
    }

    // Hacer la primera llamada para cargar los pedidos cuando se carga la página
    obtenerPedidosRecientes();
});

// Función para obtener los pedidos recientes y actualizar la tabla
async function obtenerPedidosRecientes() {
    try {
        let respuesta = await fetch('ajaxcall/pedidosRecientes.ajax.php?funct=ajaxObtenerPedidosRecientes');
        let data = await respuesta.json();

        if (data.success) {
            actualizarVistaPedidos(data.data);
            actualizarPedidoNotification(data.data.length);

            // Si hay nuevos pedidos, mostrar la notificación emergente
            if (data.data.length > 0) {
                mostrarNotificacionEmergente(data.data.length); // Muestra una alerta emergente con la cantidad de nuevos pedidos
            }
        }
    } catch (error) {
        console.log("Error al obtener pedidos recientes:", error);
    }
}

// Función para actualizar solo la tabla de pedidos recientes
function actualizarVistaPedidos(pedidos) {
    if (tablaPedidosRecientes) {
        // Limpiar la tabla sin destruirla
        tablaPedidosRecientes.clear().draw();

        // Añadir las nuevas filas
        pedidos.forEach(pedido => {
            tablaPedidosRecientes.row.add([
                pedido.idPedido,
                pedido.idMesa,
                pedido.tiempoEspera,
                `$${pedido.precio_total}`,
                pedido.nombreUsuario,
                `<div class="btn-group">
                    <button class="btn btn-primary" onclick="verDetallePedido('${pedido.idPedido}')">Ver Detalle</button>
                </div>`
            ]).draw(false);  // No redibujar la tabla en cada adición
        });
    }
}


// Función para actualizar el contador de notificaciones en el menú lateral
function actualizarPedidoNotification(count) {
    let pedidoNotification = document.getElementById('pedidoNotification');

    if (count > 0) {
        pedidoNotification.textContent = count;
        pedidoNotification.style.display = 'inline';  // Mostrar el badge pequeño en el ícono
    } else {
        pedidoNotification.style.display = 'none';  // Ocultar si no hay notificaciones
    }
}


// Mostrar notificación emergente de nuevos pedidos recientes
// Mostrar notificación emergente de nuevos pedidos recientes con sonido
// function mostrarNotificacionEmergente(count) {
//     // Reproducir sonido de notificación
//     let audio = new Audio('upload/sounds/notificacion.mp3');  // Cambia la ruta si el archivo está en otro lugar
//     audio.play();

//     toastr.info('¡Tienes ' + count + ' nuevos pedidos', 'Notificación', {
//     timeOut: 3000,  // Duración en milisegundos
//     closeButton: true,
//     progressBar: true,
//     positionClass: 'toast-top-right'
// });

    

    // Mostrar notificación emergente con SweetAlert
   /* Swal.fire({
        position: 'top-end',
        icon: 'info',
        title: `¡Tienes ${count} nuevos pedidos!`,
        showConfirmButton: false,
        timer: 3000,
        toast: true,  // Estilo toast para que no sea invasivo
        customClass: {
            popup: 'colored-toast'  // Usa la misma clase para aplicar estilos dependiendo del modo
        }
    });*/
//}


// Verificar cada 20 segundos si hay nuevos pedidos recientes
setInterval(obtenerPedidosRecientes, 4000);


function verDetallePedidoP(idPedido) {
    window.location.href = `pedido?id=${idPedido}`;
}

//este es para ver comandas generales. YA NO LO OCUPO 
function verTicketComandas(idPedido) {
    // Asume que los PDFs están almacenados en la carpeta "brulestikets" con un formato de nombre específico
    //let pdfUrl = `/proyectos/sisPlayaDelCarmen/brulestikets/ticket_${idPedido}.pdf`;
    let pdfUrl = `/proyectos/sisPlayaDelCarmen/comandas/comanda_${idPedido}.pdf`;
    // Abre el PDF en una nueva pestaña o ventana
    window.open(pdfUrl, '_blank');
}


//este es para ve comandas Actualizadas YA NO LO OCUPO
async function verTicketComandasR(idPedido) {
    // Define la URL del PDF basado en el formato de nombre de archivo específico
    let pdfUrl = `/proyectos/sisPlayaDelCarmen/comandas/comandaR_${idPedido}.pdf`;

    try {
        // Realiza una solicitud fetch para verificar si el archivo existe
        let response = await fetch(pdfUrl, { method: 'HEAD' });
        
        // Si la respuesta es exitosa (código 200), abre el archivo
        if (response.ok) {
            window.open(pdfUrl, '_blank');
        } else {
            // Si el archivo no existe (por ejemplo, un 404), muestra una alerta
            Swal.fire({
                icon: "warning",
                title: "Sin datos disponibles",
                showConfirmButton: false,
                timer: 1500
              });
        }
    } catch (error) {
        // Si ocurre algún error, muestra una alerta de error
        alert("Hubo un problema al verificar el archivo. Por favor, intenta nuevamente.");
        console.error(error);
    }
}


//IMPIRMIR COMANDA R
async function imprimirComandaR(idPedido) {
    // Define la URL del archivo PDF que se va a imprimir
    let pdfUrl = `/proyectos/sisPlayaDelCarmen/comandas/comandaR_${idPedido}.pdf`;
  
    // Abre el PDF en una nueva ventana para la impresión
    let printWindow = window.open(pdfUrl, "_blank");
  
    if (printWindow) {
      printWindow.print();
  
      // Verifica cada segundo si la ventana se ha cerrado
      let printCheckInterval = setInterval(async function () {
        if (printWindow.closed) {
          clearInterval(printCheckInterval);
  
          // Después de cerrar la ventana de impresión, enviar solicitud para actualizar el estatus
          let datos = new FormData();
          datos.append("idPedido", idPedido);
  
          let respuesta = await postFetchData(
            "ajaxcall/comanda.ajax.php?funct=ajaxActualizarEstatusImpresion",
            [],
            datos
          );
  
          if (respuesta["success"]) {
            Swal.fire({
              position: 'top-end',
              icon: 'success',
              title: 'Estatus de impresión actualizado correctamente',
              showConfirmButton: false,
              timer: 1500,
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: 'No se pudo actualizar el estatus de impresión.'
            });
          }
        }
      }, 1000);
    } else {
      Swal.fire({
        icon: "error",
        title: "Error al intentar imprimir",
        text: "No se pudo abrir la ventana de impresión.",
        showConfirmButton: true
      });
    }
  }


  // Imprimir comanda completa
async function imprimirComandaCompleta(idPedido) {
    try {
        let formData = new FormData();
        formData.append("idPedido", idPedido);

        let response = await fetch("ajaxcall/pedidosRecientes.ajax.php?funct=ajaxImprimirComandaCompleta", {
            method: "POST",
            body: formData,
        });

        let result = await response.json();

        if (result===true) {
            Swal.fire({
                icon: "success",
                title: "Imprimiendo Comanda Completa...",
                showConfirmButton: false,
                timer: 1500,
            });
        } else {
            Swal.fire({
                icon: "error",
                title: "Error al imprimir",
                text: result.msg || "Ocurrió un error al intentar imprimir.",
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

// Imprimir comanda adicional
async function imprimirComandaAdicion(idPedido) {
    try {
        let formData = new FormData();
        formData.append("idPedido", idPedido);

        let response = await fetch("ajaxcall/pedidosRecientes.ajax.php?funct=ajaxImprimirComandaReciente", {
            method: "POST",
            body: formData,
        });

        let result = await response.json();

        if (result===true) {
            Swal.fire({
                icon: "success",
                title: "Imprimiendo Comanda de Adición...",
                showConfirmButton: false,
                timer: 1500,
            });
        } else {
            Swal.fire({
                icon: "error",
                title: "Error al imprimir",
                text: result.msg || "Ocurrió un error al intentar imprimir.",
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


/*
  async function imprimirComandaConBluetooth(idPedido) {
    try {
        // Solicitar dispositivo Bluetooth (nombre y servicios específicos de la impresora)
        const device = await navigator.bluetooth.requestDevice({
            filters: [{ name: 'Bluetooth Printer' }],
            optionalServices: ['49535343-fe7d-4ae5-8fa9-9fafd205e455'] // Reemplazar con el UUID correcto
        });
        
        const server = await device.gatt.connect();
        const service = await server.getPrimaryService('49535343-8841-43f4-a8d4-ecbe34729bb3'); // Reemplazar con el UUID correcto
        const characteristic = await service.getCharacteristic('characteristic-uuid'); // Reemplazar con el UUID correcto

        // Convertir los datos a imprimir en comandos ESC/POS
        const comanda = "\x1B\x40" + // Inicializa la impresora
                        `Comanda R: Pedido #${idPedido}\n` +
                        "------------------\n" +
                        "Platillo 1: $10\n" +
                        "Platillo 2: $15\n" +
                        "\x0A\x0A\x0A"; // Tres saltos de línea

        const encoder = new TextEncoder();
        await characteristic.writeValue(encoder.encode(comanda));
        
        Swal.fire({
            icon: 'success',
            title: 'Impresión exitosa',
            text: 'La comanda se ha impreso correctamente.',
        });
    } catch (error) {
        console.error('Error al conectar con la impresora e imprimir:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error al imprimir',
            text: 'No se pudo imprimir la comanda a través de Bluetooth.',
        });
    }
}
*/


async function abrirModalAsignarMesa(idPedido) {
    // Guardar el ID del pedido
    window.idPedidoSeleccionado = idPedido;

    // Solicitar las mesas disponibles al servidor
    let formData = new FormData();
    let responseMesas = await fetch("ajaxcall/pedidosRecientes.ajax.php?funct=ajaxObtenerMesas", {
        method: "POST",
        body: formData,
    });

    // Obtener las mesas ocupadas
    let responseMesasOcupadas = await fetch("ajaxcall/pedidosRecientes.ajax.php?funct=ajaxObtenerMesasOcupadas", {
        method: "POST",
        body: formData,
    });

    // Convertir las respuestas a JSON
    let mesas = await responseMesas.json();
    let mesasOcupadas = await responseMesasOcupadas.json();

    // Crear un array para almacenar el estado de las mesas
    const estadoMesas = mesas.map(mesa => {
        // Verificar si la mesa está ocupada
        const ocupada = mesasOcupadas.some(mesaOcupada => mesaOcupada.idMesa === mesa.numMesa);
        return {
            idMesa: mesa.numMesa, // Asegúrate de que esto sea una cadena
            estatus: ocupada ? 1 : 0,
        };
    });

    // Cargar las mesas en el modal
    const contenedorMesas = document.getElementById("contenedorMesas");
    contenedorMesas.innerHTML = "";

    estadoMesas.forEach(mesa => {
        const ocupada = mesa.estatus === 1 ? 'disabled' : '';
        const clase = mesa.estatus === 1 ? 'btn-danger' : 'btn-success';
        contenedorMesas.innerHTML += `
            <div class="col-3">
                <button class="btn ${clase} btn-block mb-3" onclick="seleccionarMesa('${mesa.idMesa}')" ${ocupada}>
                    Mesa ${mesa.idMesa}
                </button>
            </div>
        `;
    });

    // Mostrar el modal de mesas
    $('#modalSeleccionarMesa').modal('show');
}

function seleccionarMesa(idMesa) {
    console.log("Mesa seleccionada:", idMesa); // Verifica que esto se muestre en la consola
    window.idMesaSeleccionada = idMesa; // Asegúrate de que esto sea una cadena
    alert(`Mesa ${idMesa} seleccionada. Ahora selecciona un mesero.`);

    // Ocultar el modal de mesas
    $('#modalSeleccionarMesa').modal('hide');

    // Mostrar el modal de meseros
    abrirModalSeleccionarMesero();
}

async function abrirModalSeleccionarMesero() {
    // Obtener los meseros disponibles
    let formData = new FormData();
    let responseMeseros = await fetch("ajaxcall/pedidosRecientes.ajax.php?funct=ajaxObtenerMeserosHoy", {
        method: "POST",
        body: formData,
    });

    let meseros = await responseMeseros.json();

    // Cargar los meseros en el modal
    const contenedorMeseros = document.getElementById("contenedorMeseros");
    contenedorMeseros.innerHTML = "";

    meseros.forEach(mesero => {
        contenedorMeseros.innerHTML += `
            <div class="col-3">
                <button class="btn btn-primary btn-block mb-3" onclick="seleccionarMesero(${mesero.idUsuario})">
                    ${mesero.nombreUsuario}
                </button>
            </div>
        `;
    });

    // Mostrar el modal de meseros
    $('#modalSeleccionarMesero').modal('show');
}

function seleccionarMesero(idMesero) {
    console.log("Mesero seleccionado:", idMesero);
    window.idMeseroSeleccionado = idMesero;

    // Ocultar el modal de meseros
    $('#modalSeleccionarMesero').modal('hide');

    // Asignar la mesa y el mesero
    asignarMesa(window.idMesaSeleccionada, idMesero);
}

async function asignarMesa(idMesa, idMesero) {
    console.log("Asignando mesa:", idMesa, "y mesero:", idMesero);

    let formData = new FormData();
    formData.append("funct", "ajaxAsignarMesa");
    formData.append("idPedido", window.idPedidoSeleccionado);
    formData.append("idMesa", idMesa); // Asegúrate de que esto sea una cadena
    formData.append("idMesero", idMesero);

    let response = await fetch("ajaxcall/pedidosRecientes.ajax.php?funct=ajaxAsignarMesa", {
        method: "POST",
        body: formData,
    });

    let resultado = await response.json();
    console.log("Respuesta del servidor:", resultado);

    if (resultado.success) {
        alert("Mesa y mesero asignados correctamente");
        location.reload(); // Recargar la página para reflejar los cambios
    } else {
        alert("Error al asignar la mesa y el mesero: " + resultado.msg);
    }
}



  
  

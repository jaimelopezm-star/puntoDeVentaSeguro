// Función para obtener platillos de múltiples pedidos seleccionados
async function obtenerPlatillosPedidos() {
    const checkboxes = document.querySelectorAll('.checkbox-pedido:checked');
    const pedidosSeleccionados = Array.from(checkboxes).map(checkbox => checkbox.value);

    if (pedidosSeleccionados.length === 0) {
        alert("Por favor selecciona al menos un pedido.");
        return;
    }

    let datos = new FormData();
    datos.append("idPedidos", JSON.stringify(pedidosSeleccionados));

    try {
        const respuesta = await fetch("ajaxcall/platillosPedidosRecientes.ajax.php?funct=ajaxObtenerPedidosSeleccionados", {
            method: 'POST',
            body: datos,
        });

        const data = await respuesta.json();

        if (data.error) {
            console.error(data.error);
            mostrarErrorPlatillos(data.error);
        } else {
            anexarPlatillosATabla(data);
        }
    } catch (error) {
        console.error("Error al obtener los platillos:", error);
        mostrarErrorPlatillos("Error en la comunicación con el servidor.");
    }
}
// Función para procesar y anexar los platillos a las tablas dinámicas
function anexarPlatillosATabla(platillos) {
    const platillosContent = document.getElementById('platillos-content');
    const resumenContent = document.getElementById('resumen-content');

    // Destruir DataTables previas
    if ($.fn.DataTable.isDataTable('#tabla-platillos')) {
        $('#tabla-platillos').DataTable().destroy();
    }
    if ($.fn.DataTable.isDataTable('#tabla-resumen')) {
        $('#tabla-resumen').DataTable().destroy();
    }

    // Limpiar las tablas antes de anexar nuevos datos
    platillosContent.innerHTML = '';
    resumenContent.innerHTML = '';

    // Contador para el resumen de platillos
    const resumen = {};

    // Crear filas en la tabla de platillos
    platillos.forEach(platillo => {
        const mesaOCliente = (platillo.idMesa === "0" || platillo.idMesa === 0) ? platillo.nombreDatoPedido : platillo.idMesa;

        const row = `
            <tr>
                <td>${mesaOCliente}</td>
                <td>${platillo.nombreUsuario}</td>
                <td>${platillo.nombrePlatillo}</td>
                <td>${platillo.cantidad}</td>
                <td>${platillo.precioPlatillo}</td>
                <td>${platillo.comentarioPlatillo}</td>
            </tr>
        `;
        platillosContent.innerHTML += row;

        // Actualizar el contador del resumen
        resumen[platillo.nombrePlatillo] = (resumen[platillo.nombrePlatillo] || 0) + Number(platillo.cantidad);

    });

    // Crear filas en la tabla de resumen
    for (const [platillo, total] of Object.entries(resumen)) {
        const resumenRow = `
            <tr>
                <td>${platillo}</td>
                <td>${total}</td>
            </tr>
        `;
        resumenContent.innerHTML += resumenRow;
    }

    // Mostrar las tablas de detalle y resumen
    document.getElementById('detalle-platillos').style.display = 'block';
    document.getElementById('resumen-platillos').style.display = 'block';

    // Re-inicializar DataTables con configuración estándar
    inicializarDataTable('#tabla-platillos');
    inicializarDataTable('#tabla-resumen');
}

// Función para inicializar DataTables con configuración personalizada
function inicializarDataTable(selector) {
    $(selector).DataTable({
        paging: true,
        searching: true,
        ordering: true,
        responsive: true,
        language: {
            url: "js/Spanish.json" // Asegúrate de que este archivo esté en el lugar correcto
        }
    });
}





function mostrarErrorPlatillos(mensaje) {
    const platillosContent = document.getElementById('platillos-content');
    platillosContent.innerHTML = `<tr><td colspan="5">${mensaje}</td></tr>`;
    document.getElementById('detalle-platillos').style.display = 'block';
}

document.getElementById('cargar-platillos').addEventListener('click', obtenerPlatillosPedidos);

// Variables globales para los totales
let totalGanancias = 0;
let totalGastos = 0;

document.addEventListener("DOMContentLoaded", function () {
    // Cargar inicialmente con filtro por día
    cargarCuentasPagadas("dia");
    cargarGastos("dia");

    // Cargar tanto cuentas pagadas como gastos según el filtro seleccionado
    document.getElementById("filtroInforme").addEventListener("change", function () {
        let filtro = this.value;
        cargarCuentasPagadas(filtro);  // Actualizar la gráfica de cuentas pagadas
        cargarGastos(filtro);         // Actualizar la gráfica de gastos
        actualizarTotales();          // Actualizar los totales
    });
});

// Función para actualizar los totales de ganancias y gastos
function actualizarTotales() {
    // Actualizamos los totales en el DOM con los valores de las variables globales
    document.getElementById("totalGanancias").innerText = `$${totalGanancias.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    document.getElementById("totalGastos").innerText = `$${totalGastos.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

// Función para cargar las cuentas pagadas
function cargarCuentasPagadas(filtro) {
    let formData = new FormData();
    formData.append("filtro", filtro);

    fetch('ajaxcall/cuentasPagadas.ajax.php?funct=ajaxMostrarCuentasPagadas', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(datos => {
        if (datos.success) {
            let totalPagos = [];
            let etiquetas = [];

            totalGanancias = 0;  // Resetear el total de ganancias antes de calcular

            // Dependiendo del filtro (día, semana, mes), calculamos las ganancias
            if (filtro === 'dia') {
                let ingresosPorDia = {};
                datos.data.forEach(cuenta => {
                    let fechaPago = cuenta.fecha_pago.split(' ')[0];
                    if (!ingresosPorDia[fechaPago]) {
                        ingresosPorDia[fechaPago] = 0;
                    }
                    ingresosPorDia[fechaPago] += parseFloat(cuenta.precio_total); // Sumamos las ganancias
                });
                etiquetas = Object.keys(ingresosPorDia);
                totalPagos = Object.values(ingresosPorDia);
                totalGanancias = totalPagos.reduce((acc, val) => acc + val, 0);  // Sumar las ganancias
            } else if (filtro === 'semana') {
                let diasSemana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
                etiquetas = diasSemana;
                totalPagos = new Array(7).fill(0);
                datos.data.forEach(cuenta => {
                    let fechaPago = cuenta.fecha_pago.split(' ')[0];
                    let dia = dayjs(fechaPago).day();
                    let diaSemana = (dia === 0) ? 6 : dia - 1;
                    totalPagos[diaSemana] += parseFloat(cuenta.precio_total); // Sumar las ganancias por día de la semana
                });
                totalGanancias = totalPagos.reduce((acc, val) => acc + val, 0);  // Sumar las ganancias
            } else if (filtro === 'mes') {
                let mesesAnio = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                etiquetas = mesesAnio;
                totalPagos = new Array(12).fill(0);
                datos.data.forEach(cuenta => {
                    let fechaPago = new Date(cuenta.fecha_pago);
                    let mes = fechaPago.getMonth();
                    totalPagos[mes] += parseFloat(cuenta.precio_total); // Sumar las ganancias por mes
                });
                totalGanancias = totalPagos.reduce((acc, val) => acc + val, 0);  // Sumar las ganancias
            }

            // Actualizamos la gráfica de cuentas pagadas
            actualizarGraficaCuentasPagadas(etiquetas, totalPagos, filtro);
            actualizarTotales();  // Actualizamos los totales en la vista
        } else {
            console.error("Error al cargar los datos de las cuentas pagadas.");
        }
    });
}

// Función para cargar los gastos
function cargarGastos(filtro) {
    let formData = new FormData();
    formData.append("filtro", filtro);

    fetch('ajaxcall/gastos.ajax.php?funct=ajaxMostrarGastos', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(datos => {
        if (datos.success) {
            let totalGastosPorDia = [];
            let etiquetas = [];

            totalGastos = 0;  // Resetear el total de gastos antes de calcular

            // Dependiendo del filtro (día, semana, mes), calculamos los gastos
            if (filtro === 'dia') {
                let gastosPorDia = {};
                datos.data.forEach(gasto => {
                    let fechaPago = gasto.fecha.split(' ')[0];
                    if (!gastosPorDia[fechaPago]) {
                        gastosPorDia[fechaPago] = 0;
                    }
                    gastosPorDia[fechaPago] += parseFloat(gasto.gastos_monto); // Sumamos los gastos
                });
                etiquetas = Object.keys(gastosPorDia);
                totalGastosPorDia = Object.values(gastosPorDia);
                totalGastos = totalGastosPorDia.reduce((acc, val) => acc + val, 0);  // Sumar los gastos
            } else if (filtro === 'semana') {
                let diasSemana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
                etiquetas = diasSemana;
                totalGastosPorDia = new Array(7).fill(0);
                datos.data.forEach(gasto => {
                    let fechaPago = gasto.fecha.split(' ')[0];
                    let dia = dayjs(fechaPago).day();
                    let diaSemana = (dia === 0) ? 6 : dia - 1;
                    totalGastosPorDia[diaSemana] += parseFloat(gasto.gastos_monto); // Sumar los gastos por día de la semana
                });
                totalGastos = totalGastosPorDia.reduce((acc, val) => acc + val, 0);  // Sumar los gastos
            } else if (filtro === 'mes') {
                let mesesAnio = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                etiquetas = mesesAnio;
                totalGastosPorDia = new Array(12).fill(0);
                datos.data.forEach(gasto => {
                    let fechaPago = new Date(gasto.fecha);
                    let mes = fechaPago.getMonth();
                    totalGastosPorDia[mes] += parseFloat(gasto.gastos_monto); // Sumar los gastos por mes
                });
                totalGastos = totalGastosPorDia.reduce((acc, val) => acc + val, 0);  // Sumar los gastos
            }

            // Actualizamos la gráfica de gastos
            actualizarGraficaGastos(etiquetas, totalGastosPorDia, filtro);
            actualizarTotales();  // Actualizamos los totales en la vista
        } else {
            console.error("Error al cargar los datos de los gastos.");
        }
    });
}

// Función para actualizar la gráfica de cuentas pagadas
function actualizarGraficaCuentasPagadas(labels, data, filtro) {
    const ctx = document.getElementById('graficaCuentasPagadas').getContext('2d');

    if (window.miGraficaCuentasPagadas) {
        window.miGraficaCuentasPagadas.destroy();
    }

    let titulo = '';
    if (filtro === 'dia') {
        titulo = 'Total Pagado por Día (YYYY-MM-DD)';
    } else if (filtro === 'semana') {
        titulo = 'Ingresos Totales por Día de la Semana';
    } else if (filtro === 'mes') {
        titulo = 'Ingresos Totales por Mes';
    }

    window.miGraficaCuentasPagadas = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: titulo,
                data: data,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Función para actualizar la gráfica de gastos
function actualizarGraficaGastos(labels, data, filtro) {
    const ctx = document.getElementById('graficaGastos').getContext('2d');

    if (window.miGraficaGastos) {
        window.miGraficaGastos.destroy();
    }

    let titulo = '';
    if (filtro === 'dia') {
        titulo = 'Gastos Totales por Día (YYYY-MM-DD)';
    } else if (filtro === 'semana') {
        titulo = 'Gastos Totales por Día de la Semana';
    } else if (filtro === 'mes') {
        titulo = 'Gastos Totales por Mes';
    }

    window.miGraficaGastos = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: titulo,
                data: data,
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

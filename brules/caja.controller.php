<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/caja.model.php';
include_once $dirname.'/plugins/fpdf186/fpdf.php';
require_once $dirname . '/vendor/autoload.php';
include_once $dirname.'/database/impresiones.model.php';

//use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\EscposImage;


class CajaController{

    public static function ctrMostrarCaja()
    {

        $tabla = "caja";

        $respuesta = CajaModel::mdlMostrarCaja($tabla);

        return $respuesta;
    }

    public static function ctrVerificarCajaAbierta($idUsuario)
    {

        $tabla = "caja";

        $respuesta = CajaModel::mdlVerificarCajaAbierta($tabla, $idUsuario);

        return $respuesta;
    }

    public static function ctrCuentaSolicitada($estatus)
    {

        $tabla = "pedido";

        $respuesta = CajaModel::mdlCuentaSolicitada($estatus, $tabla);

        return $respuesta;
    }

    public static function ctrPedidosCerrados($data)
    {
        $tabla = "pedido";
        $respuesta = CajaModel::mdlPedidosCerrados($tabla, $data);
        #var_dump($respuesta);exit();
        return $respuesta;

    }

    public static function ctrActualizarDetallePedido($idDetallePedido, $precioU, $precioT) {
        $respuesta = CajaModel::mdlActualizarDetallePedido($idDetallePedido, $precioU, $precioT);
        return $respuesta;
    }

    public static function ctrActualizarPedido($idPedido, $estatus, $precioTotal, $totalCancelados) {
        $respuesta = CajaModel::mdlActualizarPedido($idPedido, $estatus, $precioTotal, $totalCancelados);
        return $respuesta;
    }

    public static function ctrActualizarPedidoF($idPedido, $estatus, $precioTotal, $cambio, $cajaId, $idCajero, $pagoCon, $idTipoPago) {
        // Llamada al modelo para actualizar el pedido
        $respuesta = CajaModel::mdlActualizarPedidoF($idPedido, $estatus, $precioTotal, $cambio, $cajaId, $idCajero, $pagoCon, $idTipoPago);
    
        // Verifica si la respuesta es true
        if ($respuesta === true) {
            // Consulta los datos de la caja
            $consultaCaja = CajaModel::mdlconsultaCaja($cajaId);
    
            if ($consultaCaja) {
                // Actualizar los montos específicos según el tipo de pago
                if ($idTipoPago == 1) { // Pago en efectivo
                    $montoT = $consultaCaja[0]["montoT"];
                    $montoTAC = $montoT + $precioTotal; // Suma el precio total al monto acumulado
                    $actualizarCaja = CajaModel::mdlActualizarCaja($montoTAC, $cajaId);
                } elseif ($idTipoPago == 2) { // Pago con tarjeta
                    $montoTarjeta = $consultaCaja[0]["Ttarjeta"] + $precioTotal;
                    $actualizarCaja = CajaModel::mdlActualizarMontoTarjeta($cajaId, $montoTarjeta);
                } elseif ($idTipoPago == 3) { // Pago con transferencia
                    $montoTransferencia = $consultaCaja[0]["Ttransferencia"] + $precioTotal;
                    #var_dump($montoTransferencia);exit();
                    $actualizarCaja = CajaModel::mdlActualizarMontoTransferencia($cajaId, $montoTransferencia);
                }

                return $actualizarCaja;
            } else {
                return ["success" => false, "message" => "No se pudo consultar la caja."];
            }
        } else {
            return ["success" => false, "message" => "No se pudo actualizar el pedido."];
        }
    }
    
    
    // public static function ctrGenerarPDFByidPedido($idPedido) {
    //     try {
    //         // Obtener los datos del pedido
    //         $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
    //         $detallesData = CajaModel::mdlObtenerDetallesPedido($idPedido);
    
    //         // Verificar que se obtuvieron los datos
    //         if (!$pedidoData || !$detallesData) {
    //             throw new Exception('No se encontraron datos para el pedido.');
    //         }
    
    //         // Ordenar los datos: categorías 1, 2, 3 al final
    //         usort($detallesData, function ($a, $b) {
    //             if (in_array($a['categoria'], [1, 2, 3]) && !in_array($b['categoria'], [1, 2, 3])) {
    //                 return 1; // Mueve $a después de $b
    //             }
    //             if (!in_array($a['categoria'], [1, 2, 3]) && in_array($b['categoria'], [1, 2, 3])) {
    //                 return -1; // Mueve $a antes de $b
    //             }
    //             return $a['categoria'] <=> $b['categoria']; // Ordena por categoría
    //         });
    
    //         // Crear instancia de PDF
    //         $pdf = new PDF();
    //         $pdf->AddPage();
    //         $pdf->TicketBody($pedidoData, $detallesData);
    
    //         // Generar nombre del archivo con el ID del pedido
    //         $fileName = "ticket_$idPedido.pdf";
    
    //         // Definir la ruta completa para guardar el archivo
    //         $filePath = $_SERVER['DOCUMENT_ROOT'] . "/proyectos/sisPlayaDelCarmen/brulestikets/" . $fileName;
    
    //         // Asegurarse de que la carpeta exista
    //         if (!is_dir(dirname($filePath))) {
    //             mkdir(dirname($filePath), 0755, true);
    //         }
    
    //         // Intentar guardar el archivo PDF en el servidor
    //         $pdf->Output('F', $filePath);
    
    //         // Limpiar el buffer de salida antes de devolver la URL
    //         ob_clean();
    
    //         // Devolver la URL del archivo generado
    //         echo "/proyectos/sisPlayaDelCarmen/brulestikets/" . $fileName;
    
    //         // Finalizar el script para evitar cualquier salida adicional
    //         exit;
    
    //     } catch (Exception $e) {
    //         // Limpiar el buffer de salida en caso de error
    //         ob_clean();
    //         echo 'Error: ' . $e->getMessage();
    //         exit;
    //     }
    // }

    // public static function ctrGenerarTiket($idPedido) {
    //     try {
    //         // Obtener los datos del pedido
    //         $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
    //         $detallesData = CajaModel::mdlObtenerDetallesPedidoCaja($idPedido);
    
    //         // Verificar que se obtuvieron los datos
    //         if (!$pedidoData || !$detallesData) {
    //             throw new Exception('No se encontraron datos para el pedido.');
    //         }

    //          // --- Lógica para imprimir en la impresora térmica ---
    //     try {
    //         error_log("Iniciando conexión a la impresora térmica...");
    
    //         // Conexión a la impresora térmica
    //         $connector = new WindowsPrintConnector("POS58");
    //         $printer = new Printer($connector);

    //         // Encabezado del ticket
    //         // Encabezado del ticket
    //         // Renglón principal (Marisquería)
    //         $printer->setJustification(Printer::JUSTIFY_CENTER);
    //         $printer->setTextSize(2, 2);
    //         $printer->text("Marisqueria Playa del \n" . "Carmen \n");
            

    //         // Dirección en tamaño reducido
    //         $printer->setTextSize(1, 1);
    //         $printer->text("Centenario Nte. 5, Panzacola, Papalotla, Tlax.\n");

    //         // Teléfono en tamaño reducido
    //         $printer->text("222 263 0398\n");
    //         $printer->text("\n");


    //         // Mesa y Mesero en un solo renglón
    //         $printer->setJustification(Printer::JUSTIFY_LEFT);
    //         $mesa = str_pad("Mesa: " . $pedidoData['idMesa'], 30, ' ', STR_PAD_RIGHT); // Ajustar espacio
    //         $mesero = "Mesero: " . $pedidoData['nombreUsuario'];
    //         $printer->text($mesa . $mesero . "\n");

    //         // Línea divisoria
    //         $printer->setJustification(Printer::JUSTIFY_CENTER);
    //         $printer->text("-------------------------------------------\n");


    //         // Configuración de columnas
    //         $printer->setTextSize(1, 1);
    //         $printer->text("Platillo          Uds   P.Unit  Subtotal\n");
    //         $printer->text("-------------------------------------------\n");

    //         // Separar datos por categorías y cancelados
    //         $otrosPlatillos = array_filter($detallesData, function ($detalle) {
    //             return !in_array($detalle['categoria'], [1, 2, 3]) && $detalle['EstatusPlatillo'] != 4;
    //         });

    //         $categoriasEspeciales = array_filter($detallesData, function ($detalle) {
    //             return in_array($detalle['categoria'], [1, 2, 3]) && $detalle['EstatusPlatillo'] != 4;
    //         });

    //         $cancelados = array_filter($detallesData, function ($detalle) {
    //             return $detalle['EstatusPlatillo'] == 4;
    //         });

    //         // Variable para el gran total
    //         $granTotal = 0;

    //         // Imprimir otros platillos
    //         if (!empty($otrosPlatillos)) {
    //             foreach ($otrosPlatillos as $detalle) {
    //                 $printer->setJustification(Printer::JUSTIFY_LEFT);

    //                 // Ajuste de los datos del platillo
    //                 $nombrePlatillo = str_pad(substr($detalle['nombrePlatillo'], 0, 19), 20, ' ', STR_PAD_RIGHT); // 20 caracteres para la columna del nombre
    //                 $cantidad = str_pad($detalle['cantidad'], 4, ' ', STR_PAD_LEFT); // 4 caracteres para la columna de unidades
    //                 $precioUnitario = str_pad(number_format($detalle['precioPlatillo'], 2), 9, ' ', STR_PAD_LEFT); // 9 caracteres para la columna de precio unitario
    //                 $subtotal = $detalle['cantidad'] * $detalle['precioPlatillo'];
    //                 $precioTotal = str_pad(number_format($subtotal, 2), 10, ' ', STR_PAD_LEFT); // 10 caracteres para el subtotal

    //                 // Agregar el platillo al ticket
    //                 $printer->text("$nombrePlatillo$cantidad$precioUnitario$precioTotal\n");


    //                 // Sumar al gran total
    //                 $granTotal += $subtotal;
    //             }
    //         }

    //         // Salto entre bloques
    //         if (count($otrosPlatillos) > 0 && count($categoriasEspeciales) > 0) {
    //             $printer->text("\n");
    //         }

    //         // Imprimir categorías especiales
    //         if (!empty($categoriasEspeciales)) {
    //             $printer->text("\n");
    //             foreach ($categoriasEspeciales as $detalle) {
    //                 $printer->setJustification(Printer::JUSTIFY_LEFT);

    //                 // Ajuste de los datos del platillo
    //                 $nombrePlatillo = str_pad(substr($detalle['nombrePlatillo'], 0, 19), 20, ' ', STR_PAD_RIGHT); // 20 caracteres para la columna del nombre
    //                 $cantidad = str_pad($detalle['cantidad'], 4, ' ', STR_PAD_LEFT); // 4 caracteres para la columna de unidades
    //                 $precioUnitario = str_pad(number_format($detalle['precioPlatillo'], 2), 9, ' ', STR_PAD_LEFT); // 9 caracteres para la columna de precio unitario
    //                 $subtotal = $detalle['cantidad'] * $detalle['precioPlatillo'];
    //                 $precioTotal = str_pad(number_format($subtotal, 2), 10, ' ', STR_PAD_LEFT); // 10 caracteres para el subtotal

    //                 // Agregar el platillo al ticket
    //                 $printer->text("$nombrePlatillo$cantidad$precioUnitario$precioTotal\n");


    //                 // Sumar al gran total
    //                 $granTotal += $subtotal;
    //             }
    //         }

    //         // Agregar el total
    //         $printer->text("-------------------------------------------\n");
    //         $printer->setJustification(Printer::JUSTIFY_RIGHT);
    //         $printer->text("TOTAL: $" . number_format($granTotal, 2) . "\n");

    //         // Imprimir cancelados
    //         if (!empty($cancelados)) {
    //             $printer->setJustification(Printer::JUSTIFY_CENTER);
    //             $printer->text("\n=== Cancelados ===\n");
    //             foreach ($cancelados as $detalle) {
    //                 $printer->setJustification(Printer::JUSTIFY_LEFT);

    //               // Ajuste de los datos del platillo
    //                 $nombrePlatillo = str_pad(substr($detalle['nombrePlatillo'], 0, 19), 20, ' ', STR_PAD_RIGHT); // 20 caracteres para la columna del nombre
    //                 $cantidad = str_pad($detalle['cantidad'], 4, ' ', STR_PAD_LEFT); // 4 caracteres para la columna de unidades
    //                 $precioUnitario = str_pad(number_format($detalle['precioPlatillo'], 2), 9, ' ', STR_PAD_LEFT); // 9 caracteres para la columna de precio unitario
    //                 $subtotal = $detalle['cantidad'] * $detalle['precioPlatillo'];
    //                 $precioTotal = str_pad(number_format($subtotal, 2), 10, ' ', STR_PAD_LEFT); // 10 caracteres para el subtotal

    //                 // Agregar el platillo al ticket
    //                 $printer->text("$nombrePlatillo$cantidad$precioUnitario$precioTotal\n");

    //             }
    //         }

    //         $printer->setTextSize(2, 2);
    //         $printer->setJustification(Printer::JUSTIFY_CENTER);
    //         $printer->text("-------------------\n");
    //         $printer->cut();
    //         $printer->close();
    //         error_log("Impresión completada correctamente.");
    //     } catch (Exception $e) {
    //         var_dump($e->getMessage());exit();
    //         error_log("Error al imprimir en la impresora térmica: " . $e->getMessage());
    //         throw $e;
    //     }
    
    
    //         // Ruta para guardar el archivo ESC/POS
    //         $fileName = "tiket_$idPedido.escpos";
    //         $filePath = $_SERVER['DOCUMENT_ROOT'] . "/proyectos/sisPlayaDelCarmen/brulestikets/" . $fileName;

    //         // Crear el archivo del ticket y manejar caracteres binarios
    //         try {
    //             // Crear conexión al archivo
    //             $connector = new FilePrintConnector($filePath);
    //             $printer = new Printer($connector);
    
    //             // Encabezado del ticket
    //             // Renglón principal (Marisquería)
    //         $printer->setJustification(Printer::JUSTIFY_CENTER);
    //         $printer->setTextSize(2, 2);
    //         $printer->text("Marisqueria Playa del \n" . "Carmen \n");
            

    //         // Dirección en tamaño reducido
    //         $printer->setTextSize(1, 1);
    //         $printer->text("Centenario Nte. 5, Panzacola, Papalotla, Tlax.\n");

    //         // Teléfono en tamaño reducido
    //         $printer->text("222 263 0398\n");
    //         $printer->text("\n");


    //         // Mesa y Mesero en un solo renglón
    //         $printer->setJustification(Printer::JUSTIFY_LEFT);
    //         $mesa = str_pad("Mesa: " . $pedidoData['idMesa'], 30, ' ', STR_PAD_RIGHT); // Ajustar espacio
    //         $mesero = "Mesero: " . $pedidoData['nombreUsuario'];
    //         $printer->text($mesa . $mesero . "\n");

    //         // Línea divisoria
    //         $printer->setJustification(Printer::JUSTIFY_CENTER);
    //         $printer->text("-------------------------------------------\n");


    //         // Configuración de columnas
    //         $printer->setTextSize(1, 1);
    //         $printer->text("Platillo          Uds   P.Unit  Subtotal\n");
    //         $printer->text("-------------------------------------------\n");

    //         // Separar datos por categorías y cancelados
    //         $otrosPlatillos = array_filter($detallesData, function ($detalle) {
    //             return !in_array($detalle['categoria'], [1, 2, 3]) && $detalle['EstatusPlatillo'] != 4;
    //         });

    //         $categoriasEspeciales = array_filter($detallesData, function ($detalle) {
    //             return in_array($detalle['categoria'], [1, 2, 3]) && $detalle['EstatusPlatillo'] != 4;
    //         });

    //         $cancelados = array_filter($detallesData, function ($detalle) {
    //             return $detalle['EstatusPlatillo'] == 4;
    //         });

    //         // Variable para el gran total
    //         $granTotal = 0;

    //         // Imprimir otros platillos
    //         if (!empty($otrosPlatillos)) {
    //             foreach ($otrosPlatillos as $detalle) {
    //                 $printer->setJustification(Printer::JUSTIFY_LEFT);

    //                 // Ajuste de los datos del platillo
    //                 $nombrePlatillo = str_pad(substr($detalle['nombrePlatillo'], 0, 19), 20, ' ', STR_PAD_RIGHT); // 20 caracteres para la columna del nombre
    //                 $cantidad = str_pad($detalle['cantidad'], 4, ' ', STR_PAD_LEFT); // 4 caracteres para la columna de unidades
    //                 $precioUnitario = str_pad(number_format($detalle['precioPlatillo'], 2), 9, ' ', STR_PAD_LEFT); // 9 caracteres para la columna de precio unitario
    //                 $subtotal = $detalle['cantidad'] * $detalle['precioPlatillo'];
    //                 $precioTotal = str_pad(number_format($subtotal, 2), 10, ' ', STR_PAD_LEFT); // 10 caracteres para el subtotal

    //                 // Agregar el platillo al ticket
    //                 $printer->text("$nombrePlatillo$cantidad$precioUnitario$precioTotal\n");


    //                 // Sumar al gran total
    //                 $granTotal += $subtotal;
    //             }
    //         }

    //         // Salto entre bloques
    //         if (count($otrosPlatillos) > 0 && count($categoriasEspeciales) > 0) {
    //             $printer->text("\n");
    //         }

    //         // Imprimir categorías especiales
    //         if (!empty($categoriasEspeciales)) {
    //             $printer->text("\n");
    //             foreach ($categoriasEspeciales as $detalle) {
    //                 $printer->setJustification(Printer::JUSTIFY_LEFT);

    //                 // Ajuste de los datos del platillo
    //                 $nombrePlatillo = str_pad(substr($detalle['nombrePlatillo'], 0, 19), 20, ' ', STR_PAD_RIGHT); // 20 caracteres para la columna del nombre
    //                 $cantidad = str_pad($detalle['cantidad'], 4, ' ', STR_PAD_LEFT); // 4 caracteres para la columna de unidades
    //                 $precioUnitario = str_pad(number_format($detalle['precioPlatillo'], 2), 9, ' ', STR_PAD_LEFT); // 9 caracteres para la columna de precio unitario
    //                 $subtotal = $detalle['cantidad'] * $detalle['precioPlatillo'];
    //                 $precioTotal = str_pad(number_format($subtotal, 2), 10, ' ', STR_PAD_LEFT); // 10 caracteres para el subtotal

    //                 // Agregar el platillo al ticket
    //                 $printer->text("$nombrePlatillo$cantidad$precioUnitario$precioTotal\n");


    //                 // Sumar al gran total
    //                 $granTotal += $subtotal;
    //             }
    //         }

    //         // Agregar el total
    //         $printer->text("-------------------------------------------\n");
    //         $printer->setJustification(Printer::JUSTIFY_RIGHT);
    //         $printer->text("TOTAL: $" . number_format($granTotal, 2) . "\n");

    //         // Imprimir cancelados
    //         if (!empty($cancelados)) {
    //             $printer->setJustification(Printer::JUSTIFY_CENTER);
    //             $printer->text("\n=== Cancelados ===\n");
    //             foreach ($cancelados as $detalle) {
    //                 $printer->setJustification(Printer::JUSTIFY_LEFT);

    //               // Ajuste de los datos del platillo
    //                 $nombrePlatillo = str_pad(substr($detalle['nombrePlatillo'], 0, 19), 20, ' ', STR_PAD_RIGHT); // 20 caracteres para la columna del nombre
    //                 $cantidad = str_pad($detalle['cantidad'], 4, ' ', STR_PAD_LEFT); // 4 caracteres para la columna de unidades
    //                 $precioUnitario = str_pad(number_format($detalle['precioPlatillo'], 2), 9, ' ', STR_PAD_LEFT); // 9 caracteres para la columna de precio unitario
    //                 $subtotal = $detalle['cantidad'] * $detalle['precioPlatillo'];
    //                 $precioTotal = str_pad(number_format($subtotal, 2), 10, ' ', STR_PAD_LEFT); // 10 caracteres para el subtotal

    //                 // Agregar el platillo al ticket
    //                 $printer->text("$nombrePlatillo$cantidad$precioUnitario$precioTotal\n");

    //             }
    //         }

    //         $printer->setTextSize(2, 2);
    //         $printer->setJustification(Printer::JUSTIFY_CENTER);
    //         $printer->text("-------------------\n");
    //         $printer->close();
    //         error_log("Impresión completada correctamente.");
    
    //         } catch (Exception $e) {
    //             throw new Exception("Error al generar archivo del ticket: " . $e->getMessage());
    //         }
    
    //         return [
    //             "success" => true,
    //             "msg" => "Ticket generado e impreso correctamente.",
    //             "filePath" => $filePath,
    //         ];
    //     } catch (Exception $e) {
    //         throw new Exception("Error general: " . $e->getMessage());
    //     }
    // }

    public static function ctrGenerarTiket($idPedido) {
        try {
            // Obtener los datos del pedido
            $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
            $detallesData = CajaModel::mdlObtenerDetallesPedidoCaja($idPedido);
            $datosPedido = CajaModel::mdlObtenerDatosPedido($idPedido); // Consultar datos_pedido
    
            // Verificar que se obtuvieron los datos
            if (!$pedidoData || !$detallesData) {
                throw new Exception('No se encontraron datos para el pedido.');
            }


  
    
            // Ruta para guardar el archivo ESC/POS
            $fileName = "tiket_$idPedido.escpos";
            $filePath = "/var/www/demoPV.comandaperfecta.online/public_html/brulestikets/" . $fileName;

            // Crear el archivo del ticket y manejar caracteres binarios
            try {
                // Crear conexión al archivo
                $connector = new FilePrintConnector($filePath);
                $printer = new Printer($connector);
    
                // Encabezado del ticket
                // Renglón principal (Marisquería)
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(2, 2);
            

            // Dirección en tamaño reducido
            $printer->setTextSize(1, 1);
            $printer->text("Cam. Real a San Jeronimo 18, Guadalupe Caleras, 72100 Heroica Puebla de Zaragoza, Pue.\n");

            // Teléfono en tamaño reducido
            $printer->text("222 512 9985\n");
           // Fecha de impresión en un renglón aparte
            $fechaImpresion = "Fecha: " . $pedidoData['fechaImpresion']; // Usar el datetime directamente
            $printer->text($fechaImpresion . "\n");


            // Información adicional si datos_pedido es exitoso
            if ($datosPedido) {
                $printer->setTextSize(1, 1);
                $printer->text("Cliente: " . $datosPedido['nombre'] . "\n");
                $printer->text("Telefono: " . $datosPedido['telefono'] . "\n");
                $printer->text("Tipo de Entrega: " . $datosPedido['tipoEntrega'] . "\n");
                if (!empty($datosPedido['direccion'])) {
                    $printer->text("Dirección: " . $datosPedido['direccion'] . "\n");
                }
                $printer->text("Hora de Entrega: " . $datosPedido['horaEntrega'] . "\n");
                $printer->text("\n");
            }


            // Mesa y Mesero en un solo renglón
            $printer->setJustification(Printer::JUSTIFY_LEFT);
            $mesa = str_pad("Mesa: " . $pedidoData['idMesa'], 30, ' ', STR_PAD_RIGHT); // Ajustar espacio
            $mesero = "Mesero: " . $pedidoData['nombreUsuario'];
            $printer->text($mesa . $mesero . "\n");

            // Línea divisoria
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->text("-------------------------------------------\n");


            // Configuración de columnas
            $printer->setTextSize(1, 1);
            $printer->text("Platillo          Uds   P.Unit  Subtotal\n");
            $printer->text("-------------------------------------------\n");

            // Separar datos por categorías y cancelados
            $otrosPlatillos = array_filter($detallesData, function ($detalle) {
                return !in_array($detalle['categoria'], [1, 2, 3]) && $detalle['EstatusPlatillo'] != 4;
            });

            $categoriasEspeciales = array_filter($detallesData, function ($detalle) {
                return in_array($detalle['categoria'], [1, 2, 3]) && $detalle['EstatusPlatillo'] != 4;
            });

            $cancelados = array_filter($detallesData, function ($detalle) {
                return $detalle['EstatusPlatillo'] == 4;
            });

            // Variable para el gran total
            $granTotal = 0;

            // Imprimir otros platillos
            if (!empty($otrosPlatillos)) {
                foreach ($otrosPlatillos as $detalle) {
                    $printer->setJustification(Printer::JUSTIFY_LEFT);

                    // Ajuste de los datos del platillo
                    $nombrePlatillo = str_pad(substr($detalle['nombrePlatillo'], 0, 19), 20, ' ', STR_PAD_RIGHT); // 20 caracteres para la columna del nombre
                    $cantidad = str_pad($detalle['cantidad'], 4, ' ', STR_PAD_LEFT); // 4 caracteres para la columna de unidades
                    $precioUnitario = str_pad(number_format($detalle['precioPlatillo'], 2), 9, ' ', STR_PAD_LEFT); // 9 caracteres para la columna de precio unitario
                    $subtotal = $detalle['cantidad'] * $detalle['precioPlatillo'];
                    $precioTotal = str_pad(number_format($subtotal, 2), 10, ' ', STR_PAD_LEFT); // 10 caracteres para el subtotal

                    // Agregar el platillo al ticket
                    $printer->text("$nombrePlatillo$cantidad$precioUnitario$precioTotal\n");


                    // Sumar al gran total
                    $granTotal += $subtotal;
                }
            }

            // Salto entre bloques
            if (count($otrosPlatillos) > 0 && count($categoriasEspeciales) > 0) {
                $printer->text("\n");
            }

            // Imprimir categorías especiales
            if (!empty($categoriasEspeciales)) {
                $printer->text("\n");
                foreach ($categoriasEspeciales as $detalle) {
                    $printer->setJustification(Printer::JUSTIFY_LEFT);

                    // Ajuste de los datos del platillo
                    $nombrePlatillo = str_pad(substr($detalle['nombrePlatillo'], 0, 19), 20, ' ', STR_PAD_RIGHT); // 20 caracteres para la columna del nombre
                    $cantidad = str_pad($detalle['cantidad'], 4, ' ', STR_PAD_LEFT); // 4 caracteres para la columna de unidades
                    $precioUnitario = str_pad(number_format($detalle['precioPlatillo'], 2), 9, ' ', STR_PAD_LEFT); // 9 caracteres para la columna de precio unitario
                    $subtotal = $detalle['cantidad'] * $detalle['precioPlatillo'];
                    $precioTotal = str_pad(number_format($subtotal, 2), 10, ' ', STR_PAD_LEFT); // 10 caracteres para el subtotal

                    // Agregar el platillo al ticket
                    $printer->text("$nombrePlatillo$cantidad$precioUnitario$precioTotal\n");


                    // Sumar al gran total
                    $granTotal += $subtotal;
                }
            }

            // Agregar el total
            $printer->text("-------------------------------------------\n");
            $printer->setJustification(Printer::JUSTIFY_RIGHT);
            $printer->text("TOTAL: $" . number_format($granTotal, 2) . "\n");

            // Imprimir cancelados
            if (!empty($cancelados)) {
                $printer->setJustification(Printer::JUSTIFY_CENTER);
                $printer->text("\n=== Cancelados ===\n");
                foreach ($cancelados as $detalle) {
                    $printer->setJustification(Printer::JUSTIFY_LEFT);

                  // Ajuste de los datos del platillo
                    $nombrePlatillo = str_pad(substr($detalle['nombrePlatillo'], 0, 19), 20, ' ', STR_PAD_RIGHT); // 20 caracteres para la columna del nombre
                    $cantidad = str_pad($detalle['cantidad'], 4, ' ', STR_PAD_LEFT); // 4 caracteres para la columna de unidades
                    $precioUnitario = str_pad(number_format($detalle['precioPlatillo'], 2), 9, ' ', STR_PAD_LEFT); // 9 caracteres para la columna de precio unitario
                    $subtotal = $detalle['cantidad'] * $detalle['precioPlatillo'];
                    $precioTotal = str_pad(number_format($subtotal, 2), 10, ' ', STR_PAD_LEFT); // 10 caracteres para el subtotal

                    // Agregar el platillo al ticket
                    $printer->text("$nombrePlatillo$cantidad$precioUnitario$precioTotal\n");

                }
            }

            $printer->setTextSize(2, 2);
            $printer->setJustification(Printer::JUSTIFY_CENTER);
            $printer->setTextSize(2, 2);
	    
	    // Línea extra en blanco antes del corte
	    $printer->text("\n");

            // Corte de papel
            $printer->cut();
            $printer->close();
            
            error_log("Impresión completada correctamente.");
    
            } catch (Exception $e) {
                throw new Exception("Error al generar archivo del ticket: " . $e->getMessage());
            }
    
            return [
                "success" => true,
                "msg" => "Ticket generado e impreso correctamente.",
                "filePath" => $filePath,
                "rutaRetornada" => "https://demoPV.comandaperfecta.online/brulestikets/" . $fileName
            ];
        } catch (Exception $e) {
            throw new Exception("Error general: " . $e->getMessage());
        }
    }
    
    
    
    

    
    
    public static function ctrAbrirCaja($data)
    {
        #var_dump($data);
        $tabla = "caja";

        $respuesta = CajaModel::mdlAbrirCaja($data, $tabla);

        return $respuesta;
    }



    public static function ctrObtenerMontoTotalCaja($idCaja) {
        $respuesta = CajaModel::mdlObtenerMontoTotalCaja($idCaja);
        return $respuesta;
    }

    public static function ctrCerrarCaja($idCaja, $idUsuario, $montoEntregado, $saldoFaltante, $saldoSobrante, $fechaApertura, $montoInicial, $Ttarjeta, $Ttransferencia) {
        // Inserta el registro en la tabla historial_cajas
        $insertHistorial = CajaModel::mdlInsertarHistorialCaja($idCaja, $idUsuario, $montoEntregado, $saldoFaltante, $saldoSobrante, $fechaApertura, $montoInicial, $Ttarjeta, $Ttransferencia);
	
        if ($insertHistorial) {
            // Actualiza la tabla caja
            $actualizarCaja = CajaModel::mdlCerrarCaja($idCaja);
            return [
                'success' => $actualizarCaja,
                'msg' => $actualizarCaja ? 'Caja cerrada correctamente' : 'Error al cerrar la caja'
            ];
        } else {
            return [
                'success' => false,
                'msg' => 'Error al insertar en el historial de cajas'
            ];
        }
    }

    public static function ctrAgregarGasto($gastoMonto, $gastoConcepto, $cajaId, $idUsuarioGasto) {
        $idGasto = CajaModel::mdlInsertarGasto($gastoMonto, $gastoConcepto, $cajaId, $idUsuarioGasto);

        if ($idGasto) {
            $actualizarCaja = CajaModel::mdlActualizarCajaConGasto($cajaId, $idGasto, $gastoMonto);
            return [
                'success' => $actualizarCaja,
                'msg' => $actualizarCaja ? 'Gasto agregado y caja actualizada' : 'Error al actualizar la caja'
            ];
        } else {
            return ['success' => false, 'msg' => 'Error al insertar gasto'];
        }
    }

    /*LLamada para las notificaciones */
    public static function ctrCuentasConfirmadas($estatus) {
        $tabla = "pedido";
        return CajaModel::mdlCuentasConfirmadas($tabla, $estatus);
    }


    public static function ctrReimprimirArchivoTiket($idPedido) {
        try {
            // Ruta del archivo ESC/POS generado para tickets
            $filePath = "//var/www/demoPV.comandaperfecta.online/public_html/brulestikets/tiket_$idPedido.escpos";
    
            if (!file_exists($filePath)) {
                throw new Exception("El archivo ESC/POS no existe: $filePath");
            }
            
            $tipo = "ticket";
            $numCopias = 1;
            $generarImpresion = ImpresionesModel::mdlCrearImpresion($rutaComandaReciente, $numCopias, $tipo);
            
            // Finalizar impresión
            $printer->cut();
            $printer->close();
    
            return [
                "success" => true,
                "msg" => "Impresión completada correctamente.",
            ];
        } catch (Exception $e) {
            error_log("Error al reimprimir tiket: " . $e->getMessage());
            return [
                "success" => false,
                "msg" => "Error al imprimir: " . $e->getMessage(),
            ];
        }
    }

    /*Esto es nuevo */

    public static function ctrContarPlatillosCancelados($idPedido) {
        $tabla = "detalle_pedidos";
        return CajaModel::mdlContarPlatillosCancelados($tabla, $idPedido);
    }

    public static function ctrObtenerTiposPago() {
        return CajaModel::mdlObtenerTiposPago();
    }
    
    
    
    
}

    
  
    




class PDF extends FPDF {
    function Header() {
        // Establece la fuente para el nombre del restaurante
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'MARISQUERIA PLAYA DEL CARMEN', 0, 1, 'C');
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(0, 10, '90796, Centenario Nte. 5, Panzacola, 90796 Papalotla, Tlax.', 0, 1, 'C');  // Agrega dirección si es necesario
        $this->Cell(0, 10, '+52 2222630398', 0, 1, 'C');  // Agrega teléfono si es necesario
        $this->Ln(5);
    }

    function Footer() {
        // Establece la posición a 15 mm del final de la página
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Gracias por su visita', 0, 1, 'C');
        $this->Cell(0, 10, 'www.restaurante.com', 0, 0, 'C'); // Agrega sitio web si es necesario
    }

    function TicketBody($pedidoData, $detallesData) {
        // Establece la fuente y tamaño para el cuerpo del ticket
        $this->SetFont('Arial', '', 10);
    
        // Detalles del pedido
        $this->Cell(0, 10, "Pedido ID: " . $pedidoData['idPedido'], 0, 1);
        $this->Cell(0, 10, "Mesa: " . $pedidoData['idMesa'], 0, 1);
        $this->Cell(0, 10, "Mesero: " . $pedidoData['nombreUsuario'], 0, 1);
        $this->Ln(5);
    
        // Encabezado de columnas
        $this->Cell(70, 7, 'Platillo', 0, 0);
        $this->Cell(30, 7, 'Cantidad', 0, 0, 'C');
        $this->Cell(30, 7, 'Precio', 0, 1, 'R');
        $this->Ln(1);
    
        // Líneas divisorias
        $this->Cell(130, 0, str_repeat('-', 46), 0, 1, 'C');
        $this->Ln(1);
    
        // Detalles de cada platillo
        foreach ($detallesData as $detalle) {
            // Si el estatusPlatillo es 4, usar un estilo especial para tachar
            if ($detalle['EstatusPlatillo'] == 4) {
                $this->SetFont('Arial', 'I', 10); // Fuente en cursiva
                $this->SetTextColor(0, 0, 0); // Texto en negro
                
                // Dibuja una línea desde el inicio del nombre hasta el final del precio
                $xStart = $this->GetX();
                $y = $this->GetY() + 3; // Altura del texto
                $xEnd = $xStart + 130; // Ancho total de las columnas
                $this->Line($xStart, $y, $xEnd, $y); // Dibuja línea sobre el texto
                
                // Texto de la fila
                $this->Cell(70, 7, $detalle['nombrePlatillo'], 0, 0);
                $this->Cell(30, 7, $detalle['cantidad'], 0, 0, 'C');
                $this->Cell(30, 7, "$" . number_format($detalle['precioPlatillo'] * $detalle['cantidad'], 2), 0, 1, 'R');
            } else {
                // Estilo normal para platillos no cancelados
                $this->SetFont('Arial', '', 10);
                $this->SetTextColor(0, 0, 0); // Texto en negro
                $this->Cell(70, 7, $detalle['nombrePlatillo'], 0, 0);
                $this->Cell(30, 7, $detalle['cantidad'], 0, 0, 'C');
                $this->Cell(30, 7, "$" . number_format($detalle['precioPlatillo'] * $detalle['cantidad'], 2), 0, 1, 'R');
            }
        }
    
        // Líneas divisorias
        $this->Ln(2);
        $this->Cell(130, 0, str_repeat('-', 46), 0, 1, 'C');
        $this->Ln(5);
    
        // Total
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(70, 10, 'Total', 0, 0);
        $this->Cell(60, 10, "$" . number_format($pedidoData['precio_total'], 2), 0, 1, 'R');
    }
    
    
}






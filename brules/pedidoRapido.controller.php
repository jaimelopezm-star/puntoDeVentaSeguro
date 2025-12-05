<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/pedidos.model.php';
include_once $dirname.'/database/mesa.model.php';
include_once $dirname.'/brules/mesa.controller.php';
include_once $dirname.'/plugins/fpdf186/fpdf.php';
include_once $dirname.'/database/caja.model.php';
require_once $dirname . '/vendor/autoload.php';

//use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\EscposImage;


class PedidosControllerRapido {
    
    public static function ctrActualizarPedidoRapido($data) {
        $tabla = "datos_pedido"; // Nombre de la tabla en la base de datos
        $respuesta = PedidosRapidoModel::mdlActualizarPedidoRapido($tabla, $data);
        return $respuesta;
    }

    

    public static function ctrGuardarPedidoRapido($data) {
        $tablaDatosPedido = "datos_pedido";
        $tablaPedidos = "pedido";
    
        // Primero creamos el pedido 
        $nuevoPedido = MesaModel::mdlCrearPedidoN($tablaPedidos, $data);
        if ($nuevoPedido["success"]) {
            $data["idPedido"] = $nuevoPedido["id"]; // Guardar el nuevo idPedido generado
    
            // Guardar los datos del pedido en la tabla `datos_pedido`
            $respuestaGuardarPedido = PedidosModel::mdlGuardarPedido($tablaDatosPedido, $data);
    
            if ($respuestaGuardarPedido["success"]) {
                // Almacenar el idDatos_pedido que acaba de ser generado
                $idNuevoDatosPedido = $respuestaGuardarPedido['pedidoId'];
    
                // Verificar si el array de IDs tiene registros para actualizar
                if (!empty($data['ids'])) {
                    // Llamar a la función del modelo para actualizar los registros en detalle_pedidos
                    $tablaDetallePedidos = "detalle_pedidos";
                    $ids = $data['ids']; // Obtener el array de IDs de la vista
    
                    $respuestaActualizarPlatillos = PedidosModel::mdlActualizarPlatillos(
                        $tablaDetallePedidos,
                        $data["idPedido"],       // idPedido que acabamos de generar
                        $idNuevoDatosPedido,     // idDatos_pedido generado
                        $ids                     // Array de IDs de platillos a actualizar
                    );
    
                    if (!$respuestaActualizarPlatillos['success']) {
                        return ["success" => false, "msg" => "Error al actualizar platillos con el nuevo idPedido."];
                    }
                }
    
                // Retornar la respuesta indicando éxito, incluyendo `idPedido` y `idDatos_pedido`
                return [
                    "success" => true, 
                    "idDatosPedido" => $idNuevoDatosPedido,
                    "idPedido" => $data["idPedido"] // Agregar idPedido al retorno
                ];
            } else {
                return ["success" => false, "msg" => "Error al guardar los datos del pedido."];
            }
        } else {
            return ["success" => false, "msg" => "Error al crear el pedido."];
        }
    }

    public static function ctrConfirmarPlatilloPedRapido($data) {
        $tabla = "detalle_pedidos";
        $respuesta = PedidosRapidoModel::mdlConfirmarPlatilloPedRapido($tabla, $data);
        // if ($respuesta['success']) {
        //     return ['success' => true, 'idPedido' => $data["idPedido"]];
        // } else {
        //     return ['success' => false, 'msg' => 'Error al confirmar el platillo'];
        // }

        

        if ($respuesta['success']) {
            // Obtener el idPlatillo y la cantidad desde la tabla detalle_pedidos
            $detallePedido = MesaModel::mdlObtenerDetallePedido($data["idDetallePedidos"]);
            if (!$detallePedido) {
                return ['success' => false, 'msg' => 'Error al obtener el detalle del pedido'];
            }

            $idPlatillo = $detallePedido["idPlatillo"];
            $cantidadPlatillo = $detallePedido["cantidad"];
            
           

            // Verificar y actualizar el inventario directo si existe
            $inventarioActualizado = false;
            $inventarioDirecto = InventarioController::ctrObtenerProductoInventarioDirecto($idPlatillo);
            if ($inventarioDirecto) {
                $cantidadActual = floatval($inventarioDirecto["cantidad"]);
                $cantidadNueva = $cantidadActual - $cantidadPlatillo;

                if ($cantidadNueva < 0) {
                    return ['success' => false, 'msg' => 'No hay suficiente inventario disponible del producto'];
                }

                $actualizacionDirecta = InventarioController::ctrActualizarInventario($inventarioDirecto["idinventario"], $cantidadNueva);
                if (!$actualizacionDirecta) {
                    return ['success' => false, 'msg' => 'Error al actualizar el inventario del producto'];
                }
                $inventarioActualizado = true;
            }
 
            // Verificar y actualizar inventario basado en receta si existe
            $receta = RecetarioController::ctrObtenerRecetaByIdPlatillo($idPlatillo);
            if ($receta["success"]) {
                // Verificar primero si hay suficientes ingredientes
                foreach ($receta["data"]["insumos"] as $insumo) {
                    $cantidadReducir = MesaController::convertirUnidad($insumo["cantidad"], $insumo["unidadAbreviatura"]) * $cantidadPlatillo;
                    $inventario = InventarioController::ctrObtenerProductoInventario($insumo["id"]);
                    
                    if (!$inventario) {
                        return ['success' => false, 'msg' => 'Error al obtener el inventario del insumo: ' . $insumo["nombre"]];
                    }

                    $cantidadInventario = MesaController::convertirUnidad($inventario["cantidad"], $inventario["abreviatura_unidad"]);
                    if (($cantidadInventario - $cantidadReducir) < 0) {
                        return ['success' => false, 'msg' => 'No hay suficiente inventario del insumo: ' . $insumo["nombre"]];
                    }
                }

                // Si hay suficientes ingredientes, proceder con la actualización
                foreach ($receta["data"]["insumos"] as $insumo) {
                    $cantidadReducir = MesaController::convertirUnidad($insumo["cantidad"], $insumo["unidadAbreviatura"]) * $cantidadPlatillo;
                    $inventario = InventarioController::ctrObtenerProductoInventario($insumo["id"]);
                    $cantidadInventario = MesaController::convertirUnidad($inventario["cantidad"], $inventario["abreviatura_unidad"]);
                    $cantidadFinal = $cantidadInventario - $cantidadReducir;
                    $cantidadFinalOriginal = MesaController::convertirUnidadInversa($cantidadFinal, $inventario["abreviatura_unidad"]);
                    
                    $actualizacion = InventarioController::ctrActualizarInventario($insumo["id"], $cantidadFinalOriginal);
                    if (!$actualizacion) {
                        return ['success' => false, 'msg' => 'Error al actualizar el inventario del insumo: ' . $insumo["nombre"]];
                    }
                }
                $inventarioActualizado = true;
            }

            // Verificar si se actualizó algún inventario
            if (!$inventarioActualizado) {
                error_log("Advertencia: El platillo " . $idPlatillo . " no tiene ni inventario directo ni receta asociada");
                // Puedes decidir si quieres continuar o no
                // return ['success' => false, 'msg' => 'El platillo no tiene manejo de inventario configurado'];
            }

            return ['success' => true, 'idPedido' => $data["idPedido"]];
        }

        return ['success' => false, 'msg' => 'Error al confirmar el platillo'];
    }

     public static function ctrConfirmarImpresionRapido($data)
    {
        try {
        // 1. Generar ambos archivos (pero solo usaremos el reciente)
        $rutaComandaNormal = self::ctrGenerarArchivoPostComandaRapido($data['idPedido']);
        $rutasComandaReciente = self::ctrGenerarArchivoPostComandaRecienteRapido($data['idPedido']);
        
        // 2. Verificar si se generaron las rutas recientes (las normales no son obligatorias)
        if (empty($rutasComandaReciente)) {
            throw new Exception("No se generaron archivos para las comandas recientes.");
        }

        // 3. Configuración para impresión
        $tipo = "comanda";
        $numCopias = 1;
        $resultadosInsercion = [];

        // 4. Procesar solo las comandas recientes para impresión
        foreach ($rutasComandaReciente as $ubicacion => $ruta) {
            $resultado = ImpresionesModel::mdlCrearImpresion(
                $ruta,
                $numCopias,
                $tipo,
                $ubicacion
            );
            
            $resultadosInsercion[$ubicacion] = $resultado;
            
            if (!$resultado) {
                error_log("Error al registrar impresión para área: $ubicacion");
            }
        }

        // 5. Verificar resultados
        if (in_array(false, $resultadosInsercion)) {
            throw new Exception("Algunas impresiones recientes no se registraron");
        }

        return [
            "success" => true,
            "msg" => "Archivos generados (comanda normal y reciente). Impresas solo comandas recientes.",
            "rutaComandaNormal" => $rutaComandaNormal, // Opcional: para referencia
            "rutasComandaReciente" => $rutasComandaReciente
        ];

    } catch (Exception $e) {
        error_log("Error en ctrConfirmarImpresion: " . $e->getMessage());
        return [
            "success" => false,
            "msg" => "Error: " . $e->getMessage()
        ];
    }
}
    
     public static function ctrGenerarArchivoPostComandaRapido($idPedido) {
        // Obtener los datos del pedido
        $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
        $detallesData = PedidosRapidoModel::mdlObtenerDetallesPedidoRapido($idPedido);
        // NUEVO: Consultar datos_pedido
        $datosPedido = CajaModel::mdlObtenerDatosPedido($idPedido); 


        // Verificar que se obtuvieron los datos
        if (!$pedidoData || !$detallesData) {
            throw new Exception('No se encontraron datos para el pedido.');
        }

        // Configuración de áreas de impresión
        $areasImpresion = [
        'pozoles' => [4, 5],
        'trompo' => [1,2,3,6,7,8,9,10]
        ];

        // Separar platillos por áreas
        $platillosPorArea = [];
        foreach ($detallesData as $detalle) {
            foreach ($areasImpresion as $area => $categorias) {
                if (in_array($detalle['categoria'], $categorias)) {
                    $platillosPorArea[$area][] = $detalle;
                    continue 2;
                }
            }
            // Si no coincide con ninguna área específica, va a cocina general
            $platillosPorArea['cocina_general'][] = $detalle;
        }

        // Generar UN SOLO archivo para todas las áreas
        $fileName = "comanda_{$idPedido}.escpos";
        $filePath = "/var/www/demoPV.comandaperfecta.online/public_html/comandas/" . $fileName;
        $archivoGenerado = "https://demoPV.comandaperfecta.online/comandas/" . $fileName;

        try {
            $connector = new FilePrintConnector($filePath);
            $printer = new Printer($connector);

            // Encabezado común (solo una vez)
            self::imprimirEncabezadoConsolidado($printer, $pedidoData, $datosPedido, 'TODAS LAS AREAS'); // Modificado para pasar $datosPedido

            // Procesar cada área en el mismo ticket
            foreach ($platillosPorArea as $area => $platillos) {
                if (!empty($platillos)) {
                    // Sección para cada área
                    $printer->setJustification(Printer::JUSTIFY_CENTER);
                    $printer->setTextSize(1, 1);
                    $printer->text("\n=== " . strtoupper(str_replace('_', ' ', $area)) . " ===\n");
                    
                    // Configuración del contenido
                    $printer->setJustification(Printer::JUSTIFY_LEFT);
                    $printer->text("Platillo           Cantidad   Comentarios\n"); // Ajuste de espacios para mejor formato
                    $printer->text("-----------------------------------------\n");
                    
                    foreach ($platillos as $detalle) {
                        self::imprimirPlatillo($printer, $detalle);
                    }
                }
            }

            // Pie común (solo una vez)
            self::imprimirPie($printer);
            
            $printer->close();
            
            return $archivoGenerado;
            
        } catch (Exception $e) {
            error_log("Error al generar archivo consolidado: " . $e->getMessage());
            throw new Exception("Error al generar comanda consolidada: " . $e->getMessage());
        }
    }

    // Asegúrate de que esta función 'imprimirEncabezadoConsolidado' esté definida o sea 'imprimirEncabezado' adaptada
    // Se crea una nueva función para manejar el $datosPedido.
    private static function imprimirEncabezadoConsolidado($printer, $pedidoData, $datosPedido, $area) {
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(2, 2);
        $printer->text("Mesa: " . $pedidoData['idMesa'] . "\n");
        $printer->text("Mesero: " . $pedidoData['nombreUsuario'] . "\n");
        
        date_default_timezone_set('America/Mexico_City');
        $printer->setTextSize(1, 1);
        $printer->text("Fecha: " . date('d/m/Y') . "   Hora: " . date('H:i:s') . "\n");
        $printer->text("Comensales: " . $pedidoData['numComensales'] . "\n");
        
        // Información adicional si datosPedido es exitoso
        if ($datosPedido) {
            $printer->text("\n"); // Salto de línea antes de los datos del cliente
            $printer->setTextSize(1, 1);
            $printer->text("Cliente: " . ($datosPedido['nombre'] ?? 'N/A') . "\n");
            $printer->text("Telefono: " . ($datosPedido['telefono'] ?? 'N/A') . "\n");
            $printer->text("Tipo de Entrega: " . ($datosPedido['tipoEntrega'] ?? 'N/A') . "\n");
            if (!empty($datosPedido['direccion'])) {
                $printer->text("Direccion: " . $datosPedido['direccion'] . "\n");
            }
            $printer->text("Hora de Entrega: " . ($datosPedido['horaEntrega'] ?? 'N/A') . "\n");
            $printer->text("\n");
        }

        $printer->setTextSize(2, 2);
        $printer->text("------------------------\n");
        $printer->setTextSize(1, 1);
    }

    // Esta función es para generar archivos por área (como en la versión "Reciente")
    public static function ctrGenerarArchivoPostComandaRecienteRapido($idPedido) {
        // Obtener los datos del pedido
        $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
        $detallesData = CajaModel::mdlObtenerDetallesPedidoR($idPedido);
        $datosPedido = CajaModel::mdlObtenerDatosPedido($idPedido); // Consultar datos_pedido
        
        // DEBUG 1: Ver datos crudos
        error_log("====== DATOS CRUDOS DEL PEDIDO ======");
        error_log(print_r($detallesData, true));

        if (!$pedidoData || !$detallesData) {
            throw new Exception('No se encontraron datos para el pedido.');
        }

        // Configuración de áreas de impresión
        $areasImpresion = [
        'pozoles' => [4, 5],
        'trompo' => [1,2,3,6,7,8,9,10]
        ];

        // Separar platillos por áreas
        $platillosPorArea = [];
        foreach ($detallesData as $detalle) {
            error_log("Procesando producto: ".$detalle['nombrePlatillo']." - Categoría: ".$detalle['categoria']);
            
            foreach ($areasImpresion as $area => $categorias) {
                if (in_array($detalle['categoria'], $categorias)) {
                    error_log("ASIGNADO a $area (Categorías válidas: ".implode(",", $categorias).")");
                    $platillosPorArea[$area][] = $detalle;
                    continue 2;
                }
            }
            $platillosPorArea['cocina_general'][] = $detalle;
        }

        // DEBUG 3: Ver distribución final
        error_log("====== DISTRIBUCIÓN FINAL POR ÁREAS ======");
        foreach ($platillosPorArea as $area => $platillos) {
            error_log("Área $area tiene ".count($platillos)." platillos");
            foreach ($platillos as $p) {
                error_log("- ".$p['nombrePlatillo']." (Categoría ".$p['categoria'].")");
            }
        }

        // Resto del código para generar archivos...
        $archivosGenerados = [];
        foreach ($platillosPorArea as $area => $platillos) {
            if (!empty($platillos)) {
                $fileName = "comandaR_{$idPedido}_{$area}.escpos";
                $filePath = "/var/www/demoPV.comandaperfecta.online/public_html/comandas/" . $fileName;

                try {
                    $connector = new FilePrintConnector($filePath);
                    $printer = new Printer($connector);

                    self::imprimirEncabezado($printer, $pedidoData, $area); // Esta función es la que no incluía datosPedido
                    // Información adicional si datosPedido es exitoso para esta comanda específica
                    if ($datosPedido) { // Solo si es una comanda "general" o "cocina_general"
                        $printer->setTextSize(1, 1);
                        $printer->text("Cliente: " . ($datosPedido['nombre'] ?? 'N/A') . "\n");
                        $printer->text("Tipo de Entrega: " . ($datosPedido['tipoEntrega'] ?? 'N/A') . "\n");
                        $printer->text("\n"); // Salto de línea para separar
                        $printer->setTextSize(2, 2); // Restaurar tamaño después de los datos del cliente
                        $printer->text("------------------------\n"); // Separador
                        $printer->setTextSize(1, 1);
                    }

                    $printer->text("=== " . strtoupper(str_replace('_', ' ', $area)) . " ===\n");
                    $printer->setTextSize(1, 1);
                    $printer->text("Platillo           Cantidad   Comentarios\n"); // Ajuste de espacios
                    $printer->text("-----------------------------------------\n");
                    
                    foreach ($platillos as $detalle) {
                        self::imprimirPlatillo($printer, $detalle);
                    }

                    self::imprimirPie($printer);
                    $printer->close();
                    $archivosGenerados[$area] = "https://demoPV.comandaperfecta.online/comandas/" . $fileName;
                    
                } catch (Exception $e) {
                    error_log("Error al generar archivo para área $area: " . $e->getMessage());
                }
            }
        }

        return $archivosGenerados;
        
    }

    // Función 'imprimirEncabezado' original (para comanda reciente individual por área)
    private static function imprimirEncabezado($printer, $pedidoData, $area) {
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(2, 2);
        $printer->text("Mesa: " . $pedidoData['idMesa'] . "\n");
        $printer->text("Mesero: " . $pedidoData['nombreUsuario'] . "\n");
        
        date_default_timezone_set('America/Mexico_City');
        $printer->setTextSize(1, 1);
        $printer->text("Fecha: " . date('d/m/Y') . "   Hora: " . date('H:i:s') . "\n");
        $printer->text("Comensales: " . $pedidoData['numComensales'] . "\n");
        $printer->setTextSize(2, 2);
        $printer->text("------------------------\n");
        $printer->setTextSize(1, 1);
    }

    private static function imprimirPlatillo($printer, $detalle) {
        $printer->setJustification(Printer::JUSTIFY_LEFT);

        // Datos del platillo
        $platillo = $detalle['nombrePlatillo'] ?? '';
        $cantidad = str_pad($detalle['cantidad'], 8, ' ', STR_PAD_LEFT); // Espacio fijo para cantidad (8 chars)
        $comentario = $detalle['comentarioPlatillo'] ?? '';

        // Dividir nombre del platillo si es muy largo
        $platilloLineas = [];
        while (strlen($platillo) > 20) {
            $platilloLineas[] = substr($platillo, 0, 20);
            $platillo = substr($platillo, 20);
        }
        if ($platillo !== '') {
            $platilloLineas[] = $platillo;
        }

        // Dividir comentario si es muy largo
        $comentarioLineas = [];
        while (strlen($comentario) > 15) {
            $comentarioLineas[] = substr($comentario, 0, 15);
            $comentario = substr($comentario, 15);
        }
        if ($comentario !== '') {
            $comentarioLineas[] = $comentario;
        }

        // Determinar el número máximo de líneas entre platillo y comentario
        $maxLineas = max(count($platilloLineas), count($comentarioLineas));

        // Imprimir filas respetando las columnas
        for ($i = 0; $i < $maxLineas; $i++) {
            $platilloLinea = str_pad($platilloLineas[$i] ?? '', 20, ' ', STR_PAD_RIGHT);
            // 5 espacios antes del comentario + 15 caracteres para el comentario
            // Nota: Aquí se ajusta el espaciado para que el comentario quede alineado.
            $comentarioLinea = str_pad($comentarioLineas[$i] ?? '', 15, ' ', STR_PAD_RIGHT); 

            if ($i === 0) {
                // Primera línea: incluye la cantidad
                $printer->text("$platilloLinea$cantidad$comentarioLinea\n");
            } else {
                // Líneas siguientes: en lugar de cantidad, utilizamos exactamente la misma cantidad de espacios que la cantidad tenía
                $espaciosCantidad = str_pad('', 8, ' ', STR_PAD_LEFT);
                $printer->text("$platilloLinea$espaciosCantidad   $comentarioLinea\n");
            }
        }
    }

    private static function imprimirPie($printer) {
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("-----------------------------------------\n");
        $printer->setTextSize(2, 2);
        $printer->cut();
    }


    public static function ctrEditarPedidoEstatus1Rapido($data)
    {

        $tabla = "pedido";

        $respuesta = PedidosRapidoModel::mdlEditarPedidoEstatus1Rapido($tabla, $data);


        return $respuesta;
    }




}
?>

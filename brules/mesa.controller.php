<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/mesa.model.php';
include_once $dirname.'/plugins/fpdf186/fpdf.php';
require_once $dirname . '/vendor/autoload.php';
include_once $dirname.'/database/caja.model.php';
include_once $dirname.'/brules/inventario.controller.php'; // Incluir el controlador de inventario
include_once $dirname.'/brules/recetario.controller.php'; // Incluir el controlador de inventario

include_once $dirname.'/database/impresiones.model.php';


//use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\EscposImage;

class MesaController{

    public static function ctrAgregarPlatilloMesa($data)

    {
        $tablaPedidos = "pedido";
        $tablaDetallePedidos = "detalle_pedidos";
    
        // Verificar si ya existe un pedido para la mesa
        $pedidoExistente = MesaModel::mdlBuscarPedido($tablaPedidos, $data['idMesa'], $data['idUsuario'] );
        #var_dump($pedidoExistente);exit();
    
        if (!$pedidoExistente) {
            // Si no existe, crear un nuevo pedido
            $nuevoPedido = MesaModel::mdlCrearPedido($tablaPedidos, $data);
            if ($nuevoPedido["success"]) {
                #var_dump($nuevoPedido["id"]);exit();
                $data["idPedido"] = $nuevoPedido["id"];
            } else {
                return ["success" => false, "msg" => "Error al crear el pedido."];
            }
        } else {
            // Si ya existe, usar el ID del pedido existente
            #var_dump($pedidoExistente["idPedido"]);exit();
            $data["idPedido"] = $pedidoExistente["idPedido"];
            $editarPedidoUsu = MesaModel::mdlEditarPedidoUsu($tablaPedidos, $data);
            #var_dump($editarPedidoUsu);exit();
        }
    
        // Agregar el detalle del pedido
        $respuesta = MesaModel::mdlAgregarDetallePedido($tablaDetallePedidos, $data);
    
        return $respuesta;
    }

    public static function ctrEditarPlatilloMesa($data)
    {

        $tabla = "detalle_pedidos";

        $respuesta = MesaModel::mdlEditarPlatilloMesa($tabla, $data);


        return $respuesta;
    }

    public static function ctrMostrarPlatillosByIdMesa($estatus, $valor)
    {

        $tabla = "pedido";

        $respuesta = MesaModel::mdlMostrarPlatillosByIdMesa($tabla, $estatus, $valor);

        return $respuesta;
    }

    public static function ctrMostrarPlatillosPedidos($estatus, $valor, $idUsuario)
    {

        $tabla = "pedido";

        $respuesta = MesaModel::mdlMostrarPlatillosPedidos($tabla, $estatus, $valor, $idUsuario);

        return $respuesta;
    }

    public static function ctrMostrarPlatillosPedidosSinIdRaizIdDetallePedi($estatus, $valor, $idUsuario)
    {

        $tabla = "pedido";

        $respuesta = MesaModel::mdlMostrarPlatillosPedidosSinIdRaizIdDetallePedi($tabla, $estatus, $valor, $idUsuario);

        return $respuesta;
    }

    
    public static function ctrMostrarPlatillosConfirmadosByIdMesa($valor)
    {

        $tabla = "pedido";

        $respuesta = MesaModel::mdlMostrarPlatillosConfirmadosByIdMesa($tabla, $valor);

        return $respuesta;
    }

    public static function ctrMostrarPlatillosConfirmadosByIdDatosPed($valor, $pedidoRaiz, $idUsuario)
    {

        $tabla = "pedido";
        //$tabla = "pedido";

        $respuesta = MesaModel::mdlMostrarPlatillosConfirmadosByIdDatosPed($tabla, $valor, $pedidoRaiz, $idUsuario);

        return $respuesta;
    }


    public static function ctrMostrarEstadoMesa()
    {

        $tabla = "pedido";

        $respuesta = MesaModel::mdlMostrarEstadoMesa($tabla);

        return $respuesta;
    }

    public static function ctrEliminarPlatilloMesa($data)
    {
      if(!empty($data)){

          $tabla = "detalle_pedidos";
          $respuestaEliminar = MesaModel::mdlEliminarPlatilloMesa($tabla, $data);
            #var_dump($respuestaActualizar);
          if ($respuestaEliminar == "ok") {
            $resp = array(
                "success" => true,
                "msg" => "ok",
              );
            return $resp;
            
          }
            $resp = array(
              "success" => false,
              "msg" => "No se pudo eliminar",
            );
          return $resp;
          }
        
    }

    public static function ctrAumentarNumComensales($idPedido, $cantidad)
    {
        // Llamar al modelo para aumentar numComensales
        $tabla = "pedido";
        $respuesta = MesaModel::mdlAumentarNumComensales($tabla, $idPedido, $cantidad);

        if ($respuesta['success']) {
            return ['success' => true];
        } else {
            return ['success' => false, 'msg' => 'Error al aumentar numComensales'];
        }
    }

    // public static function ctrConfirmarPlatillo($data)
    // {
    //     $tabla = "detalle_pedidos";
    //     $respuesta = MesaModel::mdlConfirmarPlatillo($tabla, $data);
    
    //     //var_dump($respuesta);exit();

    //     // Verificar si la confirmación fue exitosa
    //     if ($respuesta['success']) {
    //         // Generar el PDF de la comanda para el pedido confirmado
    //         try {
    //             $rutaPDF = self::ctrGenerarPDFByidPedido($data['idPedido']);
    //             //var_dump("Generado el pdf del general ".$rutaPDF);exit();**

    //             $rutaPDF = self::ctrGenerarPDFComandaReciente($data['idPedido']);

    //             //var_dump("Generado el pdf del especifico osea que termina en R...... ".$rutaPDF);exit();
    //             $respuesta['rutaPDF'] = $rutaPDF; // Agregar la ruta del PDF a la respuesta
    //         } catch (Exception $e) {
    //             // En caso de error al generar el PDF, puedes loguear el error para revisión
    //             error_log("Error al generar PDF para idPedido " . $data['idPedido'] . ": " . $e->getMessage());
    //             $respuesta['rutaPDF'] = null;
    //             //var_dump($respuesta);exit();
    //         }
    //     }
    
    //     return $respuesta;
    // }

    //el que esta fallando 
    // public static function ctrConfirmarPlatillo($data)
    // {
    //     $tabla = "detalle_pedidos";
    //     $respuesta = MesaModel::mdlConfirmarPlatillo($tabla, $data);
    
    //     //var_dump($respuesta);exit();

    //     // Verificar si la confirmación fue exitosa
    //     if ($respuesta['success']) {
    //         // Generar el PDF de la comanda para el pedido confirmado
    //         //var_dump("inicia a generar los pdf");exit();
    //         try {

    //             //var_dump("inicia a generar el pdf");exit();
    //             $rutaPDF = self::ctrGenerarPDFByidPedido($data['idPedido']);
    //             //var_dump("Generado el pdf del general ".$rutaPDF);exit();

    //             //var_dump("inicia a generar el pdf reciente");exit();
    //             $rutaPDF = self::ctrGenerarPDFComandaReciente($data['idPedido']);
    //             #var_dump("Generado el pdf del especifico osea que termina en R...... ".$rutaPDF);exit();

    //             $respuesta['rutaPDF'] = $rutaPDF; // Agregar la ruta del PDF a la respuesta

    //             //cuando solo envio el IdImpreso 
    //             //var_dump("Llego a cambiar el estatus de impreso a 1 ");exit();
    //             $respuesta2 = MesaModel::mdlConfirmarPlatilloImpreso($tabla, $data);
    //         } catch (Exception $e) {
    //             // En caso de error al generar el PDF, puedes loguear el error para revisión
    //             error_log("Error al generar PDF para idPedido " . $data['idPedido'] . ": " . $e->getMessage());
    //             $respuesta['rutaPDF'] = null;
    //             //var_dump($respuesta);exit();
    //         }
    //     }
    
    //     return $respuesta;
    // }


    public static function ctrConfirmarPlatillo($data)
{
    // Primero, actualiza el estatus en detalle_pedidos
    $tablaDetalle = "detalle_pedidos";
    $respuestaDetalle = MesaModel::mdlConfirmarPlatillo($tablaDetalle, $data);

    if ($respuestaDetalle['success']) {
        // Verificar si numComensales está presente en los datos
        if (isset($data['numComensales'])) {
            // Actualizar numComensales en la tabla pedido
            $tablaPedido = "pedido";
            $respuestaPedido = MesaModel::mdlActualizarNumComensales($tablaPedido, $data);

            if (!$respuestaPedido['success']) {
                return ['success' => false, 'msg' => 'Error al actualizar numComensales'];
            }
        }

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
                $cantidadReducir = self::convertirUnidad($insumo["cantidad"], $insumo["unidadAbreviatura"]) * $cantidadPlatillo;
                $inventario = InventarioController::ctrObtenerProductoInventario($insumo["id"]);
                
                if (!$inventario) {
                    return ['success' => false, 'msg' => 'Error al obtener el inventario del insumo: ' . $insumo["nombre"]];
                }

                $cantidadInventario = self::convertirUnidad($inventario["cantidad"], $inventario["abreviatura_unidad"]);
                if (($cantidadInventario - $cantidadReducir) < 0) {
                    return ['success' => false, 'msg' => 'No hay suficiente inventario del insumo: ' . $insumo["nombre"]];
                }
            }

            // Si hay suficientes ingredientes, proceder con la actualización
            foreach ($receta["data"]["insumos"] as $insumo) {
                $cantidadReducir = self::convertirUnidad($insumo["cantidad"], $insumo["unidadAbreviatura"]) * $cantidadPlatillo;
                $inventario = InventarioController::ctrObtenerProductoInventario($insumo["id"]);
                $cantidadInventario = self::convertirUnidad($inventario["cantidad"], $inventario["abreviatura_unidad"]);
                $cantidadFinal = $cantidadInventario - $cantidadReducir;
                $cantidadFinalOriginal = self::convertirUnidadInversa($cantidadFinal, $inventario["abreviatura_unidad"]);
                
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

        // Si todo fue exitoso
        return ['success' => true, 'idPedido' => $data["idPedido"]];
    }

    return ['success' => false, 'msg' => 'Error al confirmar el platillo'];
}


    public static function convertirUnidad($cantidad, $unidad) {
        // Lógica de conversión de unidades
        $conversiones = [
            // MASA
            "kg" => 1000,  // 1 kg = 1000 g
            "g" => 1,      // 1 g = 1 g
            "mg" => 0.001, // 1 mg = 0.001 g
            "lb" => 453.592, // 1 libra = 453.592 g
            "oz" => 28.3495, // 1 onza = 28.3495 g
        
            // VOLUMEN
            "l" => 1000,   // 1 litro = 1000 ml
            "ml" => 1,     // 1 ml = 1 ml
            "taza" => 250, // 1 taza = 250 ml
            "cda" => 15,   // 1 cucharada = 15 ml
            "cdta" => 5,   // 1 cucharadita = 5 ml
            "gal" => 3785.41, // 1 galón = 3785.41 ml
        
            // UNIDADES COMERCIALES
            "unidad" => 1, // 1 unidad base
            "docena" => 12, // 1 docena = 12 unidades
        ];

        return $cantidad * $conversiones[$unidad];
    }

    public static function convertirUnidadInversa($cantidad, $unidad) {
        // Lógica de conversión inversa de unidades
        $conversiones = [
            // MASA
            "kg" => 0.001,  // 1 g = 0.001 kg
            "g" => 1,       // 1 g = 1 g
            "mg" => 1000,   // 1 g = 1000 mg
            "lb" => 0.00220462, // 1 g = 0.00220462 lb
            "oz" => 0.035274, // 1 g = 0.035274 oz
        
            // VOLUMEN
            "l" => 0.001,   // 1 ml = 0.001 l
            "ml" => 1,      // 1 ml = 1 ml
            "taza" => 0.004, // 1 ml = 0.004 taza
            "cda" => 0.0666667, // 1 ml = 0.0666667 cda
            "cdta" => 0.2,   // 1 ml = 0.2 cdta
            "gal" => 0.000264172, // 1 ml = 0.000264172 gal
        
            // UNIDADES COMERCIALES
            "unidad" => 1, // 1 unidad base
            "docena" => 0.0833333, // 1 unidad = 0.0833333 docena
        ];

        return $cantidad * $conversiones[$unidad];
    }

    public static function ctrConfirmarImpresion($data)
    {
        try {
        // 1. Generar ambos archivos (pero solo usaremos el reciente)
        $rutaComandaNormal = self::ctrGenerarArchivoPostComanda($data['idPedido']);
        $rutasComandaReciente = self::ctrGenerarArchivoPostComandaReciente($data['idPedido']);
        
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

    public static function ctrConfirmarRegistroImpreso($data)
    {
        try {
            $tabla = "detalle_pedidos";
            $respuesta = MesaModel::mdlConfirmarPlatilloImpreso($tabla, $data);

            if ($respuesta["success"]) {
                return [
                    "success" => true,
                    "msg" => "Registro impreso confirmado correctamente."
                ];
            } else {
                return [
                    "success" => false,
                    "msg" => "Error al confirmar el registro impreso."
                ];
            }
        } catch (Exception $e) {
            return [
                "success" => false,
                "msg" => "Excepción: " . $e->getMessage()
            ];
        }
    }
    
        public static function ctrConfirmarCreacionArchivo($data)
    {
        try {
            // Generar los archivos ESC/POS
            $rutaComandaGeneral = self::ctrGenerarArchivoPostComanda($data['idPedido']);
            $rutaComandaReciente = self::ctrGenerarArchivoPostComandaReciente($data['idPedido']);
            
            // var_dump();
            // Verificar si las rutas se generaron correctamente
            if ($rutaComandaGeneral && $rutaComandaReciente) {
                // Ejecutar la impresión
                $tipo = "comanda";
                $numCopias = 1;
                
                // Devolver respuesta exitosa
                return [
                    "success" => true,
                    "msg" => "Archivos generados e impresión realizada correctamente.",
                    "rutaComandaGeneral" => $rutaComandaGeneral,
                    "rutaComandaReciente" => $rutaComandaReciente
                ];
            } else {
                throw new Exception("Error al generar las rutas de los archivos.");
            }
        } catch (Exception $e) {
            // Manejar errores y devolver una respuesta fallida
            error_log("Error al generar archivos para idPedido " . $data['idPedido'] . ": " . $e->getMessage());
            return [
                "success" => false,
                "msg" => "Error al generar archivos: " . $e->getMessage()
            ];
        }
    }



    
    

    public static function ctrConfirmarPlatilloM($data)
    {
        $tabla = "detalle_pedidos";
        $respuesta = MesaModel::mdlConfirmarPlatilloM($tabla, $data);
        return $respuesta;
    }


    public static function ctrEliminarPlaNoConf($data)
    {
        $tabla = "detalle_pedidos";
        $respuesta = MesaModel::mdlEliminarPlaNoConf($tabla, $data);
        return $respuesta;
    }
    
    public static function ctrConfirmarM($data)
    {
        $tabla = "pedido";
        $respuesta = MesaModel::mdlConfirmarM($tabla, $data);
        return $respuesta;
    }
    
    public static function ctrSolicitarCancelacion($data)
{
    $tabla = "detalle_pedidos";
    $respuesta = MesaModel::mdlSolicitarCancelacion($tabla, $data);
    return $respuesta;
}

public static function ctrGetCancellationRequests()
{
    $count = MesaModel::mdlGetCancellationRequests();
    return $count;
}


public static function ctrObtenerMesasConPedidos()
    {
        $tablaPedidos = "pedido";
        $tablaDetalles = "detalle_pedidos";

        // Aquí obtenemos las mesas con pedidos en estado 1 y que tienen al menos un detalle de pedido
        $respuesta = MesaModel::mdlObtenerMesasConPedidos($tablaPedidos, $tablaDetalles);

        return $respuesta;
    }


    public static function ctrGenerarPDFByidPedido($idPedido)
    {
        try {
            // Obtener los datos del pedido
            $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
            $detallesData = CajaModel::mdlObtenerDetallesPedido($idPedido);
    
            // Verificar que se obtuvieron los datos
            if (!$pedidoData || !$detallesData) {
                throw new Exception('No se encontraron datos para el pedido.');
            }
    
            // Ordenar los datos: primero categorías diferentes a 1, 2, 3, luego 1, 2, 3
            usort($detallesData, function ($a, $b) {
                if (in_array($a['categoria'], [1, 2, 3]) && !in_array($b['categoria'], [1, 2, 3])) {
                    return 1; // Mueve $a después de $b
                }
                if (!in_array($a['categoria'], [1, 2, 3]) && in_array($b['categoria'], [1, 2, 3])) {
                    return -1; // Mueve $a antes de $b
                }
                return $a['categoria'] <=> $b['categoria']; // Ordena por categoría
            });
    
            // Crear instancia de PDF
            $pdf = new PDFcomandas();
            $pdf->AddPage();
            $pdf->TicketBody($pedidoData, $detallesData);
    
            // Generar nombre del archivo con el ID del pedido
            $fileName = "comanda_$idPedido.pdf";
    
            // Definir la ruta completa para guardar el archivo
            $filePath = $_SERVER['DOCUMENT_ROOT'] . "/proyectos/sisPlayaDelCarmen/comandas/" . $fileName;
    
            // Asegurarse de que la carpeta exista
            if (!is_dir(dirname($filePath))) {
                mkdir(dirname($filePath), 0755, true);
            }
    
            // Guardar el archivo PDF en el servidor
            $pdf->Output('F', $filePath);
    
            // Limpiar el buffer de salida antes de devolver la URL
            ob_clean();
    
            // Devolver la URL del archivo generado
            return "/proyectos/sisPlayaDelCarmen/comandas/" . $fileName;
    
        } catch (Exception $e) {
            // Limpiar el buffer de salida en caso de error
            ob_clean();
            throw $e;
        }
    }
    

    // public static function ctrGenerarPDFComandaReciente($idPedido) {
    //     $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
    //     $detallesData = CajaModel::mdlObtenerDetallesPedidoR($idPedido); // Nueva función en el modelo
    
    //     //var_dump($pedidoData);exit();
    //     //var_dump($detallesData);exit();
    //     if (!$pedidoData || !$detallesData) {
    //         throw new Exception('No se encontraron datos para el pedido.');
    //     }
    
    //     $pdf = new PDFcomandas();
    //     $pdf->AddPage();
    //     $pdf->TicketBody($pedidoData, $detallesData);
    //     $fileName = "comandaR_$idPedido.pdf";
    //     $filePath = $_SERVER['DOCUMENT_ROOT'] . "/proyectos/sisPlayaDelCarmen/comandas/" . $fileName;
    
    //     if (!is_dir(dirname($filePath))) {
    //         mkdir(dirname($filePath), 0755, true);
    //     }
    
    //     $pdf->Output('F', $filePath);
    //     ob_clean();
    //     return "/proyectos/sisPlayaDelCarmen/comandas/" . $fileName;
    // }


    public static function ctrGenerarPDFComandaReciente($idPedido) {
        // Obtener datos del pedido y detalles
        $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
        $detallesData = CajaModel::mdlObtenerDetallesPedidoR($idPedido); // Nueva función en el modelo
    
        //var_dump("1".$pedidoData);exit();
        //var_dump("2".$detallesData);exit();
        
        if (!$pedidoData || !$detallesData) {
            throw new Exception('No se encontraron datos para el pedido.');
        }
    
        // Generar PDF
        $pdf = new PDFcomandas();
        $pdf->AddPage();
        $pdf->TicketBody($pedidoData, $detallesData);
        $fileName = "comandaR_$idPedido.pdf";
        $filePath = $_SERVER['DOCUMENT_ROOT'] . "/proyectos/sisPlayaDelCarmen/comandas/" . $fileName;
    
        if (!is_dir(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }
    
        $pdf->Output('F', $filePath);
        ob_clean();
    
        // --- Lógica para imprimir en la impresora térmica ---
        // try {
        //     error_log("Iniciando conexión a la impresora térmica...");
    
        //     // Conexión a la impresora térmica
        //     $connector = new WindowsPrintConnector("POS58");
        //     //$connector = new WindowsPrintConnector("\\\\LAPTOP-QJLA7F8U\\POS58");

        //     #var_dump("Conexión a la impresora exitosa.");exit();
    
        //     $printer = new Printer($connector);
    
        //     // Encabezado de la comanda
        //     $printer->setJustification(Printer::JUSTIFY_CENTER);
        //     $printer->setTextSize(2, 2);
        //     $printer->text("Mesa: " . $pedidoData['idMesa'] . "\n");
        //     $printer->text("Mesero: " . $pedidoData['nombreUsuario'] . "\n");
        //     $printer->text("----------------------------\n");
        //     error_log("Encabezado impreso correctamente.");
    
        //     // Columnas de la comanda
        //     $printer->setTextSize(1, 1);
        //     $printer->text("Platillo          Cantidad\n");
        //     $printer->text("----------------------------\n");
    
        //     // Separar datos por categorías
        //     $otrosPlatillos = array_filter($detallesData, function ($detalle) {
        //         return !in_array($detalle['categoria'], [1, 2, 3]);
        //     });
    
        //     $categoriasEspeciales = array_filter($detallesData, function ($detalle) {
        //         return in_array($detalle['categoria'], [1, 2, 3]);
        //     });
    
        //     // Imprimir otros platillos
        //     foreach ($otrosPlatillos as $detalle) {
        //         $printer->setJustification(Printer::JUSTIFY_LEFT);
        //         $printer->text(str_pad($detalle['nombrePlatillo'], 16));
        //         $printer->text(str_pad($detalle['cantidad'], 10, ' ', STR_PAD_LEFT) . "\n");
        //     }
    
        //     // Salto de línea para diferenciar bloques
        //     if (count($otrosPlatillos) > 0 && count($categoriasEspeciales) > 0) {
        //         $printer->text("\n");
        //     }
    
        //     // Imprimir categorías especiales
        //     foreach ($categoriasEspeciales as $detalle) {
        //         $printer->setJustification(Printer::JUSTIFY_LEFT);
        //         $printer->text(str_pad($detalle['nombrePlatillo'], 16));
        //         $printer->text(str_pad($detalle['cantidad'], 10, ' ', STR_PAD_LEFT) . "\n");
        //     }
    
        //     // Finalizar ticket
        //     $printer->text("----------------------------\n");
        //     $printer->setTextSize(2, 2);
        //     $printer->text("Gracias por su preferencia\n");
        //     error_log("Cuerpo del ticket impreso correctamente.");
    
        //     // Corte de papel
        //     $printer->cut();
        //     $printer->close();
        //     error_log("Impresión completada correctamente.");
        // } catch (Exception $e) {
        //     var_dump($e->getMessage());exit();
        //     error_log("Error al imprimir en la impresora térmica: " . $e->getMessage());
        //     throw $e;
        // }
    
        // Devolver la ruta del PDF
        return "/proyectos/sisPlayaDelCarmen/comandas/" . $fileName;
    }
    

    

    public static function ctrVerificarIdPedido($idPedido)
    {
        $tabla = "datos_pedido";
        $respuesta = MesaModel::mdlVerificarIdPedido($tabla, $idPedido);

        if ($respuesta) {
            return [
                "success" => true,
                "data" => $respuesta
            ];
        } else {
            return ["success" => false];
        }
    }
    
	
	        public static function ctrGenerarArchivoPostComanda($idPedido) {
    // Obtener los datos del pedido
    $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
    $detallesData = CajaModel::mdlObtenerDetallesPedido($idPedido);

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
        self::imprimirEncabezado($printer, $pedidoData, 'TODAS LAS AREAS');

        // Procesar cada área en el mismo ticket
        foreach ($platillosPorArea as $area => $platillos) {
            if (!empty($platillos)) {
                // Sección para cada área
                $printer->setJustification(Printer::JUSTIFY_CENTER);
                $printer->setTextSize(1, 1);
                $printer->text("\n=== " . strtoupper(str_replace('_', ' ', $area)) . " ===\n");
                
                // Configuración del contenido
                $printer->setJustification(Printer::JUSTIFY_LEFT);
                $printer->text("Platillo            Cantidad   Comentarios\n");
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

    //estoy editando esta funcion para que sea igual que la otra de generar archivo post comanda reciente pero la comentada. 
     public static function ctrGenerarArchivoPostComandaReciente($idPedido)
{
    // Obtener los datos del pedido
    $pedidoData = CajaModel::mdlObtenerPedido($idPedido);
    $detallesData = CajaModel::mdlObtenerDetallesPedidoR($idPedido);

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

                self::imprimirEncabezado($printer, $pedidoData, $area);
                $printer->text("=== " . strtoupper(str_replace('_', ' ', $area)) . " ===\n");
                $printer->setTextSize(1, 1);
                $printer->text("Platillo            Cantidad   Comentarios\n");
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

    private static function imprimirEncabezado($printer, $pedidoData, $area)
    {
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->setTextSize(2, 2);
        $printer->text("Mesa: " . $pedidoData['idMesa'] . "\n");
        //$printer->text("Area: " . strtoupper(str_replace('_', ' ', $area)) . "\n");
        $printer->text("Mesero: " . $pedidoData['nombreUsuario'] . "\n");
        
        date_default_timezone_set('America/Mexico_City');
        $printer->setTextSize(1, 1);
        $printer->text("Fecha: " . date('d/m/Y') . "  Hora: " . date('H:i:s') . "\n");
        $printer->text("Comensales: " . $pedidoData['numComensales'] . "\n");
        $printer->setTextSize(2, 2);
        $printer->text("------------------------\n");
        $printer->setTextSize(1, 1);
    }

    private static function imprimirPlatillo($printer, $detalle)
    {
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
            $comentarioLinea = str_pad($comentarioLineas[$i] ?? '', 15, ' ', STR_PAD_RIGHT);

                    if ($i === 0) {
                        // Primera línea: incluye la cantidad
                        $printer->text("$platilloLinea$cantidad$comentarioLinea\n");
                    } else {
                        // Líneas siguientes: en lugar de cantidad, utilizamos exactamente la misma cantidad de espacios que la cantidad tenía
                // Líneas siguientes: rellenar espacio para la cantidad con el mismo ancho
                $espaciosCantidad = str_pad('', 8, ' ', STR_PAD_LEFT);
                $printer->text("$platilloLinea$espaciosCantidad   $comentarioLinea\n");
            }
        }
    }

    private static function imprimirPie($printer)
    {
        $printer->setJustification(Printer::JUSTIFY_CENTER);
        $printer->text("-----------------------------------------\n");
        $printer->setTextSize(2, 2);
        $printer->cut();
    }


    public static function ctrObtenerPedidosFiltrados() {
        return MesaModel::mdlObtenerPedidosFiltrados();
    }

    public static function ctrObtenerMesasConEstado() {
        return MesaModel::mdlObtenerMesasConEstado();
    }
    


    public static function ctrEditarPedidoEstatus1($data)
    {

        $tabla = "pedido";

        $respuesta = MesaModel::mdlEditarPedidoEstatus1($tabla, $data);


        return $respuesta;
    }


    public static function ctrVerificarMesa($numMesa) {
        $tabla = "mesas"; // Nombre de la tabla
        $respuesta = MesaModel::mdlVerificarMesa($tabla, $numMesa);
        //var_dump( $respuesta);

        if ($respuesta) {
            return ["success" => true, "msg" => "Mesa existente"];
        } else {
            return ["success" => false, "msg" => "Mesa disponible"];
        }
    }
    

    public static function ctrCrearMesa($numMesa) {
        $tabla = "mesas";
        $respuesta = MesaModel::mdlCrearMesa($tabla, $numMesa);
        if ($respuesta) {
            return ["success" => true, "msg" => "Mesa creada con éxito."];
        }
        return ["success" => false, "msg" => "Error al crear la mesa."];
    }
    
     public static function ctrVerificarInventarioMultiple($idsDetallePedidos, $idPedido) {
        foreach ($idsDetallePedidos as $idDetalle) {
            $detallePedido = MesaModel::mdlObtenerDetallePedido($idDetalle);

            if (!$detallePedido) {
                return ['success' => false, 'msg' => 'Error al obtener el detalle del pedido para el ID: ' . $idDetalle];
            }

            $idPlatillo = $detallePedido["idPlatillo"];
            $cantidadSolicitada = $detallePedido["cantidad"];
            // Asegúrate de que tu mdlObtenerDetallePedido devuelve el nombre del platillo
            $nombrePlatillo = isset($detallePedido["nombre_platillo"]) ? $detallePedido["nombre_platillo"] : "Platillo Desconocido (ID: " . $idPlatillo . ")";

            // 1. Verificar inventario directo si existe
            $inventarioDirecto = InventarioController::ctrObtenerProductoInventarioDirecto($idPlatillo);
            if ($inventarioDirecto) {
                $cantidadActual = floatval($inventarioDirecto["cantidad"]);

                if (($cantidadActual - $cantidadSolicitada) < 0) {
                    return [
                        'success' => false,
                        'msg' => "Inventario insuficiente para el platillo '$nombrePlatillo'. Se solicitan $cantidadSolicitada, disponibles: $cantidadActual."
                    ];
                }
                continue; // Si hay suficiente inventario directo, pasa al siguiente platillo
            }

            // 2. Si no hay inventario directo, verificar inventario basado en receta
            $receta = RecetarioController::ctrObtenerRecetaByIdPlatillo($idPlatillo);
            if ($receta["success"] && !empty($receta["data"]["insumos"])) {
                foreach ($receta["data"]["insumos"] as $insumo) {
                    // Convertir la cantidad del insumo en la receta a la unidad base para cálculo
                    $cantidadReducirPorPlatillo = self::convertirUnidad($insumo["cantidad"], $insumo["unidadAbreviatura"]);
                    $cantidadTotalReducir = $cantidadReducirPorPlatillo * $cantidadSolicitada;

                    $inventarioInsumo = InventarioController::ctrObtenerProductoInventario($insumo["id"]);

                    if (!$inventarioInsumo) {
                        return [
                            'success' => false,
                            'msg' => 'Error al obtener el inventario del insumo: ' . $insumo["nombre"] . ' para el platillo: ' . $nombrePlatillo
                        ];
                    }

                    // Convertir la cantidad del inventario del insumo a la unidad base para comparación
                    $cantidadInventarioInsumo = self::convertirUnidad($inventarioInsumo["cantidad"], $inventarioInsumo["abreviatura_unidad"]);

                    if (($cantidadInventarioInsumo - $cantidadTotalReducir) < 0) {
                        return [
                            'success' => false,
                            'msg' => "Inventario insuficiente del insumo '" . $insumo["nombre"] . "' para el platillo '$nombrePlatillo'. Se necesitan " . round($cantidadTotalReducir, 2) . " " . $insumo["unidadAbreviatura"] . ", disponibles: " . round($cantidadInventarioInsumo, 2) . " " . $inventarioInsumo["abreviatura_unidad"] . "."
                        ];
                    }
                }
            } else {
                // Si el platillo no tiene manejo de inventario (ni directo ni receta)
                error_log("Advertencia: Platillo '" . $nombrePlatillo . "' (ID: " . $idPlatillo . ") no tiene manejo de inventario directo ni receta asociada. Permitiendo continuar.");
                // Si quieres que esto detenga el flujo, descomenta la siguiente línea:
                // return ['success' => false, 'msg' => "El platillo '$nombrePlatillo' no tiene manejo de inventario configurado."];
            }
        }
        return ['success' => true]; // Si todas las verificaciones pasaron
    }

    
    // Función `ctrConfirmarPlatilloFinal` (Ahora solo confirma estatus y reduce inventario)
    
    public static function ctrConfirmarPlatilloFinal($data) { // Antes era ctrConfirmarPlatillo
        // Obtener detalles del platillo para la cantidad y el nombre
        $detallePedido = MesaModel::mdlObtenerDetallePedido($data["idDetallePedidos"]);
        if (!$detallePedido) {
            return ['success' => false, 'msg' => 'Error al obtener el detalle del pedido para confirmar.'];
        }
        $idPlatillo = $detallePedido["idPlatillo"];
        $cantidadPlatillo = $detallePedido["cantidad"];
        $nombrePlatillo = isset($detallePedido["nombre_platillo"]) ? $detallePedido["nombre_platillo"] : "Platillo Desconocido (ID: " . $idPlatillo . ")";

        // 1. Actualiza el estatus en detalle_pedidos
        $tablaDetalle = "detalle_pedidos";
        $respuestaDetalle = MesaModel::mdlConfirmarPlatillo($tablaDetalle, $data);

        if ($respuestaDetalle['success']) {
            // 2. Actualizar numComensales si es necesario
            if (isset($data['numComensales'])) {
                $tablaPedido = "pedido";
                $respuestaPedido = MesaModel::mdlActualizarNumComensales($tablaPedido, $data);
                if (!$respuestaPedido['success']) {
                    error_log("Error al actualizar numComensales para el pedido " . $data["idPedido"]);
                    // Considera si este error debe ser crítico o solo logueado.
                }
            }

            // 3. Reducir el inventario (directo o por receta)
            $inventarioActualizado = false;

            // Reducir inventario directo
            $inventarioDirecto = InventarioController::ctrObtenerProductoInventarioDirecto($idPlatillo);
            if ($inventarioDirecto) {
                $cantidadActual = floatval($inventarioDirecto["cantidad"]);
                $cantidadNueva = $cantidadActual - $cantidadPlatillo;
                $actualizacionDirecta = InventarioController::ctrActualizarInventario($inventarioDirecto["idinventario"], $cantidadNueva);
                if (!$actualizacionDirecta) {
                    return ['success' => false, 'msg' => "Error al reducir el inventario directo para el platillo '$nombrePlatillo'."];
                }
                $inventarioActualizado = true;
            } else {
                // Reducir inventario basado en receta
                $receta = RecetarioController::ctrObtenerRecetaByIdPlatillo($idPlatillo);
                if ($receta["success"] && !empty($receta["data"]["insumos"])) {
                    foreach ($receta["data"]["insumos"] as $insumo) {
                        $cantidadReducirPorPlatillo = self::convertirUnidad($insumo["cantidad"], $insumo["unidadAbreviatura"]);
                        $cantidadTotalReducir = $cantidadReducirPorPlatillo * $cantidadPlatillo;

                        $inventarioInsumo = InventarioController::ctrObtenerProductoInventario($insumo["id"]);
                        $cantidadInventarioInsumo = self::convertirUnidad($inventarioInsumo["cantidad"], $inventarioInsumo["abreviatura_unidad"]);
                        $cantidadFinal = $cantidadInventarioInsumo - $cantidadTotalReducir;
                        // Convierte la cantidad final de nuevo a la unidad original del inventario para guardar
                        $cantidadFinalOriginal = self::convertirUnidadInversa($cantidadFinal, $inventarioInsumo["abreviatura_unidad"]);

                        $actualizacion = InventarioController::ctrActualizarInventario($insumo["id"], $cantidadFinalOriginal);
                        if (!$actualizacion) {
                            return ['success' => false, 'msg' => "Error al reducir el inventario del insumo '" . $insumo["nombre"] . "' para el platillo '$nombrePlatillo'."];
                        }
                    }
                    $inventarioActualizado = true;
                }
            }

            if (!$inventarioActualizado) {
                error_log("Advertencia: El platillo '" . $nombrePlatillo . "' (ID: " . $idPlatillo . ") se confirmó pero no se redujo ningún inventario (no tiene manejo de inventario configurado).");
                // Si quieres que esto sea un error fatal, descomenta la siguiente línea:
                // return ['success' => false, 'msg' => "El platillo '$nombrePlatillo' no tiene manejo de inventario configurado para la reducción."];
            }

            // Si todo fue exitoso
            return ['success' => true, 'idPedido' => $data["idPedido"]];
        }

        return ['success' => false, 'msg' => 'Error al actualizar el estatus del platillo.'];
    }
    


  




    
    




}

// class PDFcomandas extends FPDF {
//     function Header() {
//         $this->SetFont('Arial', 'B', 16);
//         $this->Ln(5);
//     }

//     function TicketBody($pedidoData, $detallesData) {
//         // Configuración inicial
//         $this->SetFont('Arial', 'B', 16);
//         $this->Cell(0, 10, "Mesa: " . $pedidoData['idMesa'] . " | Mesero: " . $pedidoData['nombreUsuario'], 0, 1, 'C');
//         $this->Ln(5);

//         // Encabezado de columnas (Sin la columna de precio)
//         $this->SetX(30);
//         $this->SetFont('Arial', '', 10);
//         $this->Cell(100, 7, 'Platillo', 0, 0); // Ancho aumentado para ajustar el espacio
//         $this->Cell(30, 7, 'Cantidad', 0, 1, 'C'); // Cambia 0, 1 a finalizar la línea
//         $this->Ln(1);

//         // Línea divisoria
//         $this->SetX(30);
//         $this->Cell(130, 0, str_repeat('-', 46), 0, 1, 'C');
//         $this->Ln(1);

//         // Separar los datos en dos bloques
//         $otrosPlatillos = array_filter($detallesData, function ($detalle) {
//             return !in_array($detalle['categoria'], [1, 2, 3]);
//         });

//         $categoriasEspeciales = array_filter($detallesData, function ($detalle) {
//             return in_array($detalle['categoria'], [1, 2, 3]);
//         });

//         // Renderizar los otros platillos primero
//         foreach ($otrosPlatillos as $detalle) {
//             $this->SetX(30);
//             $this->Cell(100, 7, $detalle['nombrePlatillo'], 0, 0);
//             $this->Cell(30, 7, $detalle['cantidad'], 0, 1, 'C'); // Cambia 0, 1 para finalizar la línea
//         }

//         // Salto de línea para diferenciar bloques
//         if (count($otrosPlatillos) > 0 && count($categoriasEspeciales) > 0) {
//             $this->Ln(5);
//         }

//         // Renderizar las categorías especiales al final
//         foreach ($categoriasEspeciales as $detalle) {
//             $this->SetX(30);
//             $this->Cell(100, 7, $detalle['nombrePlatillo'], 0, 0);
//             $this->Cell(30, 7, $detalle['cantidad'], 0, 1, 'C'); // Cambia 0, 1 para finalizar la línea
//         }

//         // Línea divisoria final
//         $this->Ln(2);
//         $this->SetX(30);
//         $this->Cell(130, 0, str_repeat('-', 46), 0, 1, 'C');
//     }
// }

class PDFcomandas extends FPDF {
    function __construct() {
        parent::__construct('P', 'mm', [72, 150]); // Ancho 80 mm, longitud inicial 150 mm (se ajustará dinámicamente)
        $this->SetMargins(1, 1, 1); // Márgenes izquierdo, superior, derecho de 5 mm
        $this->SetAutoPageBreak(true, 2); // Salto de página automático con margen inferior de 10 mm
    }



    function TicketBody($pedidoData, $detallesData) {
        // Encabezado del ticket
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(0, 5, "Mesa: " . $pedidoData['idMesa'], 0, 1, 'C');
        $this->Cell(0, 5, "Mesero: " . $pedidoData['nombreUsuario'], 0, 1, 'C');
        $this->Ln(2);

        // Línea divisoria
        $this->Cell(0, 0, str_repeat('-', 40), 0, 1, 'C');
        $this->Ln(2);

        // Encabezado de columnas
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(50, 6, 'Platillo', 0, 0, 'L');
        $this->Cell(20, 6, 'Cant.', 0, 1, 'R');

        // Detalles de los platillos
        $this->SetFont('Arial', '', 9);

        // Separar los datos en bloques (otros y categorías especiales)
        $otrosPlatillos = array_filter($detallesData, function ($detalle) {
            return !in_array($detalle['categoria'], [1, 2, 3]);
        });
        $categoriasEspeciales = array_filter($detallesData, function ($detalle) {
            return in_array($detalle['categoria'], [1, 2, 3]);
        });

        // Renderizar otros platillos
        foreach ($otrosPlatillos as $detalle) {
            $this->Cell(50, 5, utf8_decode($detalle['nombrePlatillo']), 0, 0, 'L');
            $this->Cell(20, 5, $detalle['cantidad'], 0, 1, 'R');
        }

        // Salto de línea entre bloques
        if (count($otrosPlatillos) > 0 && count($categoriasEspeciales) > 0) {
            $this->Ln(2);
            $this->Cell(0, 0, str_repeat('-', 40), 0, 1, 'C');
            $this->Ln(2);
        }

        // Renderizar categorías especiales
        foreach ($categoriasEspeciales as $detalle) {
            $this->Cell(50, 5, utf8_decode($detalle['nombrePlatillo']), 0, 0, 'L');
            $this->Cell(20, 5, $detalle['cantidad'], 0, 1, 'R');
        }

        // Línea divisoria final
        $this->Ln(2);
        $this->Cell(0, 0, str_repeat('-', 40), 0, 1, 'C');
    }
}


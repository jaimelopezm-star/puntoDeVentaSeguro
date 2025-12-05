<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/pedidosRecientes.model.php';
require_once $dirname . '/vendor/autoload.php';
include_once $dirname.'/database/impresiones.model.php';
include_once $dirname.'/brules/impresiones.controller.php';

//use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\EscposImage;



class PedidosRecientesController{

    public static function ctrMostrarPedidosRecientesM($estatus) {
        $tablaPedidos = "pedido";
        $tablaDetalle = "detalle_pedidos";
        $tablaDatosPedido = "datos_pedido";
        

        $respuesta = PedidosRecientesModel::mdlMostrarPedidosRecientesM($tablaPedidos, $tablaDetalle, $estatus, $tablaDatosPedido);
        return $respuesta;
    }

    public static function ctrMostrarPlatillosPedidosRecientes($estatus) {
        $tablaPedidos = "pedido";
        $tablaDetalle = "detalle_pedidos";
        $tablaDatosPedido = "datos_pedido";
        

        $respuesta = PedidosRecientesModel::mdlMostrarPedidosRecientesM($tablaPedidos, $tablaDetalle, $estatus, $tablaDatosPedido);
        return $respuesta;
    }

    public static function ctrMostrarPedidosRecientesM2($estatus) {
        $tablaPedidos = "pedido";
        $tablaDetalle = "detalle_pedidos";
        $tablaDatosPedido = "datos_pedido";
        

        $respuesta = PedidosRecientesModel::mdlMostrarPedidosRecientesM2($tablaPedidos, $tablaDetalle, $estatus, $tablaDatosPedido);
        return $respuesta;
    }


    public static function ctrMostrarPedidos($estatus) {
        $tablaPedidos = "pedido";
        $tablaDetalle = "detalle_pedidos";
        $tablaDatosPedido = "datos_pedido";

        $respuesta = PedidosRecientesModel::mdlMostrarPedidos($tablaPedidos, $tablaDetalle, $tablaDatosPedido, $estatus);
        return $respuesta;
    }

    public static function ctrActualizarEstatusImpresion($data) {
        $tabla = "detalle_pedidos";
        $respuesta = PedidosRecientesModel::mdlActualizarEstatusImpresion($tabla, $data);
    
        if ($respuesta) {
            return ["success" => true, "msg" => "Estatus actualizado correctamente"];
        } else {
            return ["success" => false, "msg" => "Error al actualizar el estatus"];
        }
    }

    public static function ctrMostrarPedidosByIdUsuario($idUsuario) {
        $tablaPedidos = "pedido";
        $tablaDetalle = "detalle_pedidos";
        $tablaDatosPedido = "datos_pedido";
    
        
        $respuesta = PedidosRecientesModel::mdlMostrarPedidosByIdUsuario($tablaPedidos, $tablaDetalle, $tablaDatosPedido, $idUsuario);
        //var_dump($respuesta);exit();
        return $respuesta;
    }
    
    public static function ctrImprimirArchivoPostComanda($idPedido) {
        try {
            // Ruta del archivo ESC/POS generado
            $rutaComandaReciente = "/var/www/demopv.comandaperfecta.online/public_html/comandas/comanda_$idPedido.escpos";
    
            if (!file_exists($rutaComandaReciente)) {
                throw new Exception("El archivo ESC/POS no existe: $rutaComandaReciente");
            }
            
            $tipo = "comanda";
            $numCopias = 2;
            //var_dump($rutaComandaReciente, $numCopias, $tipo);exit();
            $generarImpresion = ImpresionesModel::mdlCrearImpresion($rutaComandaReciente, $numCopias, $tipo);
            
    
            return [
                "success" => true,
                "msg" => "Impresión completada correctamente.",
            ];
        } catch (Exception $e) {
            error_log("Error al imprimir comanda completa: " . $e->getMessage());
            return [
                "success" => false,
                "msg" => "Error al imprimir: " . $e->getMessage(),
            ];
        }
    }
    
    
    public static function ctrImprimirArchivoPostComandaReciente($idPedido) {
        try {
            // Ruta del archivo ESC/POS generado
            $filePath = $_SERVER['DOCUMENT_ROOT'] . "/proyectos/sisPlayaDelCarmen/comandas/comandaR_$idPedido.escpos";
    
            if (!file_exists($filePath)) {
                throw new Exception("El archivo ESC/POS no existe: $filePath");
            }
    
            // Conexión a la impresora térmica
            $connector = new WindowsPrintConnector("POS58");
            $printer = new Printer($connector);
    
            // Leer el archivo como flujo binario
            $fileHandle = fopen($filePath, "rb");
            if (!$fileHandle) {
                throw new Exception("No se pudo abrir el archivo: $filePath");
            }
    
            while (!feof($fileHandle)) {
                $chunk = fread($fileHandle, 8192); // Leer en bloques de 8 KB
                $printer->getPrintConnector()->write($chunk);
            }
    
            fclose($fileHandle);
    
            // Finalizar impresión
            
            $printer->close();
    
            return [
                "success" => true,
                "msg" => "Impresión completada correctamente.",
            ];
        } catch (Exception $e) {
            error_log("Error al imprimir comanda reciente: " . $e->getMessage());
            return [
                "success" => false,
                "msg" => "Error al imprimir: " . $e->getMessage(),
            ];
        }
    }
    

       public static function ctrObtenerMesas() {
        return PedidosRecientesModel::mdlObtenerMesas();
    }

    public static function ctrMostrarEstadoMesa() {
        return PedidosRecientesModel::mdlMostrarEstadoMesa();
    }

        public static function ctrAsignarMesa($idPedido, $idMesa, $idMesero) {
        return PedidosRecientesModel::mdlAsignarMesa($idPedido, $idMesa, $idMesero);
    }


    public static function ctrObtenerMeserosHoy() {
        return PedidosRecientesModel::mdlObtenerMeserosHoy();
    }


















    
    
}



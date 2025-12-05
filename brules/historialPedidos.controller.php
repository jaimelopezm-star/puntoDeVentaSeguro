<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/plugins/fpdf186/fpdf.php';
require_once $dirname . '/vendor/autoload.php';
include_once $dirname.'/database/historialPedidos.model.php';



class HistorialPedidosController{

    public static function ctrVaciarPedidosEstatus4() {
        $pedidos = HistorialPedidosModel::mdlObtenerPedidosEstatus4();

        if (!empty($pedidos)) {
            foreach ($pedidos as $pedido) {
                $idPedido = $pedido['idPedido'];
                $respuesta = HistorialPedidosModel::mdlEliminarPedido($idPedido);

                if ($respuesta) {
                    self::eliminarArchivosGenerados($idPedido);
                } else {
                    return array("success" => false);
                }
            }
            return array("success" => true);
        }
        return array("success" => false, "msg" => "No se encontraron pedidos con estatus 4.");
    }

    private static function eliminarArchivosGenerados($idPedido) {
        $carpetas = ["../brulestikets/", "../comandas/"];
        foreach ($carpetas as $carpeta) {
            $archivoTicket = $carpeta . "tiket_" . $idPedido . ".escpos";
            $archivoComanda = $carpeta . "comanda_" . $idPedido . ".escpos";
            $archivoComanda = $carpeta . "comandaR_" . $idPedido . ".escpos";

            if (file_exists($archivoTicket)) unlink($archivoTicket);
            if (file_exists($archivoComanda)) unlink($archivoComanda);
        }
    }

   
}







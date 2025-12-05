<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/historialCajas.model.php';
require_once $dirname . '/vendor/autoload.php';

//use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

use Mike42\Escpos\Printer;
use Mike42\Escpos\PrintConnectors\FilePrintConnector;
use Mike42\Escpos\EscposImage;



class HistorialCajasController{

    
    public static function ctrMostrarHistorialCajas() {
        $tablaHistorialCajas = "historial_cajas";
        

        $respuesta = HistorialCajasModel::mdlMostrarHistorialCajas($tablaHistorialCajas);
        return $respuesta;
    }

    public static function ctrMostrarDetalleHistorialCajas($idHistorialCaja, $fechaApertura, $fechaCierre, $tipoPago = null) {
        $tablaHistorialCajas = "pedido";
        

        $respuesta = HistorialCajasModel::mdlMostrarDetalleHistorialCajas($tablaHistorialCajas, $idHistorialCaja, $fechaApertura, $fechaCierre, $tipoPago);
        return $respuesta;
    }

    public static function ctrEliminarHistorialCaja($idHistorial) {
        $respuesta = HistorialCajasModel::mdlEliminarHistorialCaja("historial_cajas", $idHistorial);

        if ($respuesta) {
            return array("success" => true);
        } else {
            return array("success" => false);
        }
    }

    public static function ctrMostrarGastos($idHistorialCaja, $fechaApertura, $fechaCierre, $idHistorialCajaUsuario) {
        $tablaGastos = "gastos"; // Cambia esto al nombre de la tabla que contiene los gastos
        $respuesta = HistorialCajasModel::mdlMostrarGastos($tablaGastos, $idHistorialCaja, $fechaApertura, $fechaCierre, $idHistorialCajaUsuario);
        return $respuesta;
    }

    public static function ctrVaciarHistorialCaja() {
        $respuesta = HistorialCajasModel::mdlVaciarHistorialCaja("historial_cajas");

        if ($respuesta) {
            return array("success" => true);
        } else {
            return array("success" => false);
        }
    }

   

    
    
}



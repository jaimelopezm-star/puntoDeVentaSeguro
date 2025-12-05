<?php
// archivo: inventario.controller.php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/historialGastos.model.php';

class HistorialGastosController {

    public static function ctrMostrarHistorialGastosPorFiltro($filtro) {
        return HistorialGastosModel::mdlMostrarHistorialGastosPorFiltro($filtro);
    }

    public static function ctrMostrarHistorialGastos() {
        return HistorialGastosModel::mdlMostrarHistorialGastos();
    }

    public static function ctrAgregarGastoH($gastoMonto, $gastoConcepto) {
        $idGasto = HistorialGastosModel::mdlInsertarGastoH($gastoMonto, $gastoConcepto);
        return $idGasto;
    }

    public static function ctrEliminarGasto($idGasto) {
        $respuesta = HistorialGastosModel::mdlEliminarGasto($idGasto);
        if ($respuesta) {
            return array("success" => true);
        } else {
            return array("success" => false);
        }
    }

    public static function ctrVaciarHistorialGastos() {
        $respuesta = HistorialGastosModel::mdlVaciarHistorialGastos();
        if ($respuesta) {
            return array("success" => true);
        } else {
            return array("success" => false);
        }
    }
    

 

    
}
?>
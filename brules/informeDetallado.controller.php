<?php
require_once "../database/informeDetallado.model.php";

class InformeDetalladoController {
    public static function ctrObtenerInformeDetallado($fechaInicio, $fechaFin, $tipoInforme) {
        return InformeDetalladoModel::mdlObtenerInformeDetallado($fechaInicio, $fechaFin, $tipoInforme);
    }
}
?>

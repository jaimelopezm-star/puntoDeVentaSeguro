<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/cuentasPagadas.model.php';

class CuentasPagadasController {

    public static function ctrMostrarCuentasPagadasPorFiltro($estatus, $filtro)
    {
        $tabla = "pedido";
        #var_dump($estatus, $filtro, $tabla);
        $respuesta = CuentasPagadasModel::mdlMostrarCuentasPagadasPorFiltro($estatus, $filtro, $tabla);
        return $respuesta;
    }

}

<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/impresiones.model.php';
class ImpresionesController {

    /*=============================================
    =  OBTENER LISTA DE IMPRESIONES PENDIENTES  =
    =============================================*/
    public static function ctrObtenerPendientes()
    {
        return ImpresionesModel::mdlObtenerPendientes();
    }

    /*=============================================
    =  MARCAR COMO IMPRESO =
    =============================================*/
    public static function ctrMarcarImpreso($idImpresion)
    {
        return ImpresionesModel::mdlMarcarImpreso($idImpresion);
    }

    /*=============================================
    =  CREAR REGISTRO DE IMPRESION  =
    =============================================*/
    public static function ctrCrearImpresion($idPedido, $numCopias)
    {
        return ImpresionesModel::mdlCrearImpresion($idPedido, $numCopias );
    }
}

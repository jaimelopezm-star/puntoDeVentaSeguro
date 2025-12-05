<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/recetario.model.php';

class RecetarioController
{
    public static function ctrGuardarReceta($platillo, $insumos, $cantidades, $unidades)
    {
        return RecetarioModel::mdlGuardarReceta($platillo, $insumos, $cantidades, $unidades);
    }

    public static function ctrObtenerInsumos()
    {
        return RecetarioModel::mdlObtenerInsumos();
    }

    public static function ctrObtenerRecetas()
    {
        return RecetarioModel::mdlObtenerRecetas();
    }

    public static function ctrEliminarReceta($id)
    {
        return RecetarioModel::mdlEliminarReceta($id);
    }

    public static function ctrObtenerReceta($idPlatillo)
    {
        return RecetarioModel::mdlObtenerReceta($idPlatillo);
    }

    public static function ctrActualizarReceta($id, $platillo, $insumos, $cantidades, $unidades)
    {
        return RecetarioModel::mdlActualizarReceta($id, $platillo, $insumos, $cantidades, $unidades);
    }

    public static function ctrObtenerUnidades()
    {
        return RecetarioModel::mdlObtenerUnidades();
    }

    public static function ctrBuscarPlatillos($search)
    {
        return RecetarioModel::mdlBuscarPlatillos($search);
    }

    public static function ctrObtenerUnidadesCompatibles($insumoId)
    {
        return RecetarioModel::mdlObtenerUnidadesCompatibles($insumoId);
    }

    // obtener receta by id platillo
    public static function ctrObtenerRecetaByIdPlatillo($idPlatillo)
    {
        return RecetarioModel::mdlObtenerRecetaByIdPlatillo($idPlatillo);
    }   
}

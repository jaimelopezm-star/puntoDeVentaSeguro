<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/gastos.model.php';
class GastosController
{
    // Función para obtener los gastos según el filtro
    public static function ctrMostrarGastosPorFiltro($filtro)
    {
        // Llamar al modelo para obtener los gastos
        $tabla = "gastos";  // Nombre de la tabla de gastos
        $respuesta = GastosModel::mdlMostrarGastosPorFiltro($filtro, $tabla);

        return $respuesta;
    }
}
?>

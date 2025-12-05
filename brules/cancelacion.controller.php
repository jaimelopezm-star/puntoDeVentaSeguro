<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/cancelacion.model.php';
include_once $dirname.'/database/mesa.model.php';
include_once $dirname.'/brules/recetario.controller.php';
include_once $dirname.'/brules/mesa.controller.php';
include_once $dirname.'/brules/inventario.controller.php';





class CancelacionController{

    public static function ctrGetCancellationDetails()
    {
        $cancelaciones = CancelacionModel::mdlGetCancellationDetails();
        return $cancelaciones;
    }

    public static function ctrAprobarCancelacion($data)
    {
        $tabla = "detalle_pedidos";
        $respuesta = CancelacionModel::mdlAprobarCancelacion($tabla, $data);

        if ($respuesta['success']) {
            // Obtener el detalle del pedido
            $detallePedido = MesaModel::mdlObtenerDetallePedido($data["idDetallePedidos"]);
            if (!$detallePedido) {
                return ['success' => false, 'msg' => 'Error al obtener el detalle del pedido'];
            }

            $idPlatillo = $detallePedido["idPlatillo"];
            $cantidadPlatillo = $detallePedido["cantidad"];

            // Primero verificar si existe en inventario directo
            $inventarioDirecto = InventarioController::ctrObtenerProductoInventarioDirecto($idPlatillo);
            if ($inventarioDirecto) {
                // Si existe en inventario directo, devolver la cantidad
                $cantidadActual = floatval($inventarioDirecto["cantidad"]);
                $cantidadNueva = $cantidadActual + $cantidadPlatillo;
                
                $actualizacionDirecta = InventarioController::ctrActualizarInventario($inventarioDirecto["idinventario"], $cantidadNueva);
                if (!$actualizacionDirecta) {
                    return ['success' => false, 'msg' => 'Error al actualizar el inventario directo del producto'];
                }
            }

            // Verificar si tiene receta y devolver ingredientes
            $receta = RecetarioController::ctrObtenerRecetaByIdPlatillo($idPlatillo);
            if ($receta["success"]) {
                // Devolver inventario basado en la receta
                foreach ($receta["data"]["insumos"] as $insumo) {
                    $cantidadDevolver = MesaController::convertirUnidad($insumo["cantidad"], $insumo["unidadAbreviatura"]) * $cantidadPlatillo;
                    $inventario = InventarioController::ctrObtenerProductoInventario($insumo["id"]);
                    if (!$inventario) {
                        return ['success' => false, 'msg' => 'Error al obtener el inventario del insumo: ' . $insumo["nombre"]];
                    }
                    $cantidadInventario = MesaController::convertirUnidad($inventario["cantidad"], $inventario["abreviatura_unidad"]);
                    $cantidadFinal = $cantidadInventario + $cantidadDevolver;
                    // Convertir la cantidad final de vuelta a la unidad original
                    $cantidadFinalOriginal = MesaController::convertirUnidadInversa($cantidadFinal, $inventario["abreviatura_unidad"]);
                    $actualizacion = InventarioController::ctrActualizarInventario($insumo["id"], $cantidadFinalOriginal);
                    if (!$actualizacion) {
                        return ['success' => false, 'msg' => 'Error al actualizar el inventario del insumo: ' . $insumo["nombre"]];
                    }
                }
            }

            // Si no se encontró ni en inventario directo ni en receta, registrar advertencia
            if (!$inventarioDirecto && !$receta["success"]) {
                error_log("Advertencia: El platillo " . $idPlatillo . " no tiene ni inventario directo ni receta asociada");
            }

            return ['success' => true];
        } else {
            return ['success' => false, 'msg' => 'Error al aprobar la cancelación'];
        }
    }

public static function ctrRechazarCancelacion($data)
{
    $tabla = "detalle_pedidos";
    $respuesta = CancelacionModel::mdlRechazarCancelacion($tabla, $data);
    return $respuesta;
}

    
    


    
}




<?php
// archivo: inventario.controller.php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/inventario.model.php';

class InventarioController {
    public static function ctrAgregarProductoInventario($datos) {
        return InventarioModel::mdlAgregarProductoInventario($datos);
    }

    public static function ctrSumarProductoInventario($idInventario, $cantidad, $idUsuario) {
        $respuesta = InventarioModel::mdlSumarProductoInventario($idInventario, $cantidad, $idUsuario);
        
        if ($respuesta['success']) {
            // Si se suma exitosamente, registramos el movimiento en el historial
            $datosHistorial = [
                "movimiento" => "Suma",
                "cantidad" => $cantidad,
                "motivo" => "Ingreso de inventario",
                "comentario" => "Suma de productos",
                "idUsuario" => $idUsuario,
                "idProducto" => $idInventario

            ];
            InventarioModel::mdlRegistrarHistorialInventario($datosHistorial);
        }
        
        return $respuesta;
    }
    
    public static function ctrRestarProductoInventario($idInventario, $cantidad, $idUsuario, $motivo, $comentario) {
        $respuesta = InventarioModel::mdlRestarProductoInventario($idInventario, $cantidad);
    
        if ($respuesta['success']) {
            // Si se resta exitosamente, registramos el movimiento en el historial
            $datosHistorial = [
                "movimiento" => "Resta",
                "cantidad" => $cantidad,
                "motivo" => $motivo,
                "comentario" => $comentario,
                "idUsuario" => $idUsuario,
                "idProducto" => $idInventario
            ];
            InventarioModel::mdlRegistrarHistorialInventario($datosHistorial);
        }
    
        return $respuesta;
    }
    
    public static function ctrMostrarInventario() {
        return InventarioModel::mdlMostrarInventario();
    }
    

    public static function ctrVerHistorialInventario($idInventario) {
        return InventarioModel::mdlVerHistorialInventario($idInventario);
    }

    public static function ctrEditarProductoInventario($datos) {
        return InventarioModel::mdlEditarProductoInventario($datos);
    }

    public static function ctrObtenerProductoInventario($idProducto) {
        return InventarioModel::mdlObtenerProductoInventario($idProducto);
    }

    public static function ctrObtenerProductoInventarioDirecto($nombreProducto) {
        return InventarioModel::mdlObtenerProductoInventarioDirecto($nombreProducto);
    }

    public static function ctrEliminarProductoInventario($idProducto) {
        return InventarioModel::mdlEliminarProductoInventario($idProducto);
    }
    
    public static function ctrReducirInventario($idInsumo, $cantidadReducir) {
        return InventarioModel::mdlReducirInventario($idInsumo, $cantidadReducir);
    }

    public static function ctrActualizarInventario($idInsumo, $cantidadFinal) {
        return InventarioModel::mdlActualizarInventario($idInsumo, $cantidadFinal);
    }
}
?>
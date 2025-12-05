<?php

require_once "conexion.php";


class HistorialPedidosModel
{
    public static function mdlObtenerPedidosEstatus4() {
        $stmt = Conexion::conectar()->prepare("SELECT idPedido FROM pedido WHERE estatus = 4");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function mdlEliminarPedido($idPedido) {
        $conexion = Conexion::conectar();

        try {
            $conexion->beginTransaction();

            $stmtDetalle = $conexion->prepare("DELETE FROM detalle_pedidos WHERE idPedido = :idPedido");
            $stmtDetalle->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
            $stmtDetalle->execute();

            $stmtDatos = $conexion->prepare("DELETE FROM datos_pedido WHERE idPedido = :idPedido");
            $stmtDatos->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
            $stmtDatos->execute();

            $stmtPedido = $conexion->prepare("DELETE FROM pedido WHERE idPedido = :idPedido");
            $stmtPedido->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
            $stmtPedido->execute();

            $conexion->commit();
            return true;
            
        } catch (Exception $e) {
            $conexion->rollBack();
            return false;
        }
    }


    
}
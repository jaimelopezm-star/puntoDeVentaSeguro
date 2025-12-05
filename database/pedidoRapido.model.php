<?php
require_once "conexion.php";

class PedidosRapidoModel {
    public static function mdlConfirmarPlatilloPedRapido($tabla, $datos) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET estatus = 2, idDatos_pedido = :pedidoId , impreso = 0 
            WHERE idDetallePedidos = :idDetallePedidos"
        );
        $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_INT);
        $stmt->bindParam(":pedidoId", $datos["pedidoId"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            //return ['success' => true];
            return ['success' => true, 'idPedido' => $datos["idPedido"]];
        } else {
            return ['success' => false];
        }
    }

        // Nueva función para obtener los detalles del pedido
    public static function mdlObtenerDetallesPedidoRapido($idPedido) {
        $db = Conexion::conectar();
        $stmt = $db->prepare("  SELECT A.*, B.*, A.estatus as EstatusPlatillo 
                                FROM detalle_pedidos as A
                                LEFT JOIN platillos B ON A.idPlatillo= B.idplatillos
                             WHERE idPedido = :idPedido AND A.estatus = 2");
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // // Nueva función para obtener los detalles del pedido
    // public static function mdlObtenerDetallesPedido($idPedido) {
    //     $db = Conexion::conectar();
    //     $stmt = $db->prepare("  SELECT A.*, B.*, A.estatus as EstatusPlatillo 
    //                             FROM detalle_pedidos as A
    //                             LEFT JOIN platillos B ON A.idPlatillo= B.idplatillos
    //                          WHERE idPedido = :idPedido AND A.estatus = 1");
    //     $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
    //     $stmt->execute();
    //     return $stmt->fetchAll();
    // }


     public static function mdlEditarPedidoEstatus1Rapido($tabla, $datos)
    { 
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            
        //$stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET estatus = 2 
             WHERE idPedido  =:idPedido"
        );
        $stmt->bindParam(":idPedido", $datos["idPedido"], PDO::PARAM_STR);

       # var_dump($stmt->execute());exit();
        if ($stmt->execute()) {   
            return ['success' => true];
        } else {
            return ['success' => false];
        }

        $stmt = null;
    }

        public static function mdlActualizarPedidoRapido($tabla, $datos) {
        try {
            #var_dump($datos);
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                "UPDATE $tabla 
                 SET nombre = :nombre
                 WHERE idDatos_pedido = :idPedido AND idPedido = :idPedidoRaiz"
            );
    
            // Vincular los parámetros
            $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
            $stmt->bindParam(":idPedido", $datos["idPedido"], PDO::PARAM_INT);
            $stmt->bindParam(":idPedidoRaiz", $datos["idPedidoRaiz"], PDO::PARAM_INT);
    
            // Ejecutar la consulta
            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Pedido actualizado correctamente'];
            } else {
                return ['success' => false, 'message' => 'Error al actualizar el pedido'];
            }
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    
        $stmt = null; // Cerrar conexión
    }

}

?>

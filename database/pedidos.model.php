<?php
require_once "conexion.php";

class PedidosModel {
    public static function mdlGuardarPedido($tabla, $datos) {
        //var_dump($tabla, $datos);exit();
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "INSERT INTO $tabla (nombre, telefono, tipoEntrega, direccion, horaEntrega, idPedido)
             VALUES (:nombre, :telefono, :tipoEntrega, :direccion, :horaEntrega, :idPedido)"
        );
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":telefono", $datos["telefono"], PDO::PARAM_STR);
        $stmt->bindParam(":tipoEntrega", $datos["tipoEntrega"], PDO::PARAM_STR);
        $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
        $stmt->bindParam(":horaEntrega", $datos["horaEntrega"], PDO::PARAM_STR);
        $stmt->bindParam(":idPedido", $datos["idPedido"], PDO::PARAM_STR);
    
        if ($stmt->execute()) {
            return ['success' => true, 'pedidoId' => $db->lastInsertId()];
        } else {
            return ['success' => false];
        }
    }

    public static function mdlObtenerPedido($tabla, $idPedido) {
        $db = Conexion::conectar();
        // $stmt = $db->prepare("SELECT * FROM $tabla WHERE idDatos_pedido = :idPedido");
        $stmt = $db->prepare("SELECT A.*,B.*, A.idPedido as idPedidoF
                            FROM $tabla AS A
                            LEFT JOIN detalle_pedidos B ON A.idDatos_pedido = B.idDatos_pedido
                            WHERE A.idDatos_pedido = :idPedido;");
        
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            return null;
        }
    }
    
    public static function mdlActualizarPlatillos($tabla, $idPedido, $idDatosPedido, $ids) {
        $db = Conexion::conectar();
    
        // Crear la parte de la consulta con los IDs como placeholders
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
    
        $query = "
            UPDATE $tabla 
            SET idPedido = ?, idDatos_pedido = ?
            WHERE idDetallePedidos IN ($placeholders)
        ";
    
        $stmt = $db->prepare($query);
    
        // Asociar los valores para idPedido, idDatos_pedido y los IDs dinámicos
        $params = array_merge([$idPedido, $idDatosPedido], $ids);
    
        if ($stmt->execute($params)) {
            return ['success' => true];
        } else {
            return ['success' => false];
        }
    }
    
    

    public static function mdlConfirmarPlatillo($tabla, $datos) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET estatus = 1, idPedido = :pedidoId
            WHERE idDetallePedidos = :idDetallePedidos"
        );
        $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_INT);
        $stmt->bindParam(":pedidoId", $datos["pedidoId"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false];
        }
    }

    public static function mdlObtenerPedidosConfirmados($tabla) {
        $db = Conexion::conectar();
        $stmt = $db->prepare("SELECT * FROM $tabla WHERE estatus = 1");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function mdlConfirmarPlatilloPed($tabla, $datos) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET estatus = 1, idDatos_pedido = :pedidoId , impreso = 0 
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

    public static function mdlAgregarDetallePedidoP($tabla, $datos)
{
    $db = Conexion::conectar();
    $stmt = $db->prepare(
        "INSERT INTO $tabla (idPedido, idPlatillo, cantidad, comentarioPlatillo, estatus, precioPlatillo, idDatos_pedido, idUsuario, unidadMedida) 
         VALUES (:idPedido, :idPlatillo, :cantidad, :comentarios, 0, :precioPlatillo, :idDatos_pedido, :idUsuario, :unidadMedida)"
    );

    $stmt->bindParam(":idPedido", $datos["idPedido"], PDO::PARAM_STR);
    $stmt->bindParam(":idPlatillo", $datos["idPlatillo"], PDO::PARAM_STR);
    $stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_STR);
    $stmt->bindParam(":comentarios", $datos["comentarios"], PDO::PARAM_STR);
    $stmt->bindParam(":precioPlatillo", $datos["precioPlatillo"], PDO::PARAM_STR);
    $stmt->bindParam(":idDatos_pedido", $datos["idDatos_pedido"], PDO::PARAM_STR);
    $stmt->bindParam(":idUsuario", $datos["idUsuario"], PDO::PARAM_STR);
    $stmt->bindParam(":unidadMedida", $datos["unidadMedida"], PDO::PARAM_STR);

    if ($stmt->execute()) {
        $id = $db->lastInsertId();
        return ['success' => true, 'idDetallePedido' => $id];
    } else {
        return ['success' => false];
    }
}

    public static function mdlMostrarPlatillosConfirmadosByIdDatosPed($tabla, $idDatos_pedido, $idPedidoRaiz, $idUsuario)
    {
        //var_dump($valor);exit();
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "SELECT A.*,B.*,C.*, B.estatus as estatusPlatillo
            FROM $tabla AS A
            LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
            LEFT JOIN platillos C ON B.idPlatillo= C.idplatillos
            WHERE A.idMesa = 0 AND  B.estatus IN (1,3,4) and A.idPedido= :idPedido and B.idDatos_pedido= :idDatos_pedido"
        );
        $stmt->bindParam(":idDatos_pedido", $idDatos_pedido, PDO::PARAM_INT);
        $stmt->bindParam(":idPedido", $idPedidoRaiz, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return $stmt->fetchAll();
        } else {
            return $stmt->fetchAll();
        }
    }

    public static function mdlMostrarPlatillosPedidosConIdRaizIdDetallePedi($tabla, $estatus, $valor, $idUsuario, $idPedido, $idPedidoRaiz)
    {
        #var_dump($tabla, $estatus, $valor, $idUsuario, $idPedido, $idPedidoRaiz);
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                    "SELECT A.*,B.*,C.*
                    FROM $tabla AS A
                    LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
                    LEFT JOIN platillos C ON B.idPlatillo= C.idplatillos
                    WHERE A.idMesa = :idMesa AND  B.estatus = $estatus   and B.idPedido = $idPedidoRaiz and B.idDatos_pedido=$idPedido"

                    /*este lo quiete        AND A.estatus = $estatus */
                    // ese lo quite AND A.idUsuario= :idUsuario 
            );
            $stmt->bindParam(":idMesa", $valor, PDO::PARAM_INT);
            // $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
           
            
            if ($stmt->execute()) {
                return $stmt->fetchAll();
            } else {
                return $stmt->fetchAll();
            }

    }


    public static function mdlActualizarPedido($tabla, $datos) {
        try {
            #var_dump($datos);
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                "UPDATE $tabla 
                 SET nombre = :nombre, telefono = :telefono, tipoEntrega = :tipoEntrega, direccion = :direccion, horaEntrega = :horaEntrega
                 WHERE idDatos_pedido = :idPedido AND idPedido = :idPedidoRaiz"
            );
    
            // Vincular los parámetros
            $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
            $stmt->bindParam(":telefono", $datos["telefono"], PDO::PARAM_STR);
            $stmt->bindParam(":tipoEntrega", $datos["tipoEntrega"], PDO::PARAM_STR);
            $stmt->bindParam(":direccion", $datos["direccion"], PDO::PARAM_STR);
            $stmt->bindParam(":horaEntrega", $datos["horaEntrega"], PDO::PARAM_STR);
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

    public static function mdlConfirmarPlatilloImpreso($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET impreso = 1 
            WHERE idDetallePedidos = :idDetallePedidos"
        );
        $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_STR);

        if ($stmt->execute()) {
            // Devolver el éxito junto con el idPedido
            return ['success' => true, 'idPedido' => $datos["idPedido"]];
        } else {
            return ['success' => false];
        }

        $stmt = null;
    }

    public static function mdlObtenerDetallePorId($idDetalle) {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM detalle_pedidos WHERE idDetallePedidos = :id");
        $stmt->bindParam(":id", $idDetalle, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public static function mdlActualizarCantidad($idDetalle, $nuevaCantidad) {
        $stmt = Conexion::conectar()->prepare("UPDATE detalle_pedidos SET cantidad = :cantidad WHERE idDetallePedidos = :id");
        $stmt->bindParam(":cantidad", $nuevaCantidad, PDO::PARAM_STR);
        $stmt->bindParam(":id", $idDetalle, PDO::PARAM_INT);
        return $stmt->execute();
        
    }
    

    public static function mdlActualizarComentario($idDetalle, $comentario) {
        $stmt = Conexion::conectar()->prepare("UPDATE detalle_pedidos SET comentarioPlatillo = :comentario WHERE idDetallePedidos = :id");
        $stmt->bindParam(":comentario", $comentario, PDO::PARAM_STR);
        $stmt->bindParam(":id", $idDetalle, PDO::PARAM_INT);
    
        return $stmt->execute();
    }
    

    public static function mdlActualizarCantidadYPrecio($idDetalle, $nuevaCantidad, $nuevoPrecioT) {
    $stmt = Conexion::conectar()->prepare(
        "UPDATE detalle_pedidos 
        SET cantidad = :cantidad, 
            precioT = :precioT 
        WHERE idDetallePedidos = :id"
    );
    
    $stmt->bindParam(":cantidad", $nuevaCantidad, PDO::PARAM_STR);
    $stmt->bindParam(":precioT", $nuevoPrecioT, PDO::PARAM_STR);
    $stmt->bindParam(":id", $idDetalle, PDO::PARAM_INT);
    
    return $stmt->execute();
}



    
}
?>

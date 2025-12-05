<?php

require_once "conexion.php";


class PedidosRecientesModel
{
   
    public static function mdlMostrarPedidosRecientesM($tablaPedidos, $tablaDetalle, $estatus, $tablaDatosPedido) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
                    "SELECT P.idPedido, P.idMesa, P.tiempoEspera, P.precio_total, U.nombreUsuario, DP.nombre, P.idPedido as IdPedidoF, DP.idDatos_pedido, DP.horaEntrega, DP.tipoEntrega
             FROM $tablaPedidos P
             LEFT JOIN usuarios U ON P.idUsuario = U.idUsuario
             LEFT JOIN $tablaDatosPedido DP ON P.idPedido = DP.idPedido
             WHERE P.estatus = :estatus
               AND EXISTS (
                    SELECT 1 
                    FROM $tablaDetalle D
                    WHERE D.idPedido = P.idPedido AND D.estatus = :estatusDetalle 
               )
               AND (
                    P.idMesa != 0 -- Pedidos con mesa asignada
                    OR (P.idMesa = 0) 
               )
"
                );

   
    
        $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
        $stmt->bindParam(":estatusDetalle", $estatus, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return [];
        }
    
        $stmt = null;
    }


    public static function mdlMostrarPlatillosPedidosRecientes($tablaPedidos, $tablaDetalle, $estatus, $tablaDatosPedido) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
                    "SELECT 
    P.idPedido, 
    P.idMesa, 
    P.tiempoEspera, 
    P.precio_total, 
    U.nombreUsuario, 
    DP.nombre AS nombreDatoPedido, 
    DP.horaEntrega,
    GROUP_CONCAT(Platillos.nombrePlatillo SEPARATOR ', ') AS platillos,
    GROUP_CONCAT(D.cantidad SEPARATOR ', ') AS cantidades,
    GROUP_CONCAT(D.precioPlatillo SEPARATOR ', ') AS precios
FROM 
    pedido P
LEFT JOIN 
    usuarios U 
    ON P.idUsuario = U.idUsuario
LEFT JOIN 
    datos_pedido DP 
    ON P.idPedido = DP.idPedido
LEFT JOIN 
    detalle_pedidos D 
    ON P.idPedido = D.idPedido
LEFT JOIN 
    platillos Platillos 
    ON D.idPlatillo = Platillos.idplatillos
WHERE 
    P.estatus = :estatus 
    AND D.estatus = :estatusDetalle 
    AND (
        P.idMesa != 0
        OR (P.idMesa = 0 AND DATE(DP.horaEntrega) = CURDATE())
    )
GROUP BY 
    P.idPedido, P.idMesa, P.tiempoEspera, P.precio_total, U.nombreUsuario, DP.nombre, DP.horaEntrega
ORDER BY 
    P.idPedido;
"
                );

   
    
        $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
        $stmt->bindParam(":estatusDetalle", $estatus, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return [];
        }
    
        $stmt = null;
    }

    public static function mdlMostrarPedidosRecientesM2($tablaPedidos, $tablaDetalle, $estatus, $tablaDatosPedido) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "SELECT P.idPedido, P.idMesa, P.tiempoEspera, P.precio_total, U.nombreUsuario, DP.nombre, P.idPedido as IdPedidoF, DP.idDatos_pedido, DP.horaEntrega
             FROM $tablaPedidos P
             LEFT JOIN usuarios U ON P.idUsuario = U.idUsuario
             LEFT JOIN $tablaDatosPedido DP ON P.idPedido = DP.idPedido
             WHERE P.estatus = :estatus
               AND P.idMesa = 0 -- Solo pedidos sin mesa
               AND DATE(DP.horaEntrega) >= CURDATE() + INTERVAL 1 DAY -- horaEntrega a partir del día siguiente en adelante
               AND EXISTS (
                    SELECT 1 
                    FROM $tablaDetalle D
                    WHERE D.idPedido = P.idPedido AND D.estatus = :estatusDetalle 
               )"
        );
    
        $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
        $stmt->bindParam(":estatusDetalle", $estatus, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return [];
        }
    
        $stmt = null;
    }
    
    
    
    
    
    public static function mdlMostrarPedidos($tablaPedidos, $tablaDetalle, $tablaDatosPedido, $estatus) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "SELECT P.idPedido, P.precio_total, U.nombreUsuario, DP.nombre, DP.direccion, P.idDatos_pedido
            FROM $tablaPedidos P
            LEFT JOIN usuarios U ON P.idUsuario = U.idUsuario
            LEFT JOIN $tablaDatosPedido DP ON P.idDatos_pedido = DP.idDatos_pedido
            WHERE P.estatus = :estatus AND P.idMesa = 0 AND P.idDatos_pedido > 0 AND EXISTS (
                SELECT 1 
                FROM $tablaDetalle D
                WHERE D.idPedido = P.idPedido AND D.estatus = :estatusDetalle
            )"
        );
    
        $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
        $stmt->bindParam(":estatusDetalle", $estatus, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return [];
        }
    
        $stmt = null;
    }
    

    public static function mdlActualizarEstatusImpresion($tabla, $datos) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET impreso = 1 WHERE idPedido = :idPedido AND impreso = 0"
        );
        $stmt->bindParam(":idPedido", $datos["idPedido"], PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    
        $stmt->close();
        $stmt = null;
    }
    
    public static function mdlMostrarPedidosByIdUsuario($tablaPedidos, $tablaDetalle, $tablaDatosPedido, $idUsuario) {
        $db = Conexion::conectar();
        
        // Crear la consulta para obtener pedidos de un usuario específico con estatus 1, 2, 3
        $stmt = $db->prepare(
            /*"SELECT P.*, U.nombreUsuario, DP.*, P.idPedido as IdPedidoF
            FROM $tablaPedidos P
            LEFT JOIN usuarios U ON P.idUsuario = U.idUsuario
            LEFT JOIN $tablaDatosPedido DP ON P.idDatos_pedido = DP.idDatos_pedido
            WHERE P.estatus IN (1, 2, 3) AND P.idUsuario = :idUsuario"*/

            "SELECT P.*, U.nombreUsuario, DP.*, P.idPedido as IdPedidoF, DP.idDatos_pedido as ID_DATOS_PEDIDO
            FROM pedido P
            LEFT JOIN usuarios U ON P.idUsuario = U.idUsuario
            LEFT JOIN datos_pedido DP ON P.idPedido = DP.idPedido
            WHERE P.estatus IN (0, 1) AND P.idUsuario = :idUsuario"
        );
    
        // Asociar parámetro idUsuario
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return [];
        }
    
        $stmt = null;
    }
    


    public static function mdlObtenerMesas() {
        $stmt = Conexion::conectar()->prepare(
            "SELECT numMesa FROM mesas"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function mdlMostrarEstadoMesa() {
        $stmt = Conexion::conectar()->prepare(
            "SELECT A.idMesa, A.estatus, A.idUsuario, B.nombreUsuario 
             FROM pedido AS A
             LEFT JOIN usuarios B ON A.idUsuario = B.idUsuario
             INNER JOIN mesas C ON A.idMesa = C.numMesa
             WHERE A.estatus IN (1, 2, 3)"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

public static function mdlObtenerMeserosHoy() {
        try {
            $stmt = Conexion::conectar()->prepare(
                "SELECT idUsuario, nombreUsuario 
                 FROM usuarios 
                 WHERE idRol = 3 
                   AND DATE(ultimoLogin) = CURDATE()"
            );
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en mdlObtenerMeserosHoy: " . $e->getMessage());
            return [];
        }
    }

    public static function mdlAsignarMesa($idPedido, $idMesa, $idMesero) {
        try {
            $db = Conexion::conectar();
    
            // Actualizar el pedido con la mesa y el mesero
            $stmt = $db->prepare(
                "UPDATE pedido 
                 SET idMesa = :idMesa, idUsuario = :idMesero 
                 WHERE idPedido = :idPedido"
            );
    
            $stmt->bindParam(":idMesa", $idMesa, PDO::PARAM_STR);
            $stmt->bindParam(":idMesero", $idMesero, PDO::PARAM_STR);
            $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_STR);
    
            if ($stmt->execute()) {
                return ["success" => true, "msg" => "Mesa y mesero asignados correctamente."];
            } else {
                return ["success" => false, "msg" => "Error al asignar la mesa y el mesero."];
            }
        } catch (PDOException $e) {
            error_log("Error en mdlAsignarMesa: " . $e->getMessage());
            return ["success" => false, "msg" => "Error en el servidor."];
        }
    }
    
    
    


    
}
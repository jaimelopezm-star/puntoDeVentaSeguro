<?php

require_once "conexion.php";


class HistorialCajasModel
{
   
    public static function mdlMostrarHistorialCajas($tabla) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "SELECT A.*, U.nombreUsuario 
             FROM $tabla as A
             LEFT JOIN usuarios U ON A.historial_idUsuario = U.idUsuario
         "
        );
    
      
    
        if ($stmt->execute()) {
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            return [];
        }
    
        $stmt = null;
    }
    
    public static function mdlMostrarDetalleHistorialCajas($tabla, $idHistorialCaja, $fechaApertura, $fechaCierre, $tipoPago = null) {
        $db = Conexion::conectar();
        $sql = "SELECT A.*, B.nombreUsuario, DP.nombre
                FROM $tabla AS A
                LEFT JOIN usuarios B ON A.idUsuario = B.idUsuario
                LEFT JOIN datos_pedido DP ON DP.idPedido = A.idPedido
                WHERE A.estatus = 4
                AND A.fecha_pago BETWEEN :fechaApertura AND :fechaCierre";
        
        if ($tipoPago !== null) {
            $sql .= " AND A.tipoPago = :tipoPago";
        }

        $stmt = $db->prepare($sql);
        $stmt->bindParam(":fechaApertura", $fechaApertura, PDO::PARAM_STR);
        $stmt->bindParam(":fechaCierre", $fechaCierre, PDO::PARAM_STR);
        
        if ($tipoPago !== null) {
            $stmt->bindParam(":tipoPago", $tipoPago, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }
    

    public static function mdlEliminarHistorialCaja($tabla, $idHistorial) {
        try {
            $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE idhistorial_cajas = :idHistorial");
            $stmt->bindParam(":idHistorial", $idHistorial, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return true;
            } else {
                return false;
            }

            $stmt->close();
            $stmt = null;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function mdlMostrarGastos($tabla, $idHistorialCaja, $fechaApertura, $fechaCierre, $idHistorialCajaUsuario) {
        $db = Conexion::conectar();
    
        // Consulta SQL para obtener los gastos
        $stmt = $db->prepare(
            "SELECT A.fecha, A.gastos_concepto, A.gastos_monto, B.nombreUsuario
             FROM $tabla AS A
             LEFT JOIN usuarios B ON A.idUsuarioCaja = B.idUsuario
             WHERE A.fecha BETWEEN :fechaApertura AND :fechaCierre and A.idUsuarioCaja = :idHistorialCajaUsuario
             "
        );
    
        // Vincular los parámetros
        $stmt->bindParam(":fechaApertura", $fechaApertura, PDO::PARAM_STR);
        $stmt->bindParam(":fechaCierre", $fechaCierre, PDO::PARAM_STR);
        $stmt->bindParam(":idHistorialCajaUsuario", $idHistorialCajaUsuario, PDO::PARAM_INT);
    
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function mdlVaciarHistorialCaja($tabla) {
        try {
            $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla");
            if ($stmt->execute()) {
                return true;
            } else {
                return false;
            }
            $stmt->close();
            $stmt = null;
        } catch (Exception $e) {
            return false;
        }
    }
    

    
}
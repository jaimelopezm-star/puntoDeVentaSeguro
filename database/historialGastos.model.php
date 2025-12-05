<?php
require_once "conexion.php"; // Asegúrate de incluir el archivo de conexión

class HistorialGastosModel {

    public static function mdlMostrarHistorialGastosPorFiltro($filtro) {
        $db = Conexion::conectar();
        $query = "SELECT * FROM gastos WHERE 1";  // Aquí depende de la estructura de tu tabla

        // Filtrado por el parámetro que se pasa
        switch ($filtro) {
            case 'semana':
                $query .= " AND YEARWEEK(fecha, 1) = YEARWEEK(CURDATE(), 1)";
                break;
            case 'mes':
                $query .= " AND YEAR(fecha) = YEAR(CURDATE())";
                break;
            case 'dia':
            default:
                $query .= " AND DATE(fecha) = CURDATE()";
                break;
        }

        $stmt = $db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // historialgastos
    public static function mdlMostrarHistorialGastos() {
        $db = Conexion::conectar();
        $stmt = $db->prepare("SELECT * FROM gastos");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function mdlAgregarGasto($descripcion, $monto, $fecha) {
        $db = Conexion::conectar();
        $query = "INSERT INTO gastos (descripcion, monto, fecha_gasto) VALUES (:descripcion, :monto, :fecha)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':monto', $monto);
        $stmt->bindParam(':fecha', $fecha);
        return $stmt->execute();
    }

    public static function mdlEliminarGasto($idGasto) {
        try {
        $db = Conexion::conectar();
        $query = "DELETE FROM gastos WHERE idGastos = :idGasto";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':idGasto', $idGasto);
        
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

    public static function mdlInsertarGastoH($gastoMonto, $gastoConcepto) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "INSERT INTO gastos (gastos_monto, gastos_concepto, fecha) 
             VALUES (:gastoMonto, :gastoConcepto, NOW())"
        );
        $stmt->bindParam(":gastoMonto", $gastoMonto, PDO::PARAM_STR);
        $stmt->bindParam(":gastoConcepto", $gastoConcepto, PDO::PARAM_STR);
    
        if ($stmt->execute()) {
            return [
                'success' => true,
                'idGasto' => $db->lastInsertId() // Retorna el ID del gasto recién insertado
            ];
        } else {
            return false;
        }
    }

    public static function mdlVaciarHistorialGastos() {
        try {
            $db = Conexion::conectar();
            $stmt = $db->prepare("DELETE FROM gastos");
            if ($stmt->execute()) {
                return true;
            } else {
                return false;
            }
        } catch (Exception $e) {
            return false;
        }
    }
    
}




?>

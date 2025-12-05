<?php

require_once "conexion.php"; // tu archivo que retorna la conexión PDO

class ImpresionesModel {

    /*=============================================
    =  OBTENER IMPRESIONES PENDIENTES =
    =============================================*/
    public static function mdlObtenerPendientes()
    {
        try {
            $stmt = Conexion::conectar()->prepare("
                SELECT * 
                FROM impresiones
                WHERE estadoImpresion = 0
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    /*=============================================
    =  MARCAR IMPRESION COMO IMPRESA =
    =============================================*/
    public static function mdlMarcarImpreso($idImpresion)
    {
        try {
            $stmt = Conexion::conectar()->prepare("
                UPDATE impresiones
                SET estadoImpresion = 1
                WHERE id = :id
            ");
            $stmt->bindParam(":id", $idImpresion, PDO::PARAM_INT);
            return $stmt->execute(); // true o false
        } catch (Exception $e) {
            return false;
        }
    }

    /*=============================================
    =  CREAR REGISTRO DE IMPRESION =
    =============================================*/
    public static function mdlCrearImpresion($rutaComandaReciente, $numCopias, $tipo, $ubicacion = null)
    {
        try {
	// Asegurar que la ruta es un string (no un array)
        $rutaStr = is_array($rutaComandaReciente) ? reset($rutaComandaReciente) : $rutaComandaReciente;
	
            $stmt = Conexion::conectar()->prepare("
                INSERT INTO impresiones (rutaComandaReciente, numCopias, estadoImpresion, tipo, ubicacion)
                VALUES (:rutaComandaReciente, :numCopias, 0, :tipo, :ubicacion)
            ");
            $stmt->bindParam(":rutaComandaReciente", $rutaComandaReciente, PDO::PARAM_STR);
            $stmt->bindParam(":numCopias", $numCopias, PDO::PARAM_STR);
            $stmt->bindParam(":tipo", $tipo, PDO::PARAM_STR);
	    $stmt->bindParam(":ubicacion", $ubicacion, PDO::PARAM_STR);
	    
            $stmt->execute();
            return true;
        } catch (Exception $e) {
	    echo "Error: " . $e->getMessage(); // Muestra el mensaje de error
            return false;
        }
    }
}

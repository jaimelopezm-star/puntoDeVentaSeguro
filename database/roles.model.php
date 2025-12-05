<?php

require_once "conexion.php";

class rolesModel
{
    public static function mdlCrear($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "INSERT INTO $tabla (unidad, activo) 
            VALUES (:unidad, :activo)"
        );
        $activo = 1;
        $stmt->bindParam(":unidad", $datos["unidad"], PDO::PARAM_STR);
        $stmt->bindParam(":activo",  $activo , PDO::PARAM_INT);
        if ($stmt->execute()) {

            return "ok";
        } else {
            return "error";
        }
        $stmt = null;
        
    }

    public static function mdlMostra($tabla, $item, $valor)
    {
        if ($item != null) {
            $stmt = Conexion::conectar()->prepare(
                "SELECT * FROM $tabla WHERE $item = :$item"
            );
    
            $stmt->bindParam(":" . $item, $valor, PDO::PARAM_STR);
    
            $stmt->execute();
    
            return $stmt->fetch();
            $stmt = null;
        }else{
            $stmt = Conexion::conectar()->prepare(
                "SELECT * FROM $tabla;"
            );
    
            $stmt->bindParam(":" . $item, $valor, PDO::PARAM_STR);
    
            $stmt->execute();
    
            return $stmt->fetchAll();
            $stmt = null;
        }
    }
    public static function mdlEditar($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET unidad = :unidad  WHERE id=:id"
        );

        $stmt->bindParam(":id", $datos["id"], PDO::PARAM_STR);
        $stmt->bindParam(":unidad", $datos["unidad"], PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }
        $stmt = null;
    }
    public static function mdlBorrar($tabla, $datos)
    {
        $stmt = Conexion::conectar()->prepare(
            "DELETE FROM $tabla WHERE id = :id"
        );
        $stmt->bindParam(":id", $datos, PDO::PARAM_INT);
        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }
        //$stmt->close();
        $stmt = null;
    }
   
    
}
?>
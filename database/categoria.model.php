<?php

require_once "conexion.php";

class catCategoriaModel

{

    public static function getAllDb($tabla, $item, $valor){
        if ($item != null) {
            $stmt = Conexion::conectar()->prepare(
                "SELECT A.*
                FROM $tabla A 
                LEFT JOIN usuarios B ON A.id = B.id_ubicacion
                WHERE B.$item = :$item
                "
            );
            $stmt->bindParam(":" . $item, $valor, PDO::PARAM_STR);

            $stmt->execute();

            #var_dump($stmt);exit();

            return $stmt->fetch();
        }else{
            $stmt = Conexion::conectar()->prepare(
                "SELECT A.* 
                FROM $tabla A"
            );

            $stmt->execute();

            return $stmt->fetchAll();
        }
        $stmt = null;
    }

    
   
}

<?php

require_once "conexion.php";


class PlatillosModel
{
    public static function mdlMotrarPlatillos($tabla, $item, $valor)
    {
     
        if ($item != null) {
            #print_r("Entro entro mod 1");
            $stmt = Conexion::conectar()->prepare(
                "SELECT A.*, B.nombre as nombre_categoria, D.abreviatura as unidad_medida
                FROM $tabla as A
                LEFT JOIN categoria_platillo B ON A.categoria = B.idCategoria_Platillo
                LEFT JOIN inventario C ON A.idPlatillos = C.nombre
                LEFT JOIN cat_unidad_medida D ON C.unidadM = D.idcat_unidad_medida
                WHERE estatus = 1"
            );

            $stmt->bindParam(":" . $item, $valor, PDO::PARAM_STR);

            $stmt->execute();
            //print_r($stmt->fetch());exit();

            return $stmt->fetch();
        } else {
            #print_r("Entro mod 2222");
            $stmt = Conexion::conectar()->prepare(
                "SELECT A.*, B.nombre as nombre_categoria, D.abreviatura as unidad_medida
                FROM $tabla as A
                LEFT JOIN categoria_platillo B ON A.categoria = B.idCategoria_Platillo
                LEFT JOIN inventario C ON A.idPlatillos = C.nombre
                LEFT JOIN cat_unidad_medida D ON C.unidadM = D.idcat_unidad_medida
                WHERE estatus = 1"
              

            );

            $stmt->execute();

            return $stmt->fetchAll();
        }



        //$stmt->close();

        $stmt = null;
    }

    public static function mdlMotrarCatPlatillos($tabla, $item, $valor)
    {
        $stmt = Conexion::conectar()->prepare(
            "SELECT *
            FROM $tabla as A"
        );

        $stmt->execute();

        return $stmt->fetchAll();
        

        //$stmt->close();

        $stmt = null;
    }

    public static function mdlAgregarPlatillo($tabla, $datos)
    {     
        $estatus = 1;
        $db = Conexion::conectar();
        $stmt = $db->prepare(
        //$stmt = Conexion::conectar()->prepare(
            "INSERT INTO $tabla (nombrePlatillo, precio, categoria, descripcion, estatus) 

            VALUES (:nombre, :precio, :categoria, :descripcion, :estatus)"
        );
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_INT);
        $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_INT);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
       
        
        if ($stmt->execute()) {
          $id = $db->lastInsertId();  
          return array('success' => true, 'id' => $id);
          //return "ok";
        } else {
            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }

    public static function mdlEditarUsuario($tabla, $datos)
    {

        $stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET nombre = :nombre, password = :password, idRol=:idRol, foto=:foto 
            WHERE email=:email"
        );

        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
        $stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);
        $stmt->bindParam(":idRol", $datos["idRol"], PDO::PARAM_INT);
        $stmt->bindParam(":foto", $datos["foto"], PDO::PARAM_STR);

        if ($stmt->execute()) {

            return "ok";
        } else {

            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }

    public static function mdlEditarPlatillo($tabla, $datos)
    {     
        #var_dump($datos);exit();
        $estatus = 1;
        $db = Conexion::conectar();
        $stmt = $db->prepare(
        //$stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET nombrePlatillo = :nombre, precio= :precio, categoria = :categoria,
             descripcion = :descripcion, estatus = :estatus 
             WHERE idplatillos  =:idplatillos"
        );
        $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":precio", $datos["precio"], PDO::PARAM_INT);
        $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_INT);
        $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
        $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
        $stmt->bindParam(":idplatillos", $datos["idplatillos"], PDO::PARAM_INT);
       
       # var_dump($stmt->execute());exit();
        if ($stmt->execute()) {  
            $id = $db->lastInsertId();  
            return array('success' => true, 'id' => $id);
            //return "ok";
        } else {
            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }

    public static function mdlInfoUserById($tabla, $item, $valor)
    {

        if ($item != null) {

            $stmt = Conexion::conectar()->prepare(
                "SELECT A.*, B.nombre as nombre_categoria
                FROM $tabla as A
                LEFT JOIN categoria_platillo B ON A.categoria = B.idCategoria_Platillo
                WHERE idplatillos = $valor "
            );
            
            
            $stmt->execute();

            return $stmt->fetchAll();
        } else {
           var_dump("No trae ID del usuario");
        }



        //$stmt->close();

        $stmt = null;
    }

        /**
     * Edit user
     */
    public static function mdlEliminarPlatillo($tabla, $datos)
   
    {
        //var_dump($datos);exit();

        $stmt = Conexion::conectar()->prepare(
            "DELETE FROM platillos 
            WHERE idplatillos=:idPlatillo"
        );

        $stmt->bindParam(":idPlatillo", $datos["idPlatillo"], PDO::PARAM_STR);
  
      
        //var_dump($stmt);exit();
        if ($stmt->execute()) {

            return "ok";
        } else {

            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }


    public static function mdlActivarDesactivarPlatillo($tabla, $datos)
    {     
        #var_dump($datos);exit();
        $db = Conexion::conectar();
        $stmt = $db->prepare(
        //$stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET estatus = :estatus 
             WHERE idplatillos  =:idplatillos"
        );
        $stmt->bindParam(":estatus", $datos["estadoPlatillo"], PDO::PARAM_STR);
        $stmt->bindParam(":idplatillos", $datos["idPlatillo"], PDO::PARAM_INT);
       
       //var_dump($stmt);
        if ($stmt->execute()) {  
            $id = $db->lastInsertId();  
            return array('success' => true, 'id' => $id);
            //return "ok";
        } else {
            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }

    


    


    
}
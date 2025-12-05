<?php

require_once "conexion.php";

class UsuariosModel
{
    /**
     * Get users
     */
    public static function mdlMostrarUsuarios($tabla, $item, $valor)
    {
        

        if ($item != null) {
            $stmt = Conexion::conectar()->prepare(
                "SELECT A.*, B.rol 
                FROM $tabla A 
                LEFT JOIN roles B ON A.idRol = B.idRol
                WHERE A.$item = :$item"
            );

            $stmt->bindParam(":" . $item, $valor, PDO::PARAM_STR);

            $stmt->execute();

            return $stmt->fetch();
        } else {
            $stmt = Conexion::conectar()->prepare(
                "SELECT A.*, B.rol AS rol, C.url, C.idFotosUsuarios
                FROM $tabla A 
                LEFT JOIN roles B ON A.idRol = B.idRol
                LEFT JOIN fotos_usuarios C ON A.idUsuario = C.idUsuario"
            );
            //print_r($stmt);exit();
            $stmt->execute();

            return $stmt->fetchAll();
        }



        //$stmt->close();

        $stmt = null;
    }

        /**
     * Update user (patch)
     */
    public static function mdlActualizarActivarDesactivarUser($tabla, $item1, $valor1, $item2, $valor2)
    {

        $stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET $item1 = :$item1 WHERE $item2=:$item2"
        );

        $stmt->bindParam(":" . $item1, $valor1, PDO::PARAM_STR);
        $stmt->bindParam(":" . $item2, $valor2, PDO::PARAM_INT);

        if ($stmt->execute()) {

            return "ok";
        } else {

            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }

    /**
     * Get user by ID
     */
    public static function mdlInfoUserById($tabla, $item, $valor)
    {

        if ($item != null) {

            $stmt = Conexion::conectar()->prepare(
                "SELECT A.*, B.rol AS rol, C.url, C.idFotosUsuarios 
                FROM usuarios A 
                LEFT JOIN roles B ON A.idRol = B.idRol 
                LEFT JOIN fotos_usuarios C ON A.idUsuario = C.idUsuario 
                WHERE A.$item = :valor"
            );


            $stmt->bindParam(":valor", $valor, PDO::PARAM_STR);
            $stmt->execute();

            return $stmt->fetchAll();
        } else {
           //var_dump("No trae ID del usuario");
        }



        //$stmt->close();

        $stmt = null;
    }

    /**
     * Create user
     */
    public static function mdlAgregarUsuario($tabla, $datos)
    {     
        date_default_timezone_set('America/Mexico_City');
        $fecha = date('Y-m-d H:i:s');
        $estatusUsuario = 1;

        // Cifrar la contraseña con Argon2ID
        $passwordCifrado = password_hash($datos["password"], PASSWORD_ARGON2ID);

        $db = Conexion::conectar();
        $stmt = $db->prepare(

        //$stmt = Conexion::conectar()->prepare(
            "INSERT INTO $tabla (nombreUsuario, idRol, email, password, estatusUsuario, fechaCreacion) 

            VALUES (:nombreUsuario, :idRol, :email, :password, :estatusUsuario, :fechaCreacion)"
        );
        $stmt->bindParam(":nombreUsuario", $datos["nombreUsuario"], PDO::PARAM_STR);
        $stmt->bindParam(":idRol", $datos["idRol"], PDO::PARAM_INT);
        $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
        $stmt->bindParam(":password", $passwordCifrado, PDO::PARAM_STR);
        $stmt->bindParam(":estatusUsuario", $estatusUsuario, PDO::PARAM_INT);
        $stmt->bindParam(":fechaCreacion", $fecha, PDO::PARAM_STR);
    
       
        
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

    public static function mdlAgregarFotoUsuario($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "INSERT INTO $tabla (idUsuario, url, fecha) 
            VALUES (:idUsuario, :url, :fecha)"
        );
        $stmt->bindParam(":idUsuario", $datos["idUsuario"], PDO::PARAM_INT);
        $stmt->bindParam(":url", $datos["url"], PDO::PARAM_STR);
        $stmt->bindParam(":fecha", $datos["fecha"], PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            return "ok";
        } else {
            return "error";
        }
        $stmt = null;
    }
    

    /**
     * Update user (patch)
     */
    public static function mdlActualizarUsuario($tabla, $item1, $valor1, $item2, $valor2)
    {

        $stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET $item1 = :$item1 WHERE $item2=:$item2"
        );

        $stmt->bindParam(":" . $item1, $valor1, PDO::PARAM_STR);
        $stmt->bindParam(":" . $item2, $valor2, PDO::PARAM_INT);

        if ($stmt->execute()) {

            return "ok";
        } else {

            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }

    /**
     * Edit user
     */
    public static function mdlEditarUsuario($tabla, $datos)
   
    {
        //var_dump($datos);exit();

        // Verificar si se proporcionó una nueva contraseña
        if (!empty($datos["password"])) {
            // Cifrar la nueva contraseña con Argon2ID
            $passwordCifrado = password_hash($datos["password"], PASSWORD_ARGON2ID);
            
            $stmt = Conexion::conectar()->prepare(
                "UPDATE $tabla SET nombreUsuario = :nombreUsuario, password = :password, idRol=:idRol 
                WHERE idUsuario=:idUsuario"
            );
            $stmt->bindParam(":nombreUsuario", $datos["nombreUsuario"], PDO::PARAM_STR);
            $stmt->bindParam(":idUsuario", $datos["idUsuario"], PDO::PARAM_STR);
            $stmt->bindParam(":password", $passwordCifrado, PDO::PARAM_STR);
            $stmt->bindParam(":idRol", $datos["idRol"], PDO::PARAM_INT);
        } else {
            // Si no hay contraseña, no actualizar ese campo
            $stmt = Conexion::conectar()->prepare(
                "UPDATE $tabla SET nombreUsuario = :nombreUsuario, idRol=:idRol 
                WHERE idUsuario=:idUsuario"
            );
            $stmt->bindParam(":nombreUsuario", $datos["nombreUsuario"], PDO::PARAM_STR);
            $stmt->bindParam(":idUsuario", $datos["idUsuario"], PDO::PARAM_STR);
            $stmt->bindParam(":idRol", $datos["idRol"], PDO::PARAM_INT);
        }
      
        //var_dump($stmt);exit();
        if ($stmt->execute()) {

            return "ok";
        } else {

            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }


    public static function mdlEliminarImg($tabla, $idFotosUsuarios)

        {
          $stmt = Conexion::conectar()->prepare(
            "DELETE FROM fotos_usuarios WHERE idFotosUsuarios = $idFotosUsuarios"
          );

          #$stmt->bindParam(":idDocumentosPro", $datos["idDocumentosPro"], PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                return "ok";
            } else {
                return "error";
            }
            $stmt = null;
        }

        
    /**
     * Delet user
     */
    public static function mdlEliminarUsuario($tabla, $datos)
   
    {
        //var_dump($datos);exit();

        $stmt = Conexion::conectar()->prepare(
            "DELETE FROM usuarios 
            WHERE idUsuario=:idUsuario"
        );

        $stmt->bindParam(":idUsuario", $datos["idUsuario"], PDO::PARAM_STR);
  
      
        //var_dump($stmt);exit();
        if ($stmt->execute()) {

            return "ok";
        } else {

            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }


    public static function mdlCategoriaRol($tabla, $item, $valor)
    {
        $stmt = Conexion::conectar()->prepare(
            "SELECT * FROM $tabla "
        );
        
        $stmt->execute();
        return $stmt->fetchAll();

    }


    // ========================================================================
    // MÉTODOS PARA SISTEMA DE SEGURIDAD - BLOQUEOS
    // ========================================================================

    /**
     * Verificar si un usuario está bloqueado permanentemente
     * 
     * @param string $email Email del usuario
     * @return array|false Datos del bloqueo o false
     */
    public static function mdlCheckPermanentBlock($email)
    {
        $stmt = Conexion::conectar()->prepare(
            "SELECT * FROM usuarios_bloqueados 
             WHERE email = :email AND activo = 1
             LIMIT 1"
        );
        
        $stmt->bindParam(":email", $email, PDO::PARAM_STR);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Bloquear usuario permanentemente
     * 
     * @param int $idUsuario ID del usuario
     * @param string $email Email del usuario
     * @param int $totalIntentos Total de intentos fallidos
     * @return int|false ID del bloqueo o false
     */
    public static function mdlBlockUserPermanently($idUsuario, $email, $totalIntentos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "INSERT INTO usuarios_bloqueados 
             (idUsuario, email, motivoBloqueo, totalIntentos, fechaBloqueo, bloqueadoPor, activo)
             VALUES (:idUsuario, :email, :motivo, :totalIntentos, NOW(), 'sistema', 1)"
        );
        
        $motivo = "Múltiples intentos fallidos de login";
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        $stmt->bindParam(":email", $email, PDO::PARAM_STR);
        $stmt->bindParam(":motivo", $motivo, PDO::PARAM_STR);
        $stmt->bindParam(":totalIntentos", $totalIntentos, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return $db->lastInsertId();
        }
        
        return false;
    }

    /**
     * Desbloquear usuario (por administrador)
     * 
     * @param int $idUsuario ID del usuario
     * @param int $adminId ID del administrador que desbloquea
     * @return string "ok" o "error"
     */
    public static function mdlUnblockUser($idUsuario, $adminId)
    {
        $stmt = Conexion::conectar()->prepare(
            "UPDATE usuarios_bloqueados 
             SET activo = 0, 
                 desbloqueadoPor = :adminId,
                 fechaDesbloqueo = NOW()
             WHERE idUsuario = :idUsuario AND activo = 1"
        );
        
        $stmt->bindParam(":adminId", $adminId, PDO::PARAM_INT);
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return "ok";
        }
        
        return "error";
    }

    /**
     * Obtener todos los usuarios bloqueados
     * 
     * @return array Lista de usuarios bloqueados
     */
    public static function mdlGetBlockedUsers()
    {
        $stmt = Conexion::conectar()->prepare(
            "SELECT ub.*, u.nombreUsuario 
             FROM usuarios_bloqueados ub
             INNER JOIN usuarios u ON ub.idUsuario = u.idUsuario
             WHERE ub.activo = 1
             ORDER BY ub.fechaBloqueo DESC"
        );
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener historial de bloqueos de un usuario
     * 
     * @param int $idUsuario ID del usuario
     * @return array Historial de bloqueos
     */
    public static function mdlGetUserBlockHistory($idUsuario)
    {
        $stmt = Conexion::conectar()->prepare(
            "SELECT * FROM usuarios_bloqueados 
             WHERE idUsuario = :idUsuario
             ORDER BY fechaBloqueo DESC"
        );
        
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


        

   
}

<?php

require_once "conexion.php";


class MesaModel
{
    public static function mdlMostrarPlatillosByIdMesa($tabla, $estatus, $valor)
    {
        //var_dump($tabla, $estatus, $valor);
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                    "SELECT A.*,B.*,C.*
                    FROM $tabla AS A
                    LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
                    LEFT JOIN platillos C ON B.idPlatillo= C.idplatillos
                    WHERE A.idMesa = :idMesa AND  B.estatus = $estatus "
            );
            $stmt->bindParam(":idMesa", $valor, PDO::PARAM_STR);
           
            
            if ($stmt->execute()) {
                return $stmt->fetchAll();
            } else {
                return $stmt->fetchAll();
            }

    }

    public static function mdlMostrarPlatillosPedidos($tabla, $estatus, $valor, $idUsuario)
    {
        #var_dump($tabla, $estatus, $valor, $idUsuario);
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                    "SELECT A.*,B.*,C.*
                    FROM $tabla AS A
                    LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
                    LEFT JOIN platillos C ON B.idPlatillo= C.idplatillos
                    WHERE A.idMesa = :idMesa AND  B.estatus = $estatus   AND A.idUsuario= :idUsuario"

                    /*este lo quiete        AND A.estatus = $estatus */
            );
            $stmt->bindParam(":idMesa", $valor, PDO::PARAM_INT);
            $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
           
            
            if ($stmt->execute()) {
                return $stmt->fetchAll();
            } else {
                return $stmt->fetchAll();
            }

    }
    public static function mdlMostrarPlatillosPedidosSinIdRaizIdDetallePedi($tabla, $estatus, $valor, $idUsuario)
    {
        //var_dump($tabla, $estatus, $valor, $idUsuario);
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                    "SELECT A.*,C.*
                    FROM detalle_pedidos AS A
                    LEFT JOIN platillos C ON A.idPlatillo= C.idplatillos
                    WHERE A.idPedido = 0 and A.idDatos_pedido= 0 and A.idUsuario= $idUsuario"

                    /*este lo quiete        AND A.estatus = $estatus */
            );
            //$stmt->bindParam(":idMesa", $valor, PDO::PARAM_INT);
            //$stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
           
            
            if ($stmt->execute()) {
                return $stmt->fetchAll();
            } else {
                return $stmt->fetchAll();
            }

    }


    public static function mdlMostrarPlatillosConfirmadosByIdMesa($tabla, $valor)
    {
        #tabla = pedido 
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            // "SELECT A.*, B.*, C.*
            //  FROM $tabla AS A
            //  LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
            //  LEFT JOIN platillos C ON B.idPlatillo = C.idplatillos
            //  WHERE A.idMesa = :idMesa AND B.estatus IN (1,3,4)"

            "SELECT A.*, B.*, C.*, B.estatus as estatusPlatillo, A.estatus as estatusMesa
            FROM $tabla AS A
              LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
              LEFT JOIN platillos C ON B.idPlatillo = C.idplatillos
              WHERE A.idMesa = :idMesa AND B.estatus IN (1,3,4) AND A.estatus IN (1)"
            
        );
        $stmt->bindParam(":idMesa", $valor, PDO::PARAM_STR);
    
        if ($stmt->execute()) {
            return $stmt->fetchAll();
        } else {
            return $stmt->fetchAll();
        }
    }

    public static function mdlMostrarPlatillosConfirmadosByIdDatosPed($tabla, $valor, $pedidoRaiz, $idUsuario)
    {
        //var_dump($valor);exit();
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            
            // "SELECT A.*, B.*, C.*
            //  FROM $tabla AS A
            //  LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
            //  LEFT JOIN platillos C ON B.idPlatillo = C.idplatillos
            //  WHERE A.idMesa = :idMesa AND B.estatus IN (1,3,4)"

            //"SELECT A.*, B.*, C.*, B.estatus as estatusPlatillo 
            //FROM $tabla AS A
            //  LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
            //  LEFT JOIN platillos C ON B.idPlatillo = C.idplatillos
             // WHERE A.idDatos_pedido = :idDatos_pedido AND B.estatus IN (1)
             // "


             //"SELECT A.*,B.*,C.*, B.estatus as estatusPlatillo 
            //FROM pedido AS A
            //LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
            //LEFT JOIN platillos C ON B.idPlatillo= C.idplatillos
            //WHERE A.idMesa = 0 AND A.estatus = 0  and B.estatus IN (1,3,4) and A.idUsuario=$idUsuario and A.idPedido= :idPedido and B.idDatos_pedido=:idDatos_pedido;
            //  "

            "SELECT A.*,B.*,C.*
            FROM pedido AS A
            LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
            LEFT JOIN platillos C ON B.idPlatillo= C.idplatillos
            WHERE A.idMesa = 0 AND  B.estatus = 1   and A.idPedido= 111 and B.idDatos_pedido=65"
        );
        $stmt->bindParam(":idDatos_pedido", $valor, PDO::PARAM_INT);
        $stmt->bindParam(":idPedido", $pedidoRaiz, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return $stmt->fetchAll();
        } else {
            return $stmt->fetchAll();
        }
    }
    
    

    
    
    public static function mdlBuscarPedidoMesa($tabla, $idMesa)
    {
        $stmt = Conexion::conectar()->prepare("SELECT idPedido FROM $tabla WHERE idMesa = :idMesa AND estatus = 1");
        $stmt->bindParam(":idMesa", $idMesa, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function mdlBuscarPedido($tabla, $idMesa, $idUsuario)
    {
        #var_dump($tabla, $idMesa, $idUsuario);exit();
        $stmt = Conexion::conectar()->prepare("SELECT idPedido FROM $tabla WHERE idMesa = :idMesa AND estatus IN(0,1) ");
        $stmt->bindParam(":idMesa", $idMesa, PDO::PARAM_STR);
        // $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function mdlCrearPedido($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "INSERT INTO $tabla (idMesa, idUsuario, estatus) VALUES (:idMesa, :idUsuario, 0)"
        );
        $stmt->bindParam(":idMesa", $datos["idMesa"], PDO::PARAM_STR);
        $stmt->bindParam(":idUsuario", $datos["idUsuario"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $id = $db->lastInsertId();
            return ['success' => true, 'id' => $id];
        } else {
            return ['success' => false];
        }
    }
    public static function mdlCrearPedidoN($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "INSERT INTO $tabla (idMesa, idUsuario, estatus) VALUES (:idMesa, :idUsuario, 1)"
        );
        $stmt->bindParam(":idMesa", $datos["idMesa"], PDO::PARAM_INT);
        $stmt->bindParam(":idUsuario", $datos["idUsuario"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            $id = $db->lastInsertId();
            return ['success' => true, 'id' => $id];
        } else {
            return ['success' => false];
        }
    }

    public static function mdlAgregarDetallePedido($tabla, $datos)
    {
        #var_dump($datos);exit();
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "INSERT INTO $tabla (idPedido, idPlatillo, cantidad, comentarioPlatillo, estatus, precioPlatillo) 
            VALUES (:idPedido, :idPlatillo, :cantidad, :comentarios, 0, :precioPlatillo)"
        );
        $stmt->bindParam(":idPedido", $datos["idPedido"], PDO::PARAM_STR);
        $stmt->bindParam(":idPlatillo", $datos["idPlatillo"], PDO::PARAM_STR);
        $stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_STR);
        $stmt->bindParam(":comentarios", $datos["comentarios"], PDO::PARAM_STR);
        $stmt->bindParam(":precioPlatillo", $datos["precioPlatillo"], PDO::PARAM_STR);


        if ($stmt->execute()) {
            $lastInsertId = $db->lastInsertId();
            return ['success' => true, 'id' => $lastInsertId, 'idPedido' => $datos["idPedido"]];
        } else {
            return ['success' => false];
        }
    }

    

    public static function mdlMostrarEstadoMesa($tabla)
    {
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                "SELECT A.idMesa, A.estatus, A.idUsuario, B.nombreUsuario 
                 FROM $tabla AS A
                 LEFT JOIN usuarios B ON A.idUsuario = B.idUsuario
                 WHERE A.estatus = 1"
            );
            if ($stmt->execute()) {
                return $stmt->fetchAll();
            } else {
                return $stmt->fetchAll();
            }

    }
    
    public static function mdlConfirmarPlatillo($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET estatus = 1, impreso = 0 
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
    
    public static function mdlActualizarNumComensales($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET numComensales = :numComensales 
            WHERE idPedido = :idPedido"
        );
        $stmt->bindParam(":numComensales", $datos["numComensales"], PDO::PARAM_INT);
        $stmt->bindParam(":idPedido", $datos["idPedido"], PDO::PARAM_STR);

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false];
        }

        $stmt = null;
    }

    public static function mdlObtenerNumComensales($tabla, $idPedido)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "SELECT numComensales FROM $tabla WHERE idPedido = :idPedido"
        );
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_STR);
        $stmt->execute();
    
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    

    //los siguientes dos son nuevos
    public static function mdlConfirmarPlatilloIdImpreso($tabla, $datos)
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


    public static function mdlConfirmarPlatilloM($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET estatus = 2 
            WHERE idDetallePedidos = :idDetallePedidos"
        );
        $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_STR);

        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false];
        }

        $stmt = null;
    }

    public static function mdlEliminarPlaNoConf($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "DELETE FROM $tabla WHERE idDetallePedidos = :idDetallePedidos and estatus = 0"
        );
        $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_STR);
    
        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false];
        }
    
        $stmt = null;
    }
    
    public static function mdlConfirmarM($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET estatus = 2 WHERE idPedido = :idPedido"
        );
        $stmt->bindParam(":idPedido", $datos["idPedido"], PDO::PARAM_STR);
    
        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false];
        }
    
        $stmt = null;
    }
    


    public static function mdlEditarPlatilloMesa($tabla, $datos)
    { 
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            
        //$stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET cantidad = :cantidad, comentarioPlatillo= :comentarioPlatillo
             WHERE idDetallePedidos  =:idDetallePedidos"
        );
        $stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_STR);
        $stmt->bindParam(":comentarioPlatillo", $datos["comentarioPlatillo"], PDO::PARAM_STR);
        $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_STR);

       # var_dump($stmt->execute());exit();
        if ($stmt->execute()) {   
            return ['success' => true];
        } else {
            return ['success' => false];
        }

        $stmt = null;
    }

 
     /**
     * Edit user
     */
    public static function mdlEliminarPlatilloMesa($tabla, $datos)
   
    {
        //var_dump($datos);exit();

        $stmt = Conexion::conectar()->prepare(
            "DELETE FROM $tabla 
            WHERE idDetallePedidos=:idDetallePedidos"
        );

        $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_STR);
  
      
        //var_dump($stmt);exit();
        if ($stmt->execute()) {

            return "ok";
        } else {

            return "error";
        }

        //$stmt->close();

        $stmt = null;
    }


    public static function mdlSolicitarCancelacion($tabla, $datos)
{
    $db = Conexion::conectar();
    $stmt = $db->prepare(
        "UPDATE $tabla SET estatus = 3 WHERE idDetallePedidos = :idDetallePedidos"
    );
    $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_STR);

    if ($stmt->execute()) {
        return ['success' => true];
    } else {
        return ['success' => false];
    }

    $stmt = null;
}


public static function mdlGetCancellationRequests()
{
    $db = Conexion::conectar();
    $stmt = $db->prepare(
        "SELECT COUNT(*) as count FROM detalle_pedidos WHERE estatus = 3"
    );
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['count'];
}


public static function mdlObtenerMesasConPedidos($tablaPedidos, $tablaDetalles)
{
    $db = Conexion::conectar();
    $stmt = $db->prepare(
        "SELECT P.idPedido, P.idMesa, COUNT(D.idDetallePedidos) as platillos
         FROM $tablaPedidos AS P
         LEFT JOIN $tablaDetalles AS D ON P.idPedido = D.idPedido
         WHERE P.estatus = 1 AND D.estatus = 1
         GROUP BY P.idPedido
         HAVING platillos > 0"
    );

    if ($stmt->execute()) {
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return [];
    }

    $stmt = null;
}

public static function mdlVerificarIdPedido($tabla, $idPedido)
{
    $db = Conexion::conectar();
    $stmt = $db->prepare(
        "SELECT idPedido FROM $tabla WHERE idPedido = :idPedido "
    );
    $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
    $stmt->execute();

    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resultado && $resultado['idPedido'] > 0) {
        return ["idPedido" => $resultado['idPedido']];
    } else {
        // Asignar el nuevo idPedido
        return ["No existe"];
    }

    $stmt = null;
}


public static function mdlObtenerPedidosFiltrados() {
    try {
        // Obtener mesas creadas
        $mesasCreadas = self::mdlObtenerMesasCreadas();
        $mesasCreadasIn = implode(",", array_map("intval", $mesasCreadas)); // Convertir a formato IN (1,2,3,...)

        // Consulta principal usando las mesas creadas
        $sql = "
           SELECT 
    p.idPedido,
    p.idMesa,
    p.estatus,
    p.precio_total,
    p.idUsuario,
    u.nombreUsuario AS nombreUsuario
FROM 
    pedido p
LEFT JOIN 
    usuarios u 
ON 
    p.idUsuario = u.idUsuario
WHERE 
    p.idMesa NOT IN ('1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16')
    AND p.idMesa != '0'
    AND (p.idMesa REGEXP '[a-zA-Z]' OR CAST(p.idMesa AS UNSIGNED) > 16)
    AND p.estatus IN (1, 2, 3);

        ";

        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error al obtener pedidos filtrados: " . $e->getMessage());
        return false;
    }
}

//creo que este es el bueno 
public static function mdlObtenerMesasConEstado() {
    try {
        // Consulta para traer todas las mesas con letras y su estado
        $sql = "
            SELECT 
                m.numMesa AS idMesa,
                p.idPedido,
                p.estatus,
                p.idUsuario,
                u.nombreUsuario AS nombreUsuario
            FROM 
                mesas m
            LEFT JOIN 
                pedido p ON m.numMesa = p.idMesa AND p.estatus IN (1, 2, 3)
            LEFT JOIN 
                usuarios u ON p.idUsuario = u.idUsuario
            WHERE 
                m.numMesa NOT REGEXP '^[1-9]$|^1[0-6]$' -- Excluir mesas estrictamente del 1 al 16
                AND m.numMesa REGEXP '^[0-9]+[a-zA-Z]+$' -- Mantener mesas con números y letras (Ej. 12B, 13C)
            ORDER BY 
                m.numMesa;
        ";

        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error al obtener mesas con estado: " . $e->getMessage());
        return false;
    }
}




    public static function mdlEditarPedidoEstatus1($tabla, $datos)
    { 
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            
        //$stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET estatus = 1 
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

    public static function mdlVerificarMesa($tabla, $numMesa) {
        $stmt = Conexion::conectar()->prepare("SELECT numMesa FROM $tabla WHERE numMesa = :numMesa");
        $stmt->bindParam(":numMesa", $numMesa, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(); // Devuelve false si no hay coincidencias
    }

    public static function mdlCrearMesa($tabla, $numMesa) {
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla (numMesa) VALUES (:numMesa)");
        $stmt->bindParam(":numMesa", $numMesa, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public static function mdlObtenerMesasCreadas() {
        try {
            $stmt = Conexion::conectar()->prepare("SELECT numMesa FROM mesas");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN); // Devuelve solo los valores de numMesa
        } catch (PDOException $e) {
            error_log("Error al obtener mesas creadas: " . $e->getMessage());
            return false;
        }
    }


    public static function mdlEditarPedidoUsu($tabla, $datos)
    { 
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            
        //$stmt = Conexion::conectar()->prepare(
            "UPDATE $tabla SET idUsuario = :idUsuario 
             WHERE idPedido  =:idPedido"
        );
        $stmt->bindParam(":idPedido", $datos["idPedido"], PDO::PARAM_STR);
        $stmt->bindParam(":idUsuario", $datos["idUsuario"], PDO::PARAM_STR);


       # var_dump($stmt->execute());exit();
        if ($stmt->execute()) {   
            return ['success' => true];
        } else {
            return ['success' => false];
        }

        $stmt = null;
    }
    
    public static function mdlAumentarNumComensales($tabla, $idPedido, $cantidad)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE $tabla SET numComensales = numComensales + :cantidad WHERE idPedido = :idPedido"
        );
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        $stmt->bindParam(":cantidad", $cantidad, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return ['success' => true];
        } else {
            return ['success' => false];
        }
    
        $stmt = null;
    }

    public static function mdlObtenerIdPlatillo($idDetallePedidos) {
        $stmt = Conexion::conectar()->prepare("SELECT idPlatillo FROM detalle_pedidos WHERE idDetallePedidos = :idDetallePedidos");
        $stmt->bindParam(":idDetallePedidos", $idDetallePedidos, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)["idPlatillo"];
    }

     public static function mdlObtenerDetallePedido($idDetallePedidos) {
        $db = Conexion::conectar(); // Obtén la conexión a la base de datos

        $stmt = $db->prepare("
            SELECT
                dp.idDetallePedidos,
                dp.idPedido,
                dp.idPlatillo,
                dp.precioPlatillo,
                dp.cantidad,
                dp.precioT,
                dp.comentarioPlatillo,
                dp.estatus,
                dp.impreso,
                dp.idDatos_pedido,
                dp.idUsuario,
                p.nombrePlatillo AS nombre_platillo  -- Aquí obtenemos el nombre del platillo y lo renombramos
            FROM
                detalle_pedidos dp
            LEFT JOIN
                platillos p ON dp.idPlatillo = p.idplatillos
            WHERE
                dp.idDetallePedidos = :idDetallePedidos
        ");

        $stmt->bindParam(":idDetallePedidos", $idDetallePedidos, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Manejo de errores: puedes loguear el error o devolver un valor que indique fallo
            error_log("Error en mdlObtenerDetallePedido: " . implode(" ", $stmt->errorInfo()));
            return null; // O un array vacío: return [];
        }
    }

    public static function mdlObtenerRecetaByIdPlatillo($idPlatillo) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "SELECT * FROM recetas WHERE idPlatillo = :idPlatillo"
        );
        $stmt->bindParam(":idPlatillo", $idPlatillo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function mdlObtenerProductoInventario($idInsumo) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "SELECT * FROM inventario WHERE idInsumo = :idInsumo"
        );
        $stmt->bindParam(":idInsumo", $idInsumo, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function mdlActualizarInventario($idInsumo, $cantidad) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE inventario SET cantidad = :cantidad WHERE idInsumo = :idInsumo"
        );
        $stmt->bindParam(":cantidad", $cantidad, PDO::PARAM_STR);
        $stmt->bindParam(":idInsumo", $idInsumo, PDO::PARAM_INT);
        return $stmt->execute();
    }

}
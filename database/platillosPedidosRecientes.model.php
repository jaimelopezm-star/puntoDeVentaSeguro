<?php

require_once "conexion.php";


class PlatillosPedidosRecientesModel
{
 
    public static function mdlObtenerPlatillosPorPedido($idPedido) {
        $stmt = Conexion::conectar()->prepare("
            SELECT 
    D.idDetallePedidos,
    D.idPlatillo,
    D.precioPlatillo,
    CAST(D.cantidad AS UNSIGNED) AS cantidad, -- Convertir cantidad a número
    D.comentarioPlatillo,
    P.nombrePlatillo,
    U.nombreUsuario, 
    Ped.idMesa,
    DP.nombre AS nombreDatoPedido
FROM 
    detalle_pedidos D
LEFT JOIN 
    platillos P ON D.idPlatillo = P.idplatillos
LEFT JOIN 
    pedido Ped ON D.idPedido = Ped.idPedido
LEFT JOIN 
    usuarios U ON Ped.idUsuario = U.idUsuario
LEFT JOIN 
    datos_pedido DP ON Ped.idPedido = DP.idPedido -- Unir con la tabla datos_pedido
WHERE 
    D.idPedido = :idPedido;

        ");
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    
    
    
}
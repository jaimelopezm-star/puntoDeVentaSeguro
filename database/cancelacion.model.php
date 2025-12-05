<?php

require_once "conexion.php";


class CancelacionModel
{
    
    public static function mdlGetCancellationDetails()
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "SELECT dp.*, p.nombrePlatillo, pe.idMesa
             FROM detalle_pedidos dp
             INNER JOIN platillos p ON dp.idPlatillo = p.idplatillos
             INNER JOIN pedido pe ON dp.idPedido = pe.idPedido
             WHERE dp.estatus = 3"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function mdlAprobarCancelacion($tabla, $datos)
{
    $db = Conexion::conectar();
    $stmt = $db->prepare(
        "UPDATE $tabla SET estatus = 4 WHERE idDetallePedidos = :idDetallePedidos"
    );
    $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_INT);

    if ($stmt->execute()) {
        return ['success' => true];
    } else {
        return ['success' => false];
    }
}

public static function mdlRechazarCancelacion($tabla, $datos)
{
    $db = Conexion::conectar();
    $stmt = $db->prepare(
        "UPDATE $tabla SET estatus = 1 WHERE idDetallePedidos = :idDetallePedidos"
    );
    $stmt->bindParam(":idDetallePedidos", $datos["idDetallePedidos"], PDO::PARAM_INT);

    if ($stmt->execute()) {
        return ['success' => true];
    } else {
        return ['success' => false];
    }
}

    

    
}
<?php
require_once "conexion.php";

class InformeDetalladoModel {
    public static function mdlObtenerInformeDetallado($fechaInicio, $fechaFin, $tipoInforme) {
        $db = Conexion::conectar();
        $query = "";
        $params = [
            ":fechaInicio" => $fechaInicio,
            ":fechaFin" => $fechaFin
        ];

        switch ($tipoInforme) {
            case 'empleados':
                $query = "SELECT u.nombreUsuario AS label, COUNT(p.idMesa) AS data 
                          FROM pedido p
                          JOIN usuarios u ON p.idUsuario = u.idUsuario
                          WHERE p.fecha_pago BETWEEN :fechaInicio AND :fechaFin 
                          GROUP BY u.nombreUsuario 
                          ORDER BY data DESC";
                break;
            case 'platillos':
                   // ¡Aquí está la modificación! Usamos SUM(dp.cantidad)
                $query = "SELECT pl.nombrePlatillo AS label, SUM(dp.cantidad) AS data  
                          FROM detalle_pedidos dp
                          JOIN platillos pl ON dp.idPlatillo = pl.idplatillos
                          JOIN pedido p ON dp.idPedido = p.idPedido
                          WHERE p.fecha_pago BETWEEN :fechaInicio AND :fechaFin 
                          GROUP BY pl.nombrePlatillo 
                          ORDER BY data DESC";
                break;
            case 'gastos':
                $query = "SELECT g.gastos_concepto AS label, SUM(g.gastos_monto) AS data 
                          FROM gastos g
                          WHERE g.fecha BETWEEN :fechaInicio AND :fechaFin 
                          GROUP BY g.gastos_concepto 
                          ORDER BY data DESC";
                break;
            case 'ganancias':
                $query = "SELECT DATE(p.fecha_pago) AS label, SUM(p.precio_total) AS data 
                          FROM pedido p
                          WHERE p.fecha_pago BETWEEN :fechaInicio AND :fechaFin 
                          GROUP BY DATE(p.fecha_pago) 
                          ORDER BY label ASC";
                break;
            case 'comensales':
                $query = "SELECT DATE(p.fecha_pago) AS label, SUM(p.numComensales) AS data 
                          FROM pedido p
                          WHERE p.fecha_pago BETWEEN :fechaInicio AND :fechaFin 
                          GROUP BY DATE(p.fecha_pago) 
                          ORDER BY label ASC";
                break;
        }

        // Debugging: Log the query and parameters
        error_log("Query: " . $query);
        error_log("Parameters: " . json_encode($params));

        $stmt = $db->prepare($query);
        $stmt->bindParam(":fechaInicio", $params[':fechaInicio'], PDO::PARAM_STR);
        $stmt->bindParam(":fechaFin", $params[':fechaFin'], PDO::PARAM_STR);

        if ($stmt->execute()) {
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $labels = array_column($result, 'label');
        $data = array_column($result, 'data');
        $total = array_sum($data); // Calcular el total
        return ["labels" => $labels, "data" => $data, "total" => $total]; // Devolver el total
        } else {
            return false;
        }
    }
}
?>

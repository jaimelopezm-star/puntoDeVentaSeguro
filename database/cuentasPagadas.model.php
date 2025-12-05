<?php

require_once "conexion.php";

class CuentasPagadasModel
{
    public static function mdlMostrarCuentasPagadasPorFiltro($estatus, $filtro, $tabla)
    {
        #var_dump($estatus, $filtro, $tabla);
        $db = Conexion::conectar();
        $query = "SELECT * FROM $tabla WHERE estatus = :estatus";
    
        // Filtrar por día, semana o mes
        switch ($filtro) {
            case 'semana':
                $query .= " AND YEARWEEK(fecha_pago, 1) = YEARWEEK(CURDATE(), 1)";
                break;
            case 'mes':
                $query .= " AND YEAR(fecha_pago) = YEAR(CURDATE())"; // Cambiar para filtrar por el año actual
                break;
            case 'dia':
            default:
                $query .= " AND DATE(fecha_pago) = CURDATE()";
                break;
        }
        #var_dump($query);
    
        $stmt = $db->prepare($query);
        $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return $stmt->fetchAll();
        } else {
            return [];
        }
    }
    

}

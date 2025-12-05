<?php
require_once "conexion.php"; // Asegúrate de incluir el archivo de conexión

class GastosModel
{
    public static function mdlMostrarGastosPorFiltro($filtro, $tabla)
{
    #var_dump("Esta es la tabla " . $tabla);exit();
    // Conectar a la base de datos
    $db = Conexion::conectar();
    
    // Definir la consulta base (sin el filtro de estatus)
    $query = "SELECT * FROM $tabla"; // Ya no filtrar por 'estatus'
    
    // Filtrar por día, semana o mes
    switch ($filtro) {
        case 'semana':
            $query .= " WHERE YEARWEEK(fecha, 1) = YEARWEEK(CURDATE(), 1)"; // Semana actual
            break;
        case 'mes':
            $query .= " WHERE YEAR(fecha) = YEAR(CURDATE())"; // Año actual
            break;
        case 'dia':
        default:
            $query .= " WHERE DATE(fecha) = CURDATE()"; // Día actual
            break;
    }

    // Preparar la consulta
    $stmt = $db->prepare($query);
    
    // Ejecutar la consulta
    if ($stmt->execute()) {
        return $stmt->fetchAll(); // Devolver los resultados
    } else {
        return []; // En caso de error, devolver un array vacío
    }
}



}
?>

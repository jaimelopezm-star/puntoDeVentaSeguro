<?php
require_once "../brules/informeDetallado.controller.php";

$fechaInicio = $_POST['fechaInicio'];
$fechaFin = $_POST['fechaFin'];
$tipoInforme = $_POST['tipoInforme'];

// Debugging: Log the received parameters
error_log("Received Parameters: fechaInicio=$fechaInicio, fechaFin=$fechaFin, tipoInforme=$tipoInforme");

$respuesta = InformeDetalladoController::ctrObtenerInformeDetallado($fechaInicio, $fechaFin, $tipoInforme);

// Debugging: Log the response from the model
error_log("Response: " . json_encode($respuesta));

if ($respuesta) {
    echo json_encode([
        "success" => true,
        "labels" => $respuesta['labels'],
        "data" => $respuesta['data'],
        "total" => $respuesta['total'] // Incluir el total en la respuesta
    ]);
} else {
    echo json_encode([
        "success" => false,
        "msg" => "Error al obtener el informe."
    ]);
}
?>

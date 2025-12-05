<?php
require_once "../brules/gastos.controller.php"; // Asegúrate de incluir el controlador de gastos
require_once "../database/gastos.model.php";    // Asegúrate de incluir el modelo de gastos

// Crear una instancia del controlador
$ajaxGastos = new AjaxGastos();

switch ($_GET["funct"]) {
    case 'ajaxMostrarGastos':
        $ajaxGastos->ajaxMostrarGastos();
        break;

    default:
        echo "Función no reconocida.";
        break;
}

class AjaxGastos
{
    // Función para obtener los gastos según el filtro
    public function ajaxMostrarGastos()
    {
        // Obtener el filtro enviado desde el frontend (dia, semana, mes)
        $filtro = isset($_POST['filtro']) ? $_POST['filtro'] : 'dia';
        $estatus = 1; // Puedes cambiar el valor de estatus según lo que necesites

        // Llamar al controlador para obtener los gastos
        $respuesta = GastosController::ctrMostrarGastosPorFiltro($filtro);

        if ($respuesta) {
            echo json_encode([
                "success" => true,
                "data" => $respuesta
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Error al obtener los gastos"
            ]);
        }
    }
}
?>

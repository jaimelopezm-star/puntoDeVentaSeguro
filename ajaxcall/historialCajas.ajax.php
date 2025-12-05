<?php
require_once "../brules/historialCajas.controller.php";
require_once "../database/historialCajas.model.php";

$ajaxCuentas = new AjaxHistorialCajas();

switch ($_GET["funct"]) {
    case 'ajaxEliminarHistorialCaja':
        $ajaxCuentas->ajaxEliminarHistorialCaja();
        break;

    case 'ajaxVaciarHistorialCaja':
        $ajaxCuentas->ajaxVaciarHistorialCaja();
        break;

    default:
        echo "Función no reconocida.";
        break;
}

class AjaxHistorialCajas
{
    public function ajaxEliminarHistorialCaja() {
        if (isset($_POST["idHistorial"])) {
            $idHistorial = $_POST["idHistorial"];
            $respuesta = HistorialCajasController::ctrEliminarHistorialCaja($idHistorial);

            if ($respuesta["success"]) {
                echo json_encode(array("success" => true, "msg" => "Registro eliminado correctamente."));
            } else {
                echo json_encode(array("success" => false, "msg" => "Error al eliminar el registro."));
            }
        } else {
            echo json_encode(array("success" => false, "msg" => "ID del historial no proporcionado."));
        }
    }

    // vaciar hitorial caja
    public function ajaxVaciarHistorialCaja() {
        $respuesta = HistorialCajasController::ctrVaciarHistorialCaja();

        if ($respuesta["success"]) {
            echo json_encode(array("success" => true, "msg" => "Historial de cajas vaciado correctamente."));
        } else {
            echo json_encode(array("success" => false, "msg" => "Error al vaciar el historial de cajas."));
        }
    }

}




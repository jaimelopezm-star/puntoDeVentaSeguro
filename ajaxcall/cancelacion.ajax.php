<?php

require_once "../brules/cancelacion.controller.php";
require_once "../database/cancelacion.model.php";


$ajaxCancelacion = new AjaxCancelacion();

switch ($_GET["funct"]) {

    case 'aprobarCancelacion':
        $ajaxCancelacion->ajaxAprobarCancelacion();
        break;
    case 'rechazarCancelacion':
        $ajaxCancelacion->ajaxRechazarCancelacion();
        break;


    default:
        echo ":( .....";
        break;
}

class AjaxCancelacion
{
    public function ajaxAprobarCancelacion()
    {
        if (isset($_POST['idDetallePedidos'])) {
            $datosPost = [
                "idDetallePedidos" => $_POST['idDetallePedidos'],
            ];
            $resp = CancelacionController::ctrAprobarCancelacion($datosPost);
            echo json_encode($resp);
        }
    }

    public function ajaxRechazarCancelacion()
    {
        if (isset($_POST['idDetallePedidos'])) {
            $datosPost = [
                "idDetallePedidos" => $_POST['idDetallePedidos'],
            ];
            $resp = CancelacionController::ctrRechazarCancelacion($datosPost);
            echo json_encode($resp);
        }
    }


}

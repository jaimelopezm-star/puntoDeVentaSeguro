<?php

require_once "../brules/historialPedidos.controller.php";
require_once "../database/mesa.model.php";


$ajaxMesa = new AjaxMesa();

switch ($_GET["funct"]) {
    case 'ajaxConfirmarPlatilloM':
        $ajaxMesa->ajaxConfirmarPlatilloM();
        break;

        case 'ajaxVaciarPedidosEstatus4':
            $ajaxMesa->ajaxVaciarPedidosEstatus4();
            break;
    
    default:
        echo ":(";
        break;
}

class AjaxMesa
{

    public function ajaxEliminarPlaNoConf()
    {
        $respuesta = array();
    
        if (isset($_POST['idDetallePedidos'])) {
            $datosPost = [
                "idDetallePedidos" => $_POST['idDetallePedidos'],
            ];
    
            $resp = MesaController::ctrEliminarPlaNoConf($datosPost);
    
            if ($resp["success"] == "1") {
                $respuesta = array(
                    "success" => true,
                    "msg" => "ok",
                );
            } else {
                $respuesta = array(
                    "success" => false,
                    "msg" => "error",
                );
            }
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "No se proporcionó idDetallePedidos",
            );
        }
    
        echo json_encode($respuesta);
        return $respuesta;
    }
    
    public function ajaxConfirmarM()
    {
        $respuesta = array();
    
        if (isset($_POST['idPedido'])) {
            $datosPost = [
                "idPedido" => $_POST['idPedido'],
            ];
    
            $resp = MesaController::ctrConfirmarM($datosPost);
    
            if ($resp["success"] == "1") {
                $respuesta = array(
                    "success" => true,
                    "msg" => "ok",
                );
            } else {
                $respuesta = array(
                    "success" => false,
                    "msg" => "error",
                );
            }
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "No se proporcionó idPedido",
            );
        }
    
        echo json_encode($respuesta);
        return $respuesta;
    }

    public function ajaxVaciarPedidosEstatus4() {
        $respuesta = HistorialPedidosController::ctrVaciarPedidosEstatus4();

        if ($respuesta["success"]) {
            echo json_encode(array("success" => true, "msg" => "Pedidos eliminados correctamente."));
        } else {
            echo json_encode(array("success" => false, "msg" => "Error al eliminar los pedidos."));
        }
    }
}
    


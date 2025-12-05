<?php

require_once "../brules/impresiones.controller.php";
require_once "../database/impresiones.model.php";

$ajaxImpresiones = new AjaxImpresiones();

// Se usa 'funct' en lugar de 'action'
switch ($_GET["funct"]) {
    case 'ajaxGetPendientes':
        $ajaxImpresiones->ajaxGetPendientes();
        break;

    case 'ajaxMarcarImpreso':
        $ajaxImpresiones->ajaxMarcarImpreso();
        break;

    case 'ajaxCrearImpresion':
        $ajaxImpresiones->ajaxCrearImpresion();
        break;

    default:
        echo json_encode(["success" => false, "msg" => "Funci¨®n desconocida"]);
        break;
}

class AjaxImpresiones
{
    public function ajaxGetPendientes()
    {
        $pendientes = ImpresionesController::ctrObtenerPendientes();
        echo json_encode($pendientes);
    }

    public function ajaxMarcarImpreso()
    {
        if (isset($_GET["id"])) {
            $ok = ImpresionesController::ctrMarcarImpreso($_GET["id"]);
            if ($ok) {
                echo json_encode(["success" => true]);
            } else {
                echo json_encode(["success" => false, "msg" => "No se pudo marcar"]);
            }
        } else {
            echo json_encode(["success" => false, "msg" => "Falta id"]);
        }
    }

    public function ajaxCrearImpresion()
    {
        if (isset($_GET["idPedido"]) && isset($_GET["numCopias"])) {
            $ok = ImpresionesController::ctrCrearImpresion($_GET["idPedido"], $_GET["numCopias"]);
            if ($ok) {
                echo json_encode(["success" => true]);
            } else {
                echo json_encode(["success" => false, "msg" => "No se pudo crear"]);
            }
        } else {
            echo json_encode(["success" => false, "msg" => "Falta idPedido o numCopias"]);
        }
    }
}

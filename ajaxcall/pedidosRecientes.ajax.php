<?php

require_once "../brules/pedidosRecientes.controller.php";
require_once "../database/pedidosRecientes.model.php";


$ajaxPedidosRecientes = new AjaxPedidosRecientes();

switch ($_GET["funct"]) {

    case 'ajaxObtenerPedidosRecientes':
        $ajaxPedidosRecientes->ajaxObtenerPedidosRecientes();
        break;
    case 'ajaxActualizarEstatusImpresion':
        $ajaxPedidosRecientes->ajaxActualizarEstatusImpresion();
        break;

    case 'ajaxImprimirComandaCompleta':
        $ajaxPedidosRecientes->ajaxImprimirComandaCompleta();
        break;

    case 'ajaxImprimirComandaReciente':
        $ajaxPedidosRecientes->ajaxImprimirComandaReciente();
        break;
    
   case 'ajaxObtenerMesas':
        $ajaxPedidosRecientes->ajaxObtenerMesas();
        break;

    case 'ajaxObtenerMesasOcupadas':
        $ajaxPedidosRecientes->ajaxObtenerMesasOcupadas();
        break;

    case 'ajaxObtenerMeserosHoy':
        $ajaxPedidosRecientes->ajaxObtenerMeserosHoy();
        break;

    case 'ajaxAsignarMesa':
        $ajaxPedidosRecientes->ajaxAsignarMesa();
        break;
        
    case 'ajaxObtenerMeserosHoy':
        $ajaxPedidosRecientes->ajaxObtenerMeserosHoy();
        break;

    case 'ajaxAsignarMesa':
        $ajaxPedidosRecientes->ajaxAsignarMesa();
        break;
    
    default:
        echo ":((aaa";
        break;
}

class AjaxPedidosRecientes
{
    public function ajaxObtenerPedidosRecientes() {
        $estatus = 1; // Pedidos en estado "1" (solicitados)
        $respuesta = PedidosRecientesController::ctrMostrarPedidosRecientesM($estatus);
        
        echo json_encode([
            'success' => true,
            'data' => $respuesta
        ]);
    }

    public function ajaxActualizarEstatusImpresion() {
        $datosPost = [
            "idPedido" => $_POST['idPedido']
        ];
    
        $respuesta = array();
        $resp = PedidosRecientesController::ctrActualizarEstatusImpresion($datosPost);
    
        if ($resp["success"]) {
            $respuesta = array(
                "success" => true,
                "msg" => "Estatus de impresi贸n actualizado correctamente"
            );
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "Error al actualizar el estatus de impresi贸n"
            );
        }
    
        echo json_encode($respuesta);
    }

    public function ajaxImprimirComandaCompleta() {
        if (isset($_POST['idPedido'])) {
            $idPedido = $_POST['idPedido'];
            //$respuesta = PedidosRecientesController::ctrImprimirArchivoPostComanda($idPedido);
            $rutaComandaReciente = "https://marymar.comandaperfecta.online/comandas/comanda_$idPedido.escpos";
            $numCopias = 1;
            $tipo = "comanda";
                
            $generarImpresion = ImpresionesModel::mdlCrearImpresion($rutaComandaReciente, $numCopias, $tipo);
            
            echo json_encode($generarImpresion);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "ID del pedido no proporcionado.",
            ]);
        }
    }
    
    public function ajaxImprimirComandaReciente() {
        if (isset($_POST['idPedido'])) {
            $idPedido = $_POST['idPedido'];
            //$respuesta = PedidosRecientesController::ctrImprimirArchivoPostComandaReciente($idPedido);
            $rutaComandaReciente = "https://marymar.comandaperfecta.online/comandas/comandaR_$idPedido.escpos";
            $numCopias = 1;
            $tipo = "comanda";
            $generarImpresion = ImpresionesModel::mdlCrearImpresion($rutaComandaReciente, $numCopias, $tipo);
            echo json_encode($generarImpresion);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "ID del pedido no proporcionado.",
            ]);
        }
    }

    public function ajaxObtenerMesas() {
        $respuesta = PedidosRecientesController::ctrObtenerMesas();
        echo json_encode($respuesta);
    }

    public function ajaxObtenerMesasOcupadas() {
        $respuesta = PedidosRecientesController::ctrMostrarEstadoMesa();
        echo json_encode($respuesta);
    }

    public function ajaxObtenerMeserosHoy() {
        $respuesta = PedidosRecientesController::ctrObtenerMeserosHoy();
        #var_dump($respuesta);exit();
        echo json_encode($respuesta);
    }
    
    public function ajaxAsignarMesa() {
        if (isset($_POST['idPedido'], $_POST['idMesa'], $_POST['idMesero'])) {
            $idPedido = $_POST['idPedido'];
            $idMesa = $_POST['idMesa'];
            $idMesero = $_POST['idMesero'];
            $respuesta = PedidosRecientesController::ctrAsignarMesa($idPedido, $idMesa, $idMesero);
            echo json_encode($respuesta);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Datos incompletos para asignar la mesa.",
            ]);
        }
    }
    
    

}
?>


<?php

require_once "../brules/platillosPedidosRecientes.controller.php";
//require_once "../database/PedidosRecientes.model.php";
require_once "../database/platillosPedidosRecientes.model.php";


$ajaxPlatillosPedidosRecientes = new AjaxPlatillosPedidosRecientes();

switch ($_GET["funct"]) {

    case 'ajaxObtenerPedidosSeleccionados':
        $ajaxPlatillosPedidosRecientes->ajaxObtenerPedidosSeleccionados();
        break;

    default:
        echo ":(((";
        break;
}

class AjaxPlatillosPedidosRecientes
{
    public function ajaxObtenerPedidosSeleccionados() {
        if (!isset($_POST['idPedidos']) || empty($_POST['idPedidos'])) {
            echo json_encode(["error" => "No se enviaron pedidos."]);
            return;
        }
    
        $idPedidos = json_decode($_POST['idPedidos'], true);
    
        if (!is_array($idPedidos) || empty($idPedidos)) {
            echo json_encode(["error" => "Datos de pedidos inválidos."]);
            return;
        }
    
        $platillos = [];
        foreach ($idPedidos as $idPedido) {
            $resultado = PlatillosPedidosRecientesController::ctrObtenerPlatillosPorPedido($idPedido);
            #var_dump($resultado);exit();
            if ($resultado) {
                foreach ($resultado as $platillo) {
                    $platillo['idPedido'] = $idPedido;
                    $platillos[] = $platillo;
                }
            }
        }
    
        echo json_encode($platillos);
    }
    

    
    
    

}


<?php
require_once "../brules/pedidoRapido.controller.php";
require_once "../database/pedidoRapido.model.php";

$ajaxPedidosRapido = new AjaxPedidosRapido();

switch ($_GET["funct"]) {
    case 'ajaxGuardarPedidoRapido':
        $ajaxPedidosRapido->ajaxGuardarPedidoRapido();
        break;

    case 'ajaxConfirmarPlatilloPedRapido':
        $ajaxPedidosRapido->ajaxConfirmarPlatilloPedRapido();
        break;

    case 'ajaxConfirmarImpresionRapido':
        $ajaxPedidosRapido->ajaxConfirmarImpresionRapido();
        break;

    case 'ajaxEditarPedidoEstatus1Rapido':
        $ajaxPedidosRapido->ajaxEditarPedidoEstatus1Rapido();
        break;

    case 'ajaxActualizarPedidoRapido':
        $ajaxPedidosRapido->ajaxActualizarPedidoRapido();
        break;



    default:
        echo "Función no reconocida.";
        break;
}

class AjaxPedidosRapido {
    public function ajaxActualizarPedidoRapido() {
        $datosPost = [
            "idPedido" => $_POST['idPedido'],
            "idPedidoRaiz" => $_POST['idPedidoRaiz'],
            "nombre" => $_POST['nombre'],
        ];
    
        $respuesta = PedidosControllerRapido::ctrActualizarPedidoRapido($datosPost);
        echo json_encode($respuesta);
    }
    

    public function ajaxGuardarPedidoRapido() {
        // Verificar si se envían los IDs
        $ids = isset($_POST['ids']) && !empty($_POST['ids']) ? explode(',', $_POST['ids']) : [];
        
        $datosPost = [
            "nombre" => $_POST['nombre'],
            "idMesa" => 0,
            "idUsuario" => $_POST['idUsuario'],
            "idPedido" => 0,
            "ids" => $ids, // Añadir el array de IDs solo si existen
        ];
        
        $respuesta = PedidosControllerRapido::ctrGuardarPedidoRapido($datosPost);
        echo json_encode($respuesta);
    }

    public function ajaxConfirmarPlatilloPedRapido() {
        $datosPost = [
            "idDetallePedidos" => $_POST['idDetallePedidos'],
            "pedidoId" => $_POST['idPedido'],
            "idPedido" => $_POST['idPedidoRaiz'], //este es el idPedido raiz
            "idPlatillo" => $_POST['idPlatillo']
            
        ];

        $respuesta = PedidosControllerRapido::ctrConfirmarPlatilloPedRapido($datosPost);
        echo json_encode($respuesta);
    }
    
    public function ajaxConfirmarImpresionRapido()
    {
        if (isset($_POST['idPedido'])) {
            $data = [
                "idPedido" => $_POST['idPedido']
            ];
    
            $respuesta = PedidosControllerRapido::ctrConfirmarImpresionRapido($data);
    
            // Ahora, `respuesta` tiene el formato esperado
            echo json_encode($respuesta);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Faltan parámetros para confirmar la impresión."
            ]);
        }
    }
    

    public function ajaxEditarPedidoEstatus1Rapido()
    {
        $datosPost = [
        "idPedido"=>$_POST['idPedido'],
        ];
        //var_dump($datosPost);exit();
        

        $resp = PedidosControllerRapido::ctrEditarPedidoEstatus1Rapido($datosPost);

        if ($resp) {
            echo json_encode(["success" => true ]);
        } else {
            echo json_encode(["success" => false, "msg" => "No se actualizo "]);
        }
       
    }

    
    

   
}
?>

<?php
require_once "../brules/pedidos.controller.php";
require_once "../database/pedidos.model.php";

$ajaxPedidos = new AjaxPedidos();

switch ($_GET["funct"]) {
    case 'ajaxGuardarPedido':
        $ajaxPedidos->ajaxGuardarPedido();
        break;

    case 'ajaxConfirmarPlatillo':
        $ajaxPedidos->ajaxConfirmarPlatillo();
        break;

    case 'ajaxConfirmarPlatilloPed':
        $ajaxPedidos->ajaxConfirmarPlatilloPed();
        break;

    case 'ajaxObtenerPedidosConfirmados':
        $ajaxPedidos->ajaxObtenerPedidosConfirmados();
        break;

    case 'ajaxObtenerPedido':
        $ajaxPedidos->ajaxObtenerPedido();
        break;

    case 'ajaxAgregarPlatilloPedido':
        $ajaxPedidos->ajaxAgregarPlatilloPedido();
        break;

    case 'ajaxActualizarPedido':
        $ajaxPedidos->ajaxActualizarPedido();
        break;

    case 'ajaxConfirmarImpresion':
        $ajaxPedidos->ajaxConfirmarImpresion();
        break;

    case 'ajaxConfirmarArchivoImpresion':
        $ajaxPedidos->ajaxConfirmarArchivoImpresion();
        break;

    case 'actualizarCantidad':
        $ajaxPedidos->ajaxActualizarCantidad();
        break;

    case 'actualizarComentario':
        $ajaxPedidos->ajaxActualizarComentario();
        break;

        
        
        

    default:
        echo "Función no reconocida.";
        break;
}

class AjaxPedidos {
    public function ajaxActualizarPedido() {
        $datosPost = [
            "idPedido" => $_POST['idPedido'],
            "idPedidoRaiz" => $_POST['idPedidoRaiz'],
            "nombre" => $_POST['nombre'],
            "telefono" => $_POST['telefono'],
            "tipoEntrega" => $_POST['tipoEntrega'],
            "direccion" => $_POST['direccion'],
            "horaEntrega" => $_POST['horaEntrega']
        ];
    
        $respuesta = PedidosController::ctrActualizarPedido($datosPost);
        echo json_encode($respuesta);
    }
    

    public function ajaxGuardarPedido() {
        // Verificar si se envían los IDs
        $ids = isset($_POST['ids']) && !empty($_POST['ids']) ? explode(',', $_POST['ids']) : [];
        
        $datosPost = [
            "nombre" => $_POST['nombre'],
            "telefono" => $_POST['telefono'],
            "tipoEntrega" => $_POST['tipoEntrega'],
            "direccion" => $_POST['direccion'],
            "horaEntrega" => $_POST['horaEntrega'],
            "idMesa" => 0,
            "idUsuario" => $_POST['idUsuario'],
            "idPedido" => 0,
            "ids" => $ids, // Añadir el array de IDs solo si existen
        ];
        
        $respuesta = PedidosController::ctrGuardarPedido($datosPost);
        echo json_encode($respuesta);
    }
    
    

    

    public function ajaxConfirmarPlatillo() {
        $datosPost = [
            "idDetallePedidos" => $_POST['idDetallePedidos'],
            "pedidoId" => $_POST['pedidoId']
        ];

        $respuesta = PedidosController::ctrConfirmarPlatillo($datosPost);
        echo json_encode($respuesta);
    }

    public function ajaxConfirmarPlatilloPed() {
        $datosPost = [
            "idDetallePedidos" => $_POST['idDetallePedidos'],
            "pedidoId" => $_POST['idPedido'],
            "idPedido" => $_POST['idPedidoRaiz'], //este es el idPedido raiz
            "idPlatillo" => $_POST['idPlatillo']
            
        ];

        $respuesta = PedidosController::ctrConfirmarPlatilloPed($datosPost);
        echo json_encode($respuesta);
    }

    public function ajaxObtenerPedidosConfirmados() {
        $respuesta = PedidosController::ctrObtenerPedidosConfirmados();
        echo json_encode($respuesta);
    }
    
    public function ajaxObtenerPedido() {
        $idPedido = $_POST['idPedido'];
        $respuesta = PedidosController::ctrObtenerPedido($idPedido);
        echo json_encode($respuesta);
    }

    public function ajaxAgregarPlatilloPedido()
    {
        $datosPost = [
        "idPlatillo"=>$_POST['idPlatillo'],
        "cantidad"=>$_POST['cantidad'],
        "precioPlatillo"=>$_POST['precioPlatillo'],
        "comentarios"=>$_POST['comentarios'],
        "idUsuario"=>$_POST['idUsuario'],
        "idMesa"=>$_POST['idMesa'],
        "unidadMedida"=>$_POST['unidadMedida'], // Agregar unidad de medida
        "idPedido"=>$_POST['idPedido'],
        "idDatos_pedido"=>$_POST['idDatos_pedido'],

        ];
        
               
        $respuesta = array();
        $resp = PedidosController::ctrAgregarPlatilloPedido($datosPost);
    
        if (isset($resp["success"]) && $resp["success"] === true) {
            echo json_encode([
                "success" => true,
                "idDetalle" => $resp["idDetallePedido"], // para usar en frontend
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Error al agregar el detalle del pedido.",
            ]);
        }
       
    }


    public function ajaxConfirmarImpresion()
    {
        if (isset($_POST['idPedido'])) {
            $data = [
                "idPedido" => $_POST['idPedido']
            ];
    
            $respuesta = PedidosController::ctrConfirmarImpresion($data);
    
            // Ahora, `respuesta` tiene el formato esperado
            echo json_encode($respuesta);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Faltan parámetros para confirmar la impresión."
            ]);
        }
    }

    public function ajaxConfirmarRegistroImpreso()
    {
        if (isset($_POST['idDetallePedidos']) && isset($_POST['idPedido'])) {
            $data = [
                "idDetallePedidos" => $_POST['idDetallePedidos'],
                "idPedido" => $_POST['idPedido']
            ];
    
            $respuesta = PedidosController::ctrConfirmarRegistroImpreso($data);
    
            echo json_encode($respuesta);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Faltan parámetros para confirmar el registro impreso."
            ]);
        }
    }

    public function ajaxConfirmarArchivoImpresion()
    {
        if (isset($_POST['idPedido'])) {
            $data = [
                "idPedido" => $_POST['idPedido']
            ];
    
            $respuesta = PedidosController::ctrConfirmarArchivoImpresion($data);
    
            // Ahora, `respuesta` tiene el formato esperado
            echo json_encode($respuesta);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Faltan parámetros para confirmar la impresión."
            ]);
        }
    }

    public function ajaxActualizarCantidad() {
    $idDetalle = $_POST["idDetalle"];
    $cambio = floatval($_POST["cambio"]);
    $nuevaCantidad = floatval($_POST["nuevaCantidad"]);
    $nuevoPrecioT = floatval($_POST["nuevoPrecioT"]);
    $unidadMedida = $_POST["unidadMedida"] ?? 'U';

    $respuesta = PedidosController::ctrActualizarCantidadPlatillo(
        $idDetalle, 
        $cambio,
        $nuevaCantidad,
        $nuevoPrecioT,
        $unidadMedida
    );

    echo json_encode([
        "success" => $respuesta,
        "nuevaCantidad" => $nuevaCantidad,
        "nuevoPrecioT" => $nuevoPrecioT
    ]);
}

    public function ajaxActualizarComentario() {
        $idDetalle = $_POST['idDetalle'];
        $nuevoComentario = $_POST['nuevoComentario'];
    
        $resultado = PedidosController::ctrActualizarComentario($idDetalle, $nuevoComentario);
    
        echo json_encode([
            "success" => $resultado
        ]);

    }

    
}
?>

<?php

require_once "../brules/inventario.controller.php";
require_once "../database/inventario.model.php";

$ajaxInventario = new AjaxInventario();

switch ($_GET["funct"]) {
    case 'ajaxAgregarProductoInventario':
        $ajaxInventario->ajaxAgregarProductoInventario();
        break;
    
    case 'ajaxSumarProductoInventario':
        $ajaxInventario->ajaxSumarProductoInventario();
        break;

    case 'ajaxRestarProductoInventario':
        $ajaxInventario->ajaxRestarProductoInventario();
        break;

    case 'ajaxVerHistorialInventario':
        $ajaxInventario->ajaxVerHistorialInventario();
        break;

    case 'ajaxEditarProductoInventario':
        $ajaxInventario->ajaxEditarProductoInventario();
        break;

    case 'ajaxObtenerProductoInventario':
        $ajaxInventario->ajaxObtenerProductoInventario();
        break;

    case 'ajaxEliminarProductoInventario':
        $ajaxInventario->ajaxEliminarProductoInventario();
        break;


    default:
        echo "Función no reconocida.";
        break;
}

class AjaxInventario {
    public function ajaxAgregarProductoInventario() {
        $respuesta = array();

        if (isset($_POST['nombre'])) {
            $datosPost = [
                "nombre" => $_POST['nombre'],
                "categoria" => $_POST['categoria'],
                "cantidad" => $_POST['cantidad'],
                "unidadM" => $_POST['unidadM'],
                "descripcion" => $_POST['descripcion'],
                "esMenu" => $_POST['esMenu'] // Recibimos el valor 1 o 0
            ];

            $resp = InventarioController::ctrAgregarProductoInventario($datosPost);

            if ($resp["success"] == true) {
                $respuesta = array(
                    "success" => true,
                    "msg" => "Producto agregado correctamente"
                );
            } else {
                $respuesta = array(
                    "success" => false,
                    "msg" => "Error al agregar el producto",
                    "error" => $resp["error"]
                );
            }
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "No se proporcionaron los datos del producto"
            );
        }

        echo json_encode($respuesta);
        return $respuesta;
    }

    public function ajaxSumarProductoInventario() {
        if (isset($_POST['idInventario'], $_POST['cantidad'])) {
            $idInventario = $_POST['idInventario'];
            $cantidad = $_POST['cantidad'];
            $idUsuario = $_POST['idUsuario'];

            $respuesta = InventarioController::ctrSumarProductoInventario($idInventario, $cantidad, $idUsuario);

            echo json_encode($respuesta);
        } else {
            echo json_encode(['success' => false, 'msg' => 'Datos incompletos']);
        }
    }

    public function ajaxRestarProductoInventario() {
        if (isset($_POST['idInventario'], $_POST['cantidad'], $_POST['idUsuario'], $_POST['motivo'], $_POST['comentario'])) {
            $idInventario = $_POST['idInventario'];
            $cantidad = $_POST['cantidad'];
            $idUsuario = $_POST['idUsuario'];
            $motivo = $_POST['motivo'];
            $comentario = $_POST['comentario'];
    
            $respuesta = InventarioController::ctrRestarProductoInventario($idInventario, $cantidad, $idUsuario, $motivo, $comentario);
    
            echo json_encode($respuesta);
        } else {
            echo json_encode(['success' => false, 'msg' => 'Datos incompletos']);
        }
    }
    

    public function ajaxEditarProductoInventario() {
        if (isset($_POST['idProducto'])) {
            $datosPost = [
                "idProducto" => $_POST['idProducto'],
                "nombre" => $_POST['nombre'],
                "categoria" => $_POST['categoria'],
                "unidadM" => $_POST['unidadM'],
                "descripcion" => $_POST['descripcion']
            ];
    
            $respuesta = InventarioController::ctrEditarProductoInventario($datosPost);
    
            echo json_encode($respuesta);
        } else {
            echo json_encode(['success' => false, 'msg' => 'Datos incompletos']);
        }
    }

    public function ajaxObtenerProductoInventario() {
        if (isset($_POST['idProducto'])) {
            $idProducto = $_POST['idProducto'];
            $respuesta = InventarioController::ctrObtenerProductoInventario($idProducto);
    
            if ($respuesta) {
                echo json_encode([
                    'success' => true,
                    'producto' => $respuesta
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'msg' => 'No se encontró el producto con el ID proporcionado.'
                ]);
            }
        } else {
            echo json_encode(['success' => false, 'msg' => 'ID de producto no proporcionado']);
        }
    }

    public function ajaxEliminarProductoInventario() {
        if (isset($_POST['idProducto'])) {
            $idProducto = $_POST['idProducto'];
            $respuesta = InventarioController::ctrEliminarProductoInventario($idProducto);
    
            echo json_encode($respuesta);
        } else {
            echo json_encode(['success' => false, 'msg' => 'ID de producto no proporcionado']);
        }
    }

    public function ajaxVerHistorialInventario() {
        if (isset($_POST['idInventario'])) {
            $idInventario = $_POST['idInventario'];
        
            $respuesta = InventarioController::ctrVerHistorialInventario($idInventario);
    
            // Verificar si hay registros y responder en consecuencia
            if (!empty($respuesta)) {
                echo json_encode(['success' => true, 'data' => $respuesta]);
            } else {
                echo json_encode(['success' => true, 'data' => []]);
            }
        } else {
            echo json_encode(['success' => false, 'msg' => 'ID de Inventario no proporcionado']);
        }
    }
    
    
}

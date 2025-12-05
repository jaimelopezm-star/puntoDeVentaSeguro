<?php

require_once "../brules/mesa.controller.php";
require_once "../database/mesa.model.php";


$ajaxMesa = new AjaxMesa();

switch ($_GET["funct"]) {

    case 'ajaxAgregarPlatilloMesa':
        $ajaxMesa->ajaxAgregarPlatilloMesa();
        break;  

    case 'ajaxEditarPlatilloMesa':
        $ajaxMesa->ajaxEditarPlatilloMesa();
        break;  
    
    case 'ajaxConfirmarPlatillo':
        $ajaxMesa->ajaxConfirmarPlatillo();
        break; 
        
    case 'ajaxEliminarPlaNoConf':
        $ajaxMesa->ajaxEliminarPlaNoConf();
        break; 

    case 'eliminarPlatilloMesa':
        $ajaxMesa->ajaxEliminarPlatilloMesa();
        break;  

    case 'ajaxConfirmarM':
        $ajaxMesa->ajaxConfirmarM();
        break;
        
    case 'ajaxConfirmarPlatilloM':
        $ajaxMesa->ajaxConfirmarPlatilloM();
        break;

    case 'ajaxSolicitarCancelacion':
        $ajaxMesa->ajaxSolicitarCancelacion();
        break;

    case 'ajaxObtenerMesasConPedidos':
        $ajaxMesa->ajaxObtenerMesasConPedidos();
        break;

    case 'ajaxVerificarIdPedido':
        $ajaxMesa->ajaxVerificarIdPedido();
        break;

    case 'ajaxConfirmarImpresion':
        $ajaxMesa->ajaxConfirmarImpresion();
        break;

    case 'ajaxConfirmarCreacionArchivo':
        $ajaxMesa->ajaxConfirmarCreacionArchivo();
        break;

    case 'ajaxConfirmarRegistroImpreso':
        $ajaxMesa->ajaxConfirmarRegistroImpreso();
        break;
    case 'obtenerPedidosFiltrados':
        $ajaxMesa->obtenerPedidosFiltrados();
        break;

    case 'ajaxEditarPedidoEstatus1':
        $ajaxMesa->ajaxEditarPedidoEstatus1();
        break; 
    
    case 'ajaxVerificarMesa':
        $ajaxMesa->ajaxVerificarMesa();
        break; 

    case 'ajaxVerificarNumComensales':
        $ajaxMesa->ajaxVerificarNumComensales();
        break;

    case 'ajaxAumentarNumComensales':
        $ajaxMesa->ajaxAumentarNumComensales();
        break;
        


    case 'ajaxCrearMesa':
        $ajaxMesa->ajaxCrearMesa();
        break; 
	
	
    case 'ajaxVerificarInventarioCompleto':
	$ajaxMesa->ajaxVerificarInventarioCompleto();
	break; 


    

    case 'getCancellationRequests':
        $ajaxMesa->ajaxGetCancellationRequests();
        break;
    
    default:
        echo ":(";
        break;
}

class AjaxMesa
{
    public function ajaxAgregarPlatilloMesa()
    {
        $datosPost = [
        "idPlatillo"=>$_POST['idPlatillo'],
        "cantidad"=>$_POST['cantidad'],
        "precioPlatillo"=>$_POST['precioPlatillo'],
        "comentarios"=>$_POST['comentarios'],
        "idUsuario"=>$_POST['idUsuario'],
        "idMesa"=>$_POST['idMesa'],
        // "idPedido"=>$_POST['idPedido'],

        ];
        
               
        $respuesta = array();
        $resp = MesaController::ctrAgregarPlatilloMesa($datosPost);

        #print_r($resp);exit();
        if($resp["success"]=="1"){
            #print_r("entroaa");exit();
          $respuesta = array(
            "success" => true,  
            "msg" => "ok",
            "idDetalle" => $resp["id"],
            "idPedido" => $resp["idPedido"], // Aquí puedes agregar el id del pedido si es necesario
             // Accedemos al 'id' que devolvió el modelo
          );
          echo json_encode($respuesta);
          $respuesta = json_encode($respuesta);
          return $respuesta;
        } 
       
    }


    //     echo json_encode($respuesta);
    // }

    public function ajaxEditarPlatilloMesa()
    {
        $datosPost = [
        "idDetallePedidos"=>$_POST['idDetallePedidos'],
        "cantidad"=>$_POST['cantidad'],
        "comentarioPlatillo"=>$_POST['comentarioPlatillo'],
        "cantidad"=>$_POST['cantidad'],
        ];
        
               
        $respuesta = array();
        $resp = MesaController::ctrEditarPlatilloMesa($datosPost);
        #var_dump($resp);exit();
        #print_r($resp);exit();
        if($resp["success"]=="1"){
            #print_r("entroaa");exit();
          $respuesta = array(
            "success" => true,  
            "msg" => "ok",
          );
          echo json_encode($respuesta);
          $respuesta = json_encode($respuesta);
          return $respuesta;
        } 
       
    }

    /**
     * Eliminar PLATILLO Mesa
     */
    public function ajaxEliminarPlatilloMesa()
    {
        $datosPost = [
                "idDetallePedidos"=>$_POST['idDetallePedidos'],
        ];
    

        $respuesta = array();
        $resp = MesaController::ctrEliminarPlatilloMesa($datosPost);
        if($resp["success"]==1){
          $respuesta = array(
            "success" => true,
            "msg" => "ok",
          );
          echo json_encode($respuesta);
          $respuesta = json_encode($respuesta);
          return $respuesta;
        } 
       
    }

 public function ajaxConfirmarPlatillo()
    {
        $respuesta = array();

        // Verificar que los campos obligatorios estén presentes
        if (isset($_POST['idDetallePedidos']) && isset($_POST['idPedido'])) {
            $datosPost = [
                "idDetallePedidos" => $_POST['idDetallePedidos'],
                "idPedido" => $_POST['idPedido'],
            ];

            // Agregar numComensales solo si está presente y no está vacío
            if (isset($_POST['numComensales']) && $_POST['numComensales'] !== '') {
                $datosPost["numComensales"] = $_POST['numComensales'];
            }

            // Llama a la función del Controller que ahora solo confirma estatus y reduce inventario
            $resp = MesaController::ctrConfirmarPlatilloFinal($datosPost);

            if ($resp["success"]) {
                $respuesta = array(
                    "success" => true,
                    "msg" => "ok",
                );
            } else {
                // Propagamos el error si algo falla en la confirmación o reducción (no por inventario insuficiente global)
                $respuesta = array(
                    "success" => false,
                    "msg" => $resp["msg"],
                );
            }
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "No se proporcionó idDetallePedidos o idPedido.",
            );
        }

        echo json_encode($respuesta);
        return $respuesta;
    }

    
    public function ajaxConfirmarImpresion()
    {
        if (isset($_POST['idPedido'])) {
            $data = [
                "idPedido" => $_POST['idPedido']
            ];
    
            $respuesta = MesaController::ctrConfirmarImpresion($data);
    
            // Ahora, `respuesta` tiene el formato esperado
            echo json_encode($respuesta);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Faltan parámetros para confirmar la impresión."
            ]);
        }
    }

    public function ajaxConfirmarCreacionArchivo()
    {
        if (isset($_POST['idPedido'])) {
            $data = [
                "idPedido" => $_POST['idPedido']
            ];
    
            $respuesta = MesaController::ctrConfirmarCreacionArchivo($data);
    
            // Ahora, `respuesta` tiene el formato esperado
            echo json_encode($respuesta);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Faltan parámetros para confirmar la impresión."
            ]);
        }
    }

    public function ajaxVerificarNumComensales()
    {
        $respuesta = array();

        if (isset($_POST['idPedido'])) {
            $idPedido = $_POST['idPedido'];

            // Obtener el valor actual de numComensales
            $numComensales = MesaModel::mdlObtenerNumComensales("pedido", $idPedido);

            if ($numComensales !== false) {
                $respuesta = array(
                    "success" => true,
                    "numComensales" => $numComensales['numComensales'],
                );
            } else {
                $respuesta = array(
                    "success" => false,
                    "msg" => "Error al obtener el número de comensales",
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

    public function ajaxConfirmarRegistroImpreso()
{
    if (isset($_POST['idDetallePedidos']) && isset($_POST['idPedido'])) {
        $data = [
            "idDetallePedidos" => $_POST['idDetallePedidos'],
            "idPedido" => $_POST['idPedido']
        ];

        $respuesta = MesaController::ctrConfirmarRegistroImpreso($data);

        echo json_encode($respuesta);
    } else {
        echo json_encode([
            "success" => false,
            "msg" => "Faltan parámetros para confirmar el registro impreso."
        ]);
    }
}

    


    public function ajaxConfirmarPlatilloM()
    {
        $respuesta = array();
    
        if (isset($_POST['idDetallePedidos'])) {
            $datosPost = [
                "idDetallePedidos" => $_POST['idDetallePedidos'],
                
            ];
    
            $resp = MesaController::ctrConfirmarPlatilloM($datosPost);
    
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
    
    
    public function ajaxSolicitarCancelacion()
{
    if (isset($_POST['idDetallePedidos'])) {
        $datosPost = [
            "idDetallePedidos" => $_POST['idDetallePedidos'],
        ];

        $resp = MesaController::ctrSolicitarCancelacion($datosPost);

        if ($resp["success"] == 1) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false]);
        }
    }
}

public function ajaxGetCancellationRequests()
{
    $count = MesaController::ctrGetCancellationRequests();
    echo json_encode(['count' => $count]);
}
    

public function ajaxObtenerMesasConPedidos()
{
    $mesas = MesaController::ctrObtenerMesasConPedidos();
    echo json_encode([
        'success' => true,
        'mesas' => $mesas
    ]);
}

public function ajaxVerificarIdPedido()
{
    if (isset($_POST['idPedido'])) {
        $idPedido = $_POST['idPedido'];
        $respuesta = MesaController::ctrVerificarIdPedido($idPedido);

        if ($respuesta["success"]) {
            echo json_encode($respuesta);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Error al verificar el id del pedido."
            ]);
        }
    } else {
        echo json_encode([
            "success" => false,
            "msg" => "No se proporcionó idPedido."
        ]);
    }
}


public function obtenerPedidosFiltrados()
    {
        $pedidos = MesaController::ctrObtenerPedidosFiltrados();
        #var_dump($pedidos);exit();
        if ($pedidos) {
            echo json_encode(["success" => true, "pedidos" => $pedidos]);
        } else {
            echo json_encode(["success" => false, "msg" => "No se encontraron pedidos."]);
        }
       
    }

    public function ajaxEditarPedidoEstatus1()
    {
        $datosPost = [
        "idPedido"=>$_POST['idPedido'],
        ];
        //var_dump($datosPost);exit();
        

        $resp = MesaController::ctrEditarPedidoEstatus1($datosPost);

        if ($resp) {
            echo json_encode(["success" => true ]);
        } else {
            echo json_encode(["success" => false, "msg" => "No se actualizo "]);
        }
       
    }

    public function ajaxVerificarMesa() {
        if (isset($_POST['numMesa'])) {
            $numMesa = $_POST['numMesa'];
            $respuesta = MesaController::ctrVerificarMesa($numMesa);
            echo json_encode($respuesta);
        } else {
            echo json_encode(["success" => false, "msg" => "Número de mesa no proporcionado."]);
        }
    }

    public function ajaxCrearMesa() {
        if (isset($_POST['numMesa'])) {
            $numMesa = $_POST['numMesa'];
            $respuesta = MesaController::ctrCrearMesa($numMesa);
            echo json_encode($respuesta);
        }
    }
    
    public function ajaxAumentarNumComensales()
{
    $respuesta = array();

    if (isset($_POST['idPedido']) && isset($_POST['cantidad'])) {
        $idPedido = $_POST['idPedido'];
        $cantidad = intval($_POST['cantidad']); // Convertir a entero

        // Llamar al controlador para aumentar numComensales
        $resp = MesaController::ctrAumentarNumComensales($idPedido, $cantidad);

        if ($resp["success"]) {
            $respuesta = array(
                "success" => true,
                "msg" => "Número de comensales aumentado correctamente.",
            );
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "Error al aumentar el número de comensales.",
            );
        }
    } else {
        $respuesta = array(
            "success" => false,
            "msg" => "No se proporcionó idPedido o cantidad.",
        );
    }

    echo json_encode($respuesta);
    return $respuesta;
}



    // Nueva función para la verificación global de inventario
    public function ajaxVerificarInventarioCompleto() {
        $respuesta = array();

        if (isset($_POST['idPedido']) && isset($_POST['idsDetallePedidos'])) {
            $idPedido = $_POST['idPedido'];
            // Decodificar el JSON de IDs que viene desde JavaScript
            $idsDetallePedidos = json_decode($_POST['idsDetallePedidos'], true);

            if (!is_array($idsDetallePedidos) || empty($idsDetallePedidos)) {
                echo json_encode(["success" => false, "msg" => "IDs de detalle de pedidos inválidos."]);
                return;
            }

            // Llama a la nueva función del Controller para verificar el inventario de todos los platillos
            $resp = MesaController::ctrVerificarInventarioMultiple($idsDetallePedidos, $idPedido);

            if ($resp["success"]) {
                $respuesta = ["success" => true, "msg" => "Inventario suficiente."];
            } else {
                // Propagar el mensaje de error específico desde el Controller
                $respuesta = ["success" => false, "msg" => $resp["msg"]];
            }
        } else {
            $respuesta = ["success" => false, "msg" => "Datos incompletos para la verificación de inventario."];
        }

        echo json_encode($respuesta);
        return $respuesta;
    }

}
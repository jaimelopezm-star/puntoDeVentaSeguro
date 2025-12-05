<?php

require_once "../brules/platillos.controller.php";
require_once "../database/platillos.model.php";


$ajaxProductos = new AjaxProductos();

switch ($_GET["funct"]) {

    case 'guardarPlatillo':
        $ajaxProductos->guardarPlatillo();
        break;  

    case 'editarPlatillo':
        $ajaxProductos->editarPlatillo();
        break;  
    
    case 'infoPlatilloById':
        $ajaxProductos->infoPlatilloById();
        break; 

    case 'eliminarPlatillo':
        $ajaxProductos->ajaxEliminarPlatillo();
        break;  

    case 'activarDesactivarPlatillo':
        $ajaxProductos->ajaxActivarDesactivarPlatillo();
        break;  

    
    default:
        echo ":(";
        break;
}

class AjaxProductos
{
    public function guardarPlatillo()
    {
        $datosPost = [
        "nombre"=>$_POST['nombre'],
        "precio"=>$_POST['precio'],
        "categoria"=>$_POST['categoria'],
        "descripcion"=>$_POST['descripcion'],
        ];
        
               
        $respuesta = array();
        $resp = PlatillosController::ctrAgregarPlatillo($datosPost);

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

    public function infoPlatilloById()
    {

        $respuesta = array();

        if (isset($_POST["idPlatillo"]) && $_POST["idPlatillo"] != "" && $_POST["idPlatillo"] > 0) {

            $item = "idPlatillo";
            $valor = $_POST["idPlatillo"];


            $resp = PlatillosController::ctrInfoUserById($item, $valor);

            $respuesta = array(
                "success" => true,
                "msg" => "ok",
                "data" => $resp
            );
        } else {

            $respuesta = array(
                "success" => false,
                "msg" => "No se recibieron los datos necesarios"
            );
        }



        echo json_encode($respuesta);
    }

    public function editarPlatillo()
    {
        $datosPost = [
        "nombre"=>$_POST['nombre'],
        "precio"=>$_POST['precio'],
        "categoria"=>$_POST['categoria'],
        "descripcion"=>$_POST['descripcion'],
        "idplatillos"=>$_POST['idplatillos'],
        ];
        
               
        $respuesta = array();
        $resp = PlatillosController::ctrEditarPlatillo($datosPost);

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
     * Eliminar PLATILLO
     */
    public function ajaxEliminarPlatillo()
    {
        $datosPost = [
                "idPlatillo"=>$_POST['idPlatillo'],
        ];
    

        $respuesta = array();
        $resp = PlatillosController::ctrEliminarPlatillo($datosPost);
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

    public function ajaxActivarDesactivarPlatillo()
    {

        $respuesta = array();

        if (
            isset($_POST["estadoPlatillo"]) &&
            $_POST["estadoPlatillo"] != "" &&
            isset($_POST["idPlatillo"]) &&
            $_POST["idPlatillo"] != ""
        ) {
            $datosPost = [
                "estadoPlatillo"=>$_POST['estadoPlatillo'],
                "idPlatillo"=>$_POST['idPlatillo'],
                ];

                
                       
                $respuesta = array();
                $resp = PlatillosController::ctrActivarDesactivarPlatillo($datosPost);
        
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
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "No se recibieron los datos necesarios"
            );
        }

        echo json_encode($respuesta);
    }



}


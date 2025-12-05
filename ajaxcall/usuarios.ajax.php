<?php

require_once "../brules/usuarios.controller.php";
require_once "../database/usuarios.model.php";
require_once "../brules/roles.controller.php";
require_once "../database/roles.model.php";


$ajaxUsuarios = new AjaxUsuarios();

switch ($_GET["funct"]) {
    //Agregar User
    case 'agregarUsuarios':
        $ajaxUsuarios->ajaxAgregarUsuarios();
        break;

    //Activate or Desactivate User
    case 'activarDesactivarUsuario':
        $ajaxUsuarios->ajaxActivarUsuario();
        break;

        //Get data user
    case 'datosUsuario':
        $ajaxUsuarios->ajaxDatosUsuario();
        break;

        //Get data user by Id
    case 'infoUserById':
        $ajaxUsuarios->ajaxInfoUserById();
        break;

        //Editar usuario user by Id
    case 'editarUsuario':
        $ajaxUsuarios->ajaxEditarUsuario();
        break;   
    


        //Validate if email exists
    case 'validarEmail':
        $ajaxUsuarios->ajaxValidarEmail();
        break;
    case 'roles':
        $ajaxUsuarios->ajaxRoles();
        break;

    case 'eliminarUsuario':
        $ajaxUsuarios->ajaxEliminarUsuario();
        break;

    default:
        echo ":(";
        break;
}

class AjaxUsuarios
{

     /**
     * Agregar Usuarios
     */
    public function ajaxAgregarUsuarios()
    {

        if (isset($_FILES['foto']) && !empty($_FILES['foto']['name'])) {

            $datosPost = [
                "nombreUsuario"=>$_POST['nuevoNombre'],
                "email"=>$_POST['nuevoEmail'],
                "password"=>$_POST['nuevoPassword'],
                "idRol"=>$_POST['nuevoRol'],
                "idUsuario"=>$_POST['idUsuario'],
                "foto" => $_FILES['foto'],
                
                
                ];
        }else{
            //echo "no trae foto";
            $datosPost = [
                "nombreUsuario"=>$_POST['nuevoNombre'],
                "email"=>$_POST['nuevoEmail'],
                "password"=>$_POST['nuevoPassword'],
                "idRol"=>$_POST['nuevoRol'],
                "idUsuario"=>$_POST['idUsuario'],
        ];
        }

        $respuesta = array();
        
        $resp = UsuariosController::ctrAgregarUsuario($datosPost);

        #print_r($resp);exit();
        if($resp["msg"]=="ok"){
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
     * Get User Data
     */
    public function ajaxDatosUsuario()
    {

        $respuesta = array();

        if (isset($_POST["idUsuario"]) && $_POST["idUsuario"] != "" && $_POST["idUsuario"] > 0) {

            $item = "idUsuario";
            $valor = $_POST["idUsuario"];

            $resp = UsuariosController::ctrMostrarUsuarios($item, $valor);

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

    
    /**
     * Get User Data
     */
    public function ajaxInfoUserById()
    {

        $respuesta = array();

        if (isset($_POST["idUsuario"]) && $_POST["idUsuario"] != "" && $_POST["idUsuario"] > 0) {

            $item = "idUsuario";
            $valor = $_POST["idUsuario"];

            $resp = UsuariosController::ctrInfoUserById($item, $valor);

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

        /**
     * Activate or Desactivate User
     */
    public function ajaxActivarUsuario()
    {

        $respuesta = array();

        if (
            isset($_POST["estadoUsuario"]) &&
            $_POST["estadoUsuario"] != "" &&
            isset($_POST["idUsuario"]) &&
            $_POST["idUsuario"] != ""
        ) {
            $tabla = "usuarios";

            $item1 = "estatusUsuario";
            $valor1 = $_POST["estadoUsuario"];

            $item2 = "idUsuario";
            $valor2 = $_POST["idUsuario"];

            $data = UsuariosModel::mdlActualizarUsuario($tabla, $item1, $valor1, $item2, $valor2);

            $respuesta = array(
                "success" => true,
                "msg" => "ok",
                "data" => $data
            );
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "No se recibieron los datos necesarios"
            );
        }

        echo json_encode($respuesta);
    }


    

    //==================================================
    //     REVISAR SI EL USUARIO YA ESTA REGISTRADO
    //==================================================

    public function ajaxValidarEmail()
    {

        $respuesta = array();

        if (isset($_POST["email"]) && $_POST["email"] != "") {
            
            $item = "email";
            $valor = $_POST["email"];

            $resp = UsuariosController::ctrMostrarUsuarios($item, $valor);

            if ($resp) {
                $respuesta = array(
                    "success" => true,
                    "msg" => "ok",
                    "data" => $resp
                );
            } else {
                $respuesta = array(
                    "success" => false,
                    "msg" => "No se encontro el usuario"
                );
            }

        }else{
            $respuesta = array(
                "success" => false,
                "msg" => "No se recibieron los datos necesarios"
            );
        }
        
        echo json_encode($respuesta);
    }
    public function ajaxRoles()
    {
        $respuesta = array();
        $resp = rolesController::ctrMostrar(null, null);
        $respuesta = array(
            "success" => true,
            "msg" => "ok",
            "data" => $resp
        );
        echo json_encode($respuesta);
    }

     /**
     * EditarUsuario
     */
    public function ajaxEditarUsuario()
    {

        if (isset($_FILES['foto']) && !empty($_FILES['foto']['name'])) {
        $datosPost = [
                        "idUsuario"=>$_POST['idUsuario'],
                        "nombreUsuario"=>$_POST['nombreUsuario'],
                        "password"=> isset($_POST['password']) ? $_POST['password'] : "",
                        "idRol"=>$_POST['idRol'],
                    
                        "foto" => $_FILES['foto'],
                        "idFotosUsuarios" => $_POST['idFotosUsuarios'],
                        
                        
                ];
            }else{
                $datosPost = [
                    //echo "no trae documento";
                        "idUsuario"=>$_POST['idUsuario'],
                        "nombreUsuario"=>$_POST['nombreUsuario'],
                        "password"=> isset($_POST['password']) ? $_POST['password'] : "",
                        "idRol"=>$_POST['idRol'],

                ];
            }

        $respuesta = array();
        $resp = UsuariosController::ctrEdit($datosPost);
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

    /**
     * Eliminar Usuario
     */
    public function ajaxEliminarUsuario()
    {
        if (isset($_POST['foto'])) {
            //print_r("entro con foto");
        $datosPost = [
                        "idUsuario"=>$_POST['idUsuario'],
                        "foto" => $_POST['foto'],
                        "idFotosUsuarios" => $_POST['idFotosUsuarios'],
                        
                        
                ];
            }else{
                //print_r("entro SIN foto");
                $datosPost = [
                    //echo "no trae documento";
                        "idUsuario"=>$_POST['idUsuario'],

                ];
            }

        $respuesta = array();
        $resp = UsuariosController::ctrEliminarUsuario($datosPost);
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

   
}


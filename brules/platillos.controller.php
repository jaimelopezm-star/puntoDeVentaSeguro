<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/platillos.model.php';

class PlatillosController{

    public static function ctrMostrarPlatillosController($item, $valor)
    {

        $tabla = "platillos";

        $respuesta = PlatillosModel::mdlMotrarPlatillos($tabla, $item, $valor);

        return $respuesta;
    }

    public static function ctrMostrarCatPlatillosController($item, $valor)
    {

        $tabla = "categoria_platillo";

        $respuesta = PlatillosModel::mdlMotrarCatPlatillos($tabla, $item, $valor);

        return $respuesta;
    }

    public static function ctrAgregarPlatillo($data)
    {

        $tabla = "platillos";

        $respuesta = PlatillosModel::mdlAgregarPlatillo($tabla, $data);

        return $respuesta;
    }

    public static function ctrEditarPlatillo($data)
    {

        $tabla = "platillos";

        $respuesta = PlatillosModel::mdlEditarPlatillo($tabla, $data);


        return $respuesta;
    }

    public static function ctrInfoUserById($item, $valor)
    {

        $tabla = "platillos";

        $respuesta = PlatillosModel::mdlInfoUserById($tabla, $item, $valor);

        return $respuesta;
    }

    public static function ctrEliminarPlatillo($data)
    {
      if(!empty($data)){

          $tabla = "platillos";
          $respuestaEliminar = PlatillosModel::mdlEliminarPlatillo($tabla, $data);
            #var_dump($respuestaActualizar);
          if ($respuestaEliminar == "ok") {
            $resp = array(
                "success" => true,
                "msg" => "ok",
              );
            return $resp;
            
          }
            $resp = array(
              "success" => false,
              "msg" => "No se pudo eliminar",
            );
          return $resp;
          }
        
    }

    public static function ctrActivarDesactivarPlatillo($data)
    {

        $tabla = "platillos";

        $respuesta = PlatillosModel::mdlActivarDesactivarPlatillo($tabla, $data);


        return $respuesta;
    }

    public static function ctrMostrarPlatillosByIdPedidos($item, $valor)
    {

        $tabla = "platillos";

        $respuesta = PlatillosModel::mdlMotrarPlatillos($tabla, $item, $valor);

        return $respuesta;
    }


}
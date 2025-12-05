<?php

class rolesController
{
    /**
     * Get users or user
     */
    public static function ctrMostrar($item,$valor)
    {
        $tabla = "roles";
        $respuesta = rolesModel::mdlMostra($tabla,$item,$valor);
        return $respuesta;
    }
    public static function ctrCrear($data)
        {
          if(!empty($data)){
            if (
                preg_match("/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/", $data["unidad"])
            ) {
              $tabla = "roles";
              $respuesta = unidadesMedidaModel::mdlCrear($tabla, $data);
                $resp = array(
                  "success" => true,
                  "msg" => "ok",
                );
                return $resp;
              }
            }
            return false;
        }
        public static function ctrEdit($data)
        {
          if(!empty($data)){
            if (
                preg_match("/^[a-zA-Z0-9ñÑáéíóúÁÉÍÓÚ ]+$/", $data["unidad"])
            ) {
              $tabla = "roles";
              $respuesta = unidadesMedidaModel::mdlEditar($tabla, $data);
                $resp = array(
                  "success" => true,
                  "msg" => "ok",
                );
              return $resp;
              }
            }
        }
        public static function eliminar($data)
        {
          if(!empty($data)){
              $tabla = "roles";
              $respuesta = unidadesMedidaModel::mdlBorrar($tabla, $data);
                $resp = array(
                  "success" => true,
                  "msg" => "ok",
                );
              return $resp;
            }
            return false;
        }
}
?>
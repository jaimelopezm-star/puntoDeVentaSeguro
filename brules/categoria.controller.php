<?php

class catCategoriaController
{

    public static function getAll($item,$valor){
        $tabla = "categoria_platillo";

        $respuesta = catCategoriaModel::getAllDb($tabla, $item, $valor);
        #print_r($respuesta);exit();

        return $respuesta;

        #var_dump($respuesta);exit();
        #print_r($respuesta);exit();
    }

}

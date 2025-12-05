<?php
$dirname = dirname(__DIR__);
include_once $dirname.'/database/platillosPedidosRecientes.model.php';
//include_once $dirname.'/brules/platillosPedidosRecientes.controller.php';
//require_once $dirname . '/vendor/autoload.php';



class PlatillosPedidosRecientesController{

        public static function ctrObtenerPlatillosPorPedido($idPedido) {
            return PlatillosPedidosRecientesModel::mdlObtenerPlatillosPorPedido($idPedido);
            
        }
}



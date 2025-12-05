<?php  
$dirname = dirname(__DIR__);
include_once $dirname.'/database/catPlatillos.model.php';

class CategoriasController {
    public static function ctrMostrarCategorias($item, $valor) {
        $tabla = "categoria_platillo";
        return CategoriasModel::mdlMostrarCategorias($tabla, $item, $valor);
    }

    public static function ctrAgregarCategoria($data) {
        $tabla = "categoria_platillo";
        return CategoriasModel::mdlAgregarCategoria($tabla, $data);
    }

    public static function ctrEditarCategoria($data) {
        $tabla = "categoria_platillo";
        return CategoriasModel::mdlEditarCategoria($tabla, $data);
    }

    public static function ctrEliminarCategoria($id) {
        $tabla = "categoria_platillo";
        return CategoriasModel::mdlEliminarCategoria($tabla, $id);
    }
}
?>
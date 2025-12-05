<?php  
class CatInventarioController {
    public static function ctrMostrarCategorias($item, $valor) {
        $tabla = "categoria_inventario";
        return CategoriaInventarioModel::mdlMostrarCategorias($tabla, $item, $valor);
    }

    public static function ctrAgregarCategoria($data) {
        $tabla = "categoria_inventario";
        return CategoriaInventarioModel::mdlAgregarCategoria($tabla, $data);
    }

    public static function ctrEditarCategoria($data) {
        $tabla = "categoria_inventario";
        return CategoriaInventarioModel::mdlEditarCategoria($tabla, $data);
    }

    public static function ctrEliminarCategoria($id) {
        $tabla = "categoria_inventario";
        return CategoriaInventarioModel::mdlEliminarCategoria($tabla, $id);
    }

    public static function ctrMostrarUnidadMedida($id) {
        $tabla = "cat_unidad_medida";
        return CategoriaInventarioModel::mdlMostrarUnidadMedida($tabla);
    }
}
?>

<?php  

require_once "../brules/catInventario.controller.php";
require_once "../database/catInventario.model.php";


$ajaxCategorias = new AjaxCatInventario();

switch ($_GET["funct"]) {
    case 'agregarCategoria':
        $ajaxCategorias->agregarCategoria();
        break;
    case 'editarCategoria':
        $ajaxCategorias->editarCategoria();
        break;
    case 'eliminarCategoria':
        $ajaxCategorias->eliminarCategoria();
        break;
    case 'obtenerCategoria':
        $ajaxCategorias->obtenerCategoria();
        break;
}

class AjaxCatInventario {
    public function agregarCategoria() {
        $data = ["nombre" => $_POST["nombre"]];
        $response = CatInventarioController::ctrAgregarCategoria($data);
        echo json_encode(["success" => $response == "ok"]);
    }

    public function editarCategoria() {
        $data = [
            "idCategoria" => $_POST["idCategoria"],
            "nombre" => $_POST["nombre"],
        ];
        $response = CatInventarioController::ctrEditarCategoria($data);
        echo json_encode(["success" => $response == "ok"]);
    }

    public function eliminarCategoria() {
        $id = $_POST["idCategoria"];
        $response = CatInventarioController::ctrEliminarCategoria($id);
        echo json_encode(["success" => $response == "ok"]);
    }

    public function obtenerCategoria() {
        $id = $_POST["idCategoria"];
        $response = CatInventarioController::ctrMostrarCategorias("idcategoria_inventario", $id);
        echo json_encode(["success" => true, "data" => $response]);
    }
}
?>

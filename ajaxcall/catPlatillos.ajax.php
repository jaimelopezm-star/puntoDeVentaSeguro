<?php  

require_once "../brules/catPlatillos.controller.php";
require_once "../database/catPlatillos.model.php";

$ajaxCategorias = new AjaxCategorias();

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

class AjaxCategorias {
    public function agregarCategoria() {
        $data = ["nombre" => $_POST["nombre"]];
        $response = CategoriasController::ctrAgregarCategoria($data);
        echo json_encode(["success" => $response == "ok"]);
    }

    public function editarCategoria() {
        $data = [
            "idCategoria" => $_POST["idCategoria"],
            "nombre" => $_POST["nombre"],
        ];
        $response = CategoriasController::ctrEditarCategoria($data);
        echo json_encode(["success" => $response == "ok"]);
    }

    public function eliminarCategoria() {
        $id = $_POST["idCategoria"];
        $response = CategoriasController::ctrEliminarCategoria($id);
        echo json_encode(["success" => $response == "ok"]);
    }

    public function obtenerCategoria() {
        $id = $_POST["idCategoria"];
        $response = CategoriasController::ctrMostrarCategorias("idCategoria_Platillo", $id);
        echo json_encode(["success" => true, "data" => $response]);
    }
}
?>
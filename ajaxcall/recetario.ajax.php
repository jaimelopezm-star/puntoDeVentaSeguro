<?php

require_once "../brules/recetario.controller.php";
require_once "../database/recetario.model.php";

$ajaxRecetario = new AjaxRecetario();

switch ($_GET["funct"]) {
    case 'ajaxGuardarReceta':
        $ajaxRecetario->ajaxGuardarReceta();
        break;
    case 'ajaxObtenerInsumos':
        $ajaxRecetario->ajaxObtenerInsumos();
        break;
    case 'ajaxObtenerRecetas':
        $ajaxRecetario->ajaxObtenerRecetas();
        break;
    case 'ajaxEliminarReceta':
        $ajaxRecetario->ajaxEliminarReceta();
        break;
    case 'ajaxObtenerReceta':
        $ajaxRecetario->ajaxObtenerReceta();
        break;
    case 'ajaxActualizarReceta':
        $ajaxRecetario->ajaxActualizarReceta();
        break;
    case 'ajaxObtenerUnidades':
        $ajaxRecetario->ajaxObtenerUnidades();
        break;
    case 'ajaxBuscarPlatillos':
        $ajaxRecetario->ajaxBuscarPlatillos();
        break;
    case 'ajaxObtenerUnidadesCompatibles':
        $ajaxRecetario->ajaxObtenerUnidadesCompatibles();
        break;

        
    default:
        echo ":( .....";
        break;
}

class AjaxRecetario
{
    public function ajaxGuardarReceta()
    {
        $platillo = $_POST['platillo'];
        $insumos = $_POST['insumo'];
        $cantidades = $_POST['cantidad'];
        $unidades = $_POST['unidad'];

        $respuesta = RecetarioController::ctrGuardarReceta($platillo, $insumos, $cantidades, $unidades);

        echo json_encode($respuesta);
    }

    public function ajaxObtenerInsumos()
    {
        $respuesta = RecetarioController::ctrObtenerInsumos();
        echo json_encode($respuesta);
    }

    public function ajaxObtenerRecetas()
    {
        $respuesta = RecetarioController::ctrObtenerRecetas();
        echo json_encode($respuesta);
    }

    public function ajaxEliminarReceta()
    {
        $id = $_POST['id'];
        $respuesta = RecetarioController::ctrEliminarReceta($id);
        echo json_encode($respuesta);
    }

    public function ajaxObtenerReceta()
    {
        $id = $_POST['id'];
        $respuesta = RecetarioController::ctrObtenerReceta($id);
        echo json_encode($respuesta);
    }

    public function ajaxActualizarReceta()
    {
        $id = $_POST['id'];
        $platillo = $_POST['idPlatilloEditar'];
        $insumos = $_POST['insumo'];
        $cantidades = $_POST['cantidad'];
        $unidades = $_POST['unidad'];

        $respuesta = RecetarioController::ctrActualizarReceta($id, $platillo, $insumos, $cantidades, $unidades);

        echo json_encode($respuesta);
    }

    public function ajaxObtenerUnidades()
    {
        $respuesta = RecetarioController::ctrObtenerUnidades();
        echo json_encode($respuesta);
    }

    public function ajaxBuscarPlatillos()
    {
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $respuesta = RecetarioController::ctrBuscarPlatillos($search);
        echo json_encode($respuesta);
    }

    public function ajaxObtenerUnidadesCompatibles()
    {
        $insumoId = $_POST['insumoId'];
        $respuesta = RecetarioController::ctrObtenerUnidadesCompatibles($insumoId);
        echo json_encode($respuesta);
    }
}

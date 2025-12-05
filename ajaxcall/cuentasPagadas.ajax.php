<?php
require_once "../brules/cuentasPagadas.controller.php";
require_once "../database/cuentasPagadas.model.php";

$ajaxCuentas = new AjaxCuentasPagadas();

switch ($_GET["funct"]) {
    case 'ajaxMostrarCuentasPagadas':
        $ajaxCuentas->ajaxMostrarCuentasPagadas();
        break;

    default:
        echo "Función no reconocida.";
        break;
}

class AjaxCuentasPagadas
{
    public function ajaxMostrarCuentasPagadas()
    {
        $filtro = isset($_POST['filtro']) ? $_POST['filtro'] : 'dia';
        $estatus = 4; // Estado para cuentas pagadas

        $respuesta = CuentasPagadasController::ctrMostrarCuentasPagadasPorFiltro($estatus, $filtro);
        #var_dump($respuesta);

        if ($respuesta) {
            echo json_encode([
                "success" => true,
                "data" => $respuesta
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "Error al obtener cuentas pagadas"
            ]);
        }
    }


}

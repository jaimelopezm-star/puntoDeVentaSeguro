<?php
require_once "../brules/historialGastos.controller.php";
require_once "../database/historialGastos.model.php";

$ajaxHistorialGastos = new AjaxHistorialGastos(); // Cambié esto

switch ($_GET["funct"]) {
    case 'ajaxMostrarHistorialGastos':
        $ajaxHistorialGastos->ajaxMostrarHistorialGastos();
        break;

    case 'ajaxAgregarGasto':
        $ajaxHistorialGastos->ajaxAgregarGasto();
        break;
    
    case 'ajaxVaciarHistorialGastos':
        $ajaxHistorialGastos->ajaxVaciarHistorialGastos();
        break;    

    case 'ajaxEliminarGasto':
            $ajaxHistorialGastos->ajaxEliminarGasto();
            break;


    default:
        echo "Función no reconocida.";
        break;
}

class AjaxHistorialGastos {

    public function ajaxMostrarHistorialGastos() {
        $filtro = isset($_POST['filtro']) ? $_POST['filtro'] : 'dia';
        $respuesta = HistorialGastosController::ctrMostrarHistorialGastosPorFiltro($filtro);
        echo json_encode($respuesta);
    }

    public function ajaxAgregarGasto() {
            $gastoMonto = $_POST['gastoMontoH'];
            $gastoConcepto = $_POST['gastoConceptoH'];
    
            $respuesta = HistorialGastosController::ctrAgregarGastoH($gastoMonto, $gastoConcepto);
            echo json_encode($respuesta);
        
    }

    public function ajaxVaciarHistorialGastos() {
        $respuesta = HistorialGastosController::ctrVaciarHistorialGastos();
        if ($respuesta["success"]) {
            echo json_encode(array("success" => true, "msg" => "Historial de gastos vaciado correctamente."));
        } else {
            echo json_encode(array("success" => false, "msg" => "Error al vaciar el historial de gastos."));
        }
    }

    public function ajaxEliminarGasto() {
        $idGasto = $_POST['idGasto'];

        $respuesta = HistorialGastosController::ctrEliminarGasto($idGasto);
        if ($respuesta["success"]) {
            echo json_encode(array("success" => true, "msg" => "Registro eliminado correctamente."));
        } else {
            echo json_encode(array("success" => false, "msg" => "Error al eliminar el registro."));
        }
    
}
    

 

    


}

?>


<?php



?>

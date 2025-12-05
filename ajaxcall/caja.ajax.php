<?php
require_once "../brules/caja.controller.php";
require_once "../database/caja.model.php";
include_once $dirname.'/database/impresiones.model.php';
include_once $dirname.'/brules/impresiones.controller.php';

$ajaxCaja = new AjaxCaja();

switch ($_GET["funct"]) {

    case 'ajaxPedidosCerrados':
        $ajaxCaja->ajaxPedidosCerrados();
        break;  
    case 'ajaxGuardarCambios':
        $ajaxCaja->ajaxGuardarCambios();
        break; 

        case 'ajaxGuardarCambiosPed':
            $ajaxCaja->ajaxGuardarCambiosPed();
            break; 
        
    case 'ajaxGenerarPDFByidPedido':
        $ajaxCaja->ajaxGenerarPDFByidPedido();
        break; 

        case 'ajaxGenerarPDFByidPedidoPed':
            $ajaxCaja->ajaxGenerarPDFByidPedidoPed();
            break; 

    case 'ajaxSaldarCuenta':
        $ajaxCaja->ajaxSaldarCuenta();
        break; 

    case 'ajaxVerificarCajaAbierta':
        $ajaxCaja->ajaxVerificarCajaAbierta();
        break; 

    case 'ajaxAbrirCaja':
        $ajaxCaja->ajaxAbrirCaja();
        break; 

        case 'ajaxSolicitarCorteCaja':
            $ajaxCaja->ajaxSolicitarCorteCaja();
            break;
    
        case 'ajaxCerrarCaja':
            $ajaxCaja->ajaxCerrarCaja();
            break;

        case 'ajaxAgregarGasto':
            $ajaxCaja->ajaxAgregarGasto();
            break;

        case 'checkConfirmedAccounts':
            $ajaxCaja->checkConfirmedAccounts();
            break;

            case 'ajaxReimprimirTiket':
                $ajaxCaja->ajaxReimprimirTiket();
                break;

    case 'ajaxObtenerTiposPago':
        $ajaxCaja->ajaxObtenerTiposPago();
        break;

    default:
        echo ":( .....";
        break;
}

class AjaxCaja
{
    public function ajaxPedidosCerrados()
    {
        $respuesta = array();

        if (isset($_POST['idPedido'])) {
            $datosPost = [
                "idPedido" => $_POST['idPedido'],
            ];

            $resp = CajaController::ctrPedidosCerrados($datosPost);

            if ($resp["success"] == true) {
                $respuesta = array(
                    "success" => true,
                    "msg" => "ok",
                    "data" => $resp["data"]
                );
            } else {
                $respuesta = array(
                    "success" => false,
                    "msg" => "error",
                    "error" => $resp["error"]
                );
            }
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "No se proporcionó idPedido",
            );
        }

        echo json_encode($respuesta);
        return $respuesta;
    }

    // public function ajaxGuardarCambios() {
    //     $response = array('success' => false);
    //     try {
    //         $idPedido = $_POST['idPedido0'];
    //         $estatus = 3; // O el estatus que desees establecer
    //         $precioTotal = $_POST['totalPrecio'];
    
    //         // Actualizar pedido
    //         $resultPedido = CajaController::ctrActualizarPedido($idPedido, $estatus, $precioTotal);
    
    //         if ($resultPedido) {
    //             // Actualizar detalles del pedido
    //             foreach ($_POST as $key => $value) {
    //                 if (preg_match('/idDetallePedido(\d+)/', $key, $matches)) {
    //                     $index = $matches[1];
    //                     $idDetallePedido = $value;
    //                     $precioU = $_POST["precioUPlatillo$index"];
    //                     $precioT = $_POST["precioPlatillo$index"];
    
    //                     $resultDetalle = CajaController::ctrActualizarDetallePedido($idDetallePedido, $precioU, $precioT);
    
    //                     if (!$resultDetalle) {
    //                         $response['success'] = false;
    //                         break;
    //                     }
    //                 }
    //             }
    //             $response['success'] = true;
    //         } else {
    //             $response['success'] = false;
    //         }
    //     } catch (Exception $e) {
    //         $response['success'] = false;
    //     }
    
    //     echo json_encode($response);
    //     return;
    // }

    public function ajaxGuardarCambios() {
        $response = array('success' => false);
        try {
            $idPedido = $_POST['idPedido0'];
            $estatus = 3; // El estatus que deseas establecer
            $precioTotal = $_POST['totalPrecio'];
    
           
            // Contar la cantidad total de platillos cancelados (estatus 4)
            $totalCancelados = CajaController::ctrContarPlatillosCancelados($idPedido);
            //var_dump($totalCancelados);exit();
    
            // Actualizar pedido con el total cancelado como parámetro
            $resultPedido = CajaController::ctrActualizarPedido($idPedido, $estatus, $precioTotal, $totalCancelados);
            

            if ($resultPedido) {
                #var_dump("entro en que si jalo");exit();
                // Actualizar detalles del pedido
                foreach ($_POST as $key => $value) {
                    if (preg_match('/idDetallePedido(\d+)/', $key, $matches)) {
                        $index = $matches[1];
                        $idDetallePedido = $value;
                        $precioU = $_POST["precioUPlatillo$index"];
                        $precioT = $_POST["precioPlatillo$index"];
    
                        $resultDetalle = CajaController::ctrActualizarDetallePedido($idDetallePedido, $precioU, $precioT);
    
                        if (!$resultDetalle) {
                            $response['success'] = false;
                            break;
                        }
                    }
                }
                $response['success'] = true;
            } else {
                $response['success'] = false;
            }
        } catch (Exception $e) {
            $response['success'] = false;
        }
    
        echo json_encode($response);
        return;
    }

    public function ajaxGuardarCambiosPed() {
        $response = array('success' => false);
        try {
            $idPedido = $_POST['idPedidoPed0']; // Cambiado a idPedidoPed0
            $estatus = 3; // El estatus que deseas establecer
            $precioTotal = $_POST['totalPrecioPed']; // Cambiado a totalPrecioPed
    
            // Contar la cantidad total de platillos cancelados (estatus 4)
            $totalCancelados = CajaController::ctrContarPlatillosCancelados($idPedido);
            
    
            // Actualizar pedido con el total cancelado como parámetro
            $resultPedido = CajaController::ctrActualizarPedido($idPedido, $estatus, $precioTotal, $totalCancelados);
    
            if ($resultPedido) {
                // Actualizar detalles del pedido
                foreach ($_POST as $key => $value) {
                    if (preg_match('/idDetallePedidoPed(\d+)/', $key, $matches)) { // Cambiado a idDetallePedidoPed
                        $index = $matches[1];
                        $idDetallePedido = $value;
                        $precioU = $_POST["precioUPlatilloPed$index"]; // Cambiado a precioUPlatilloPed
                        $precioT = $_POST["precioPlatilloPed$index"];  // Cambiado a precioPlatilloPed
    
                        $resultDetalle = CajaController::ctrActualizarDetallePedido($idDetallePedido, $precioU, $precioT);
    
                        if (!$resultDetalle) {
                            $response['success'] = false;
                            break;
                        }
                    }
                }
                $response['success'] = true;
            } else {
                $response['success'] = false;
            }
        } catch (Exception $e) {
            $response['success'] = false;
        }
        //var_dump($response);exit();
    
        echo json_encode($response);
        return;
    }
    
    
    

     public function ajaxGenerarPDFByidPedido() {
        $response = array('success' => false);
        try {
            $idPedido = $_POST['idPedido0'];


            // Llamar a la función para generar el tiket 
            $pdfUrl = CajaController::ctrGenerarTiket($idPedido);

            
            if ($pdfUrl) {
                // Ejecutar la impresión
                $rutaComandaReciente = $pdfUrl['rutaRetornada'];
                $numCopias = 2;
                $tipo = "ticket";
                $generarImpresion = ImpresionesModel::mdlCrearImpresion($rutaComandaReciente, $numCopias, $tipo);
                $response['success'] = true;
                $response['pdfUrl'] = $pdfUrl;
            } else {
                $response['success'] = false;
            }
           
          
        } catch (Exception $e) {
            $response['success'] = false;
        }
    
        echo json_encode($response);
        return;
    }

   public function ajaxGenerarPDFByidPedidoPed() {
        $response = array('success' => false);
        try {
            $idPedido = $_POST['idPedido0'];
            


            // Llamar a la función para generar el tiket 
            $pdfUrl = CajaController::ctrGenerarTiket($idPedido);
            #var_dump("aaaa" .$pdfUrl);exit();
            
            if ($pdfUrl) {
                // Ejecutar la impresión
                $rutaComandaReciente = $pdfUrl['rutaRetornada'];
                $numCopias = 2;
                $tipo = "ticket";
                $generarImpresion = ImpresionesModel::mdlCrearImpresion($rutaComandaReciente, $numCopias, $tipo);
                $response['success'] = true;
                $response['pdfUrl'] = $pdfUrl;
            } else {
                $response['success'] = false;
            }
           
          
        } catch (Exception $e) {
            $response['success'] = false;
        }
    
        echo json_encode($response);
        return;
    }

    public function ajaxSaldarCuenta() {
        $response = array('success' => false);
        try {
            $idPedido = $_POST['idPedido'];
            $estatus = 4; // O el estatus que desees establecer
            $precioTotal = $_POST['precio_total'];
            $cambio = $_POST['cambio'];
            $cajaId = $_POST['idCaja'];
            $idCajero = $_POST['idUsuario'];
            $pagoCon = $_POST['PagoCon'];
            $idTipoPago = $_POST['idTipoPago'];

    
            // Actualizar pedido
            $resultPedido = CajaController::ctrActualizarPedidoF($idPedido, $estatus, $precioTotal, $cambio, $cajaId, $idCajero, $pagoCon, $idTipoPago);
    
            if ($resultPedido) {
                $response['success'] = true;
            } else {
                $response['success'] = false;
            }
        } catch (Exception $e) {
            $response['success'] = false;
        }
    
        echo json_encode($response);
        return;
    }

    public function ajaxVerificarCajaAbierta()
    {
        $respuesta = array();
    
        if (isset($_POST['idUsuario'])) {
            $datosPost = [
                "idUsuario" => $_POST['idUsuario'],
            ];
    
            $resp = CajaController::ctrVerificarCajaAbierta($datosPost);
    
            if (!empty($resp)) {
                $respuesta = array(
                    "success" => true,
                    "idCaja" => $resp[0]['idCaja'], // Suponiendo que `$resp` es un array de resultados"msg" => "ok",
                );
            } else {
                $respuesta = array(
                    "success" => false,
                    "msg" => "No hay caja abierta",
                );
            }
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "No se proporcionó idUsuario",
            );
        }
    
        echo json_encode($respuesta);
        return;
    }

    public function ajaxAbrirCaja()
    {
        $respuesta = array();

        if (isset($_POST['idCaja'])) {
            $datosPost = [
                "idCaja" => $_POST['idCaja'],
                "montoInicial" => $_POST['montoInicial'],
                "idUsuario" => $_POST['idUsuario'],

            ];

            #var_dump($datosPost);exit;

            $resp = CajaController::ctrAbrirCaja($datosPost);

            #var_dump($resp);exit;
            if ($resp.true) {
                $respuesta = array(
                    "success" => true,
                    "msg" => "ok",
                );
            } else {
                $respuesta = array(
                    "success" => false,
                    "msg" => "error",
                    "error" => $resp["error"]
                );
            }
        } else {
            $respuesta = array(
                "success" => false,
                "msg" => "No se proporcionó idPedido",
            );
        }

        echo json_encode($respuesta);
        return $respuesta;
    }

    public function ajaxSolicitarCorteCaja() {
        if (isset($_POST['idCaja'])) {
            $idCaja = $_POST['idCaja'];
            $respuesta = CajaController::ctrObtenerMontoTotalCaja($idCaja);

            if ($respuesta) {
                echo json_encode([
                    'success' => true,
                    'montoT' => $respuesta['montoT'],
                    'fechaApertura' => $respuesta['fechaApertura'],
                    'montoInicial' => $respuesta['montoInicial'],
                    'Ttarjeta' => $respuesta['Ttarjeta'],
                    'Ttransferencia' => $respuesta['Ttransferencia']
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'msg' => 'No se pudo obtener el monto total de la caja'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'msg' => 'ID de caja no proporcionado'
            ]);
        }
    }

    public function ajaxCerrarCaja() {
        if (isset($_POST['idCaja'], $_POST['idUsuario'], $_POST['montoEntregado'], $_POST['saldoFaltante'], $_POST['saldoSobrante'], $_POST['Ttarjeta'], $_POST['Ttransferencia'],)) {
            $idCaja = $_POST['idCaja'];
            $idUsuario = $_POST['idUsuario'];
            $montoEntregado = $_POST['montoEntregado'];
            $saldoFaltante = $_POST['saldoFaltante'];
            $saldoSobrante = $_POST['saldoSobrante'];
            $fechaApertura = $_POST['fechaApertura'];
            $montoInicial = $_POST['montoInicial'];
            $Ttarjeta = $_POST['Ttarjeta'];
            $Ttransferencia = $_POST['Ttransferencia'];

            //var_dump($idCaja, $idUsuario, $montoEntregado, $saldoFaltante, $saldoSobrante);exit();

            $respuesta = CajaController::ctrCerrarCaja($idCaja, $idUsuario, $montoEntregado, $saldoFaltante, $saldoSobrante, $fechaApertura, $montoInicial, $Ttarjeta, $Ttransferencia);

            echo json_encode([
                'success' => $respuesta['success'],
                'msg' => $respuesta['msg']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'msg' => 'Datos incompletos para cerrar la caja'
            ]);
        }
    }


    public function ajaxAgregarGasto() {
        if (isset($_POST['gastoMonto'], $_POST['gastoConcepto'], $_POST['cajaId'])) {
            $gastoMonto = $_POST['gastoMonto'];
            $gastoConcepto = $_POST['gastoConcepto'];
            $cajaId = $_POST['cajaId'];
            $idUsuarioGasto = $_POST['idUsuarioGasto'];


            $respuesta = CajaController::ctrAgregarGasto($gastoMonto, $gastoConcepto, $cajaId, $idUsuarioGasto);

            echo json_encode($respuesta);
        } else {
            echo json_encode(['success' => false, 'msg' => 'Datos incompletos']);
        }
    }

    
    public function checkConfirmedAccounts() {
        $estatus = 2; // Asume que el estatus 3 representa cuentas confirmadas
        $response = CajaController::ctrCuentasConfirmadas($estatus);
        echo json_encode($response);
        exit;
    }


    public function ajaxReimprimirTiket() {
        if (isset($_POST['idPedido'])) {
            $idPedido = $_POST['idPedido'];
            //$respuesta = CajaController::ctrReimprimirArchivoTiket($idPedido);
            $rutaComandaReciente = "https://marymar.comandaperfecta.online/brulestikets/tiket_$idPedido.escpos";
            $numCopias = 1;
            $tipo = "ticket";
            $generarImpresion = ImpresionesModel::mdlCrearImpresion($rutaComandaReciente, $numCopias, $tipo);
            echo json_encode($generarImpresion);
        } else {
            echo json_encode([
                "success" => false,
                "msg" => "ID del pedido no proporcionado.",
            ]);
        }
    }
    

    public function ajaxObtenerTiposPago() {
        $tiposPago = CajaController::ctrObtenerTiposPago();
        echo json_encode($tiposPago);
    }
}


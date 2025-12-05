<?php

require_once "conexion.php";


class CajaModel
{
    public static function mdlMostrarCaja($tabla)
    {
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                "SELECT *
                 FROM $tabla AS A"
            );
            if ($stmt->execute()) {
                return $stmt->fetchAll();
            } else {
                return $stmt->fetchAll();
            }

    }

    public static function mdlVerificarCajaAbierta($tabla, $idUsuario)
    {
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                "SELECT *
                 FROM $tabla AS A
                 WHERE idUsuario =:idUsuario AND estatus=1"
            );

            $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT); 

            if ($stmt->execute()) {
                return $stmt->fetchAll();
            } else {
                return $stmt->fetchAll();
            }

    }

    public static function mdlconsultaCaja($cajaId)
    {
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                "SELECT *
                 FROM caja AS A
                 WHERE A.idCaja =:idCaja"
            );
            $stmt->bindParam(":idCaja", $cajaId, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return $stmt->fetchAll();
            } else {
                return $stmt->fetchAll();
            }

    }


    public static function mdlCuentaSolicitada($estatus, $tabla)
    {
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                "SELECT A.*, B.nombreUsuario, DP.nombre
                FROM  $tabla AS A
                LEFT JOIN usuarios B ON A.idUsuario= B.idUsuario
                LEFT JOIN datos_pedido DP ON DP.idPedido = A.idPedido
                 
                 where A.estatus= $estatus"
            );
            if ($stmt->execute()) {
                return $stmt->fetchAll();
            } else {
                return $stmt->fetchAll();
            }

    }

    public static function mdlPedidosCerrados($tabla, $datos)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
        "SELECT A.*, B.precioPlatillo, B.cantidad, B.comentarioPlatillo, C.nombrePlatillo, B.precioPlatillo, B.precioT, B.idDetallePedidos, B.estatus as EstatusPlatillo
         FROM $tabla AS A
         LEFT JOIN detalle_pedidos B ON A.idPedido = B.idPedido
         LEFT JOIN platillos C ON B.idPlatillo= C.idplatillos
         WHERE A.estatus=2 and A.idPedido = :idPedido"
         );

        $stmt->bindParam(":idPedido", $datos['idPedido'], PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return [
                'success' => true,
                'data' => $stmt->fetchAll()
            ];
        } else {
            return [
                'success' => false,
                'error' => $stmt->errorInfo()
            ];
        }
    }

    public static function mdlActualizarDetallePedido($idDetallePedido, $precioU, $precioT) {
        
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE detalle_pedidos 
             SET precioPlatillo = :precioU, precioT = :precioT 
             WHERE idDetallePedidos = :idDetallePedido"
        );

        $stmt->bindParam(":precioU", $precioU, PDO::PARAM_STR);
        $stmt->bindParam(":precioT", $precioT, PDO::PARAM_STR);
        $stmt->bindParam(":idDetallePedido", $idDetallePedido, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public static function mdlActualizarPedido($idPedido, $estatus, $precioTotal, $totalCancelados) {
        $db = Conexion::conectar();
        // Establecer la zona horaria de Puebla, México
        date_default_timezone_set('America/Mexico_City');
        // Obtener la fecha y hora actuales
        $fechaImpresion = date('Y-m-d H:i:s'); // Formato: Año-Mes-Día Hora:Minuto:Segundo

        $stmt = $db->prepare(
            "UPDATE pedido 
             SET estatus = :estatus, 
                 precio_total = :precioTotal,
                 cancelados = $totalCancelados,
                 fechaImpresion = :fechaImpresion
             WHERE idPedido = :idPedido"
        );
    
        $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
        $stmt->bindParam(":precioTotal", $precioTotal, PDO::PARAM_STR);
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        $stmt->bindParam(":fechaImpresion", $fechaImpresion, PDO::PARAM_STR);



        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }
    

    public static function mdlActualizarPedidoF($idPedido, $estatus, $precioTotal, $cambio, $cajaId, $idCajero, $pagoCon, $idTipoPago) {
        $db = Conexion::conectar();
    date_default_timezone_set('America/Mexico_City');
    $fechaActual = date('Y-m-d H:i:s');
        $stmt = $db->prepare(
            "UPDATE pedido 
             SET estatus = :estatus, cambio = :cambio, fecha_pago = :fechaActual, idCajero = :idCajero, idCaja = :idCaja, pagoCon = :pagoCon, tipoPago = :idTipoPago 
             WHERE idPedido = :idPedido"
        );
    
        $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        $stmt->bindParam(":cambio", $cambio, PDO::PARAM_STR);
        $stmt->bindParam(":idCajero", $idCajero, PDO::PARAM_INT);
        $stmt->bindParam(":idCaja", $cajaId, PDO::PARAM_INT);
        $stmt->bindParam(":fechaActual", $fechaActual, PDO::PARAM_STR);
        $stmt->bindParam(":pagoCon", $pagoCon, PDO::PARAM_STR);
        $stmt->bindParam(":idTipoPago", $idTipoPago, PDO::PARAM_INT);

    
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }
    
    
    
    // Nueva funci贸n para obtener datos del pedido
    public static function mdlObtenerPedido($idPedido) {
        $db = Conexion::conectar();
        $stmt = $db->prepare("SELECT * FROM pedido as A
                            LEFT JOIN usuarios B ON A.idUsuario= B.idUsuario
                                WHERE idPedido = :idPedido");
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Nueva funci贸n para obtener los detalles del pedido
    public static function mdlObtenerDetallesPedido($idPedido) {
        $db = Conexion::conectar();
        $stmt = $db->prepare("  SELECT A.*, B.*, A.estatus as EstatusPlatillo 
                                FROM detalle_pedidos as A
                                LEFT JOIN platillos B ON A.idPlatillo= B.idplatillos
                             WHERE idPedido = :idPedido AND A.estatus = 1");
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function mdlObtenerDetallesPedidoCaja($idPedido) {
        $db = Conexion::conectar();
        $stmt = $db->prepare("  SELECT A.*, B.*, A.estatus as EstatusPlatillo 
                                FROM detalle_pedidos as A
                                LEFT JOIN platillos B ON A.idPlatillo= B.idplatillos
                                WHERE idPedido = :idPedido");
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //para los detalles del pedido no impreso 
    public static function mdlObtenerDetallesPedidoR($idPedido) {
        $db = Conexion::conectar();
        $stmt = $db->prepare("SELECT * FROM detalle_pedidos as A
                             LEFT JOIN platillos B ON A.idPlatillo= B.idplatillos
                             WHERE idPedido = :idPedido and impreso = 0");
        $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function mdlActualizarCaja( $montoTAC, $cajaId) {
        $db = Conexion::conectar();
        ##var_dump($montoTAC, $cajaId);exit();
        $stmt = $db->prepare(
            "UPDATE caja 
             SET montoT = :montoT 
             WHERE idCaja = :idCaja"
        );
    
       
        $stmt->bindParam(":montoT", $montoTAC, PDO::PARAM_STR);
        $stmt->bindParam(":idCaja", $cajaId, PDO::PARAM_INT);
    
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }


    public static function mdlAbrirCaja($data, $tabla) {

        $db = Conexion::conectar();
         // Establecer la zona horaria de Puebla, México
         date_default_timezone_set('America/Mexico_City');
         // Obtener la fecha y hora actuales
         $fechaApertura = date('Y-m-d H:i:s'); // Formato: Año-Mes-Día Hora:Minuto:Segundo


        $stmt = $db->prepare(
            "UPDATE $tabla 
             SET montoInicial = :montoInicial, idUsuario = :idUsuario, estatus=1, montoT = montoInicial, fechaApertura = :fechaApertura
             WHERE idCaja = :idCaja"
        );
    
       
        $stmt->bindParam(":montoInicial", $data['montoInicial'], PDO::PARAM_STR);
        $stmt->bindParam(":idCaja", $data['idCaja'], PDO::PARAM_STR);
        $stmt->bindParam(":idUsuario", $data['idUsuario'], PDO::PARAM_STR);
        $stmt->bindParam(":fechaApertura", $fechaApertura, PDO::PARAM_STR);

        #var_dump($data['idUsuario']);exit();

    
        if ($stmt->execute()) {
            return true;
        } else {
            return false;
        }
    }
    


        public static function mdlObtenerMontoTotalCaja($idCaja) {
            $db = Conexion::conectar();
            $stmt = $db->prepare("SELECT montoT, fechaApertura, montoInicial, Ttarjeta, Ttransferencia FROM caja WHERE idCaja = :idCaja");
            $stmt->bindParam(":idCaja", $idCaja, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    
        public static function mdlInsertarHistorialCaja($idCaja, $idUsuario, $montoEntregado, $saldoFaltante, $saldoSobrante, $fechaApertura, $montoInicial,  $Ttarjeta, $Ttransferencia) {
            $db = Conexion::conectar();
             // Establecer la zona horaria de Puebla, México
            date_default_timezone_set('America/Mexico_City');
            $fechaActual = date('Y-m-d H:i:s');
            $stmt = $db->prepare(
                "INSERT INTO historial_cajas (historial_idCaja, historial_idUsuario, historial_montoEntregado, historial_faltante, historial_sobrante, historial_fechaCierre, historial_fechaApertura, historial_montoInicial, historial_Ttarjeta, historial_Ttransferencia)
                SELECT idCaja, idUsuario, :montoEntregado, :saldoFaltante, :saldoSobrante, :fechaActual, :fechaApertura, :montoInicial, :Ttarjeta, :Ttransferencia
                FROM caja WHERE idCaja = :idCaja"
            );
    
            $stmt->bindParam(":idCaja", $idCaja, PDO::PARAM_INT);
            $stmt->bindParam(":montoEntregado", $montoEntregado, PDO::PARAM_STR);
            $stmt->bindParam(":saldoFaltante", $saldoFaltante, PDO::PARAM_STR);
            $stmt->bindParam(":saldoSobrante", $saldoSobrante, PDO::PARAM_STR);
            $stmt->bindParam(":fechaActual", $fechaActual, PDO::PARAM_STR);
            $stmt->bindParam(":fechaApertura", $fechaApertura, PDO::PARAM_STR);
            $stmt->bindParam(":montoInicial", $montoInicial, PDO::PARAM_STR);
            $stmt->bindParam(":Ttarjeta", $Ttarjeta, PDO::PARAM_STR);
            $stmt->bindParam(":Ttransferencia", $Ttransferencia, PDO::PARAM_STR);
            return $stmt->execute();
        }
    
        public static function mdlCerrarCaja($idCaja) {
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                "UPDATE caja SET estatus = 0, montoInicial = 0, montoT = 0,  Ttarjeta = 0, Ttransferencia = 0 WHERE idCaja = :idCaja"
            );
    
            $stmt->bindParam(":idCaja", $idCaja, PDO::PARAM_INT);
            return $stmt->execute();
        }


        public static function mdlInsertarGasto($gastoMonto, $gastoConcepto, $cajaId, $idUsuarioGasto) {
            $db = Conexion::conectar();
            
            date_default_timezone_set('America/Mexico_City');
            $fechaActual = date('Y-m-d H:i:s');
            
            $stmt = $db->prepare(
                "INSERT INTO gastos (gastos_monto, gastos_concepto, fecha, idUsuarioCaja, IdCaja) 
                 VALUES (:gastoMonto, :gastoConcepto, :fechaActual, :idUsuarioCaja, :IdCaja)"
            );
            $stmt->bindParam(":gastoMonto", $gastoMonto, PDO::PARAM_STR);
            $stmt->bindParam(":gastoConcepto", $gastoConcepto, PDO::PARAM_STR);
            $stmt->bindParam(":fechaActual", $fechaActual, PDO::PARAM_STR);
            $stmt->bindParam(":idUsuarioCaja", $idUsuarioGasto, PDO::PARAM_INT);
            $stmt->bindParam(":IdCaja", $cajaId, PDO::PARAM_INT);
        
            if ($stmt->execute()) {
                return $db->lastInsertId();
            } else {
                return false;
            }
        }
        
        public static function mdlActualizarCajaConGasto($cajaId, $idGasto, $gastoMonto) {
            $db = Conexion::conectar();
            $stmt = $db->prepare(
                "UPDATE caja 
SET 
    idGastos = :idGasto,  -- Sobrescribe el valor de idGastos con el nuevo idGasto
    montoT = montoT - :gastoMonto
WHERE 
    idCaja = :cajaId;"
            );
            $stmt->bindParam(":idGasto", $idGasto, PDO::PARAM_INT);
            $stmt->bindParam(":gastoMonto", $gastoMonto, PDO::PARAM_STR);
            $stmt->bindParam(":cajaId", $cajaId, PDO::PARAM_INT);
        
            return $stmt->execute();
        }


        /*LLamada para la notificacion de las cajas  */

        public static function mdlCuentasConfirmadas($tabla, $estatus) {
            $stmt = Conexion::conectar()->prepare(
                "SELECT COUNT(*) as total 
                FROM $tabla 
                WHERE estatus = :estatus"
            );
            $stmt->bindParam(":estatus", $estatus, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        

        public static function mdlObtenerDatosPedido($idPedido) {
            try {
                $db = Conexion::conectar();
                $stmt = $db->prepare("SELECT * FROM datos_pedido WHERE idPedido = :idPedido");
                $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
        
                if ($stmt->execute()) {
                    return $stmt->fetch(PDO::FETCH_ASSOC);
                } else {
                    return null; // Si no hay datos
                }
            } catch (Exception $e) {
                throw new Exception("Error al obtener datos del pedido: " . $e->getMessage());
            }
        }
        
        /*Esto es nuevo  */
        public static function mdlContarPlatillosCancelados($tabla, $idPedido) {
            $stmt = Conexion::conectar()->prepare("
                SELECT SUM(cantidad) AS totalCancelados
                FROM $tabla
                WHERE idPedido = :idPedido AND estatus = 4
            ");
            $stmt->bindParam(":idPedido", $idPedido, PDO::PARAM_INT);
            $stmt->execute();
        
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['totalCancelados'] ?? 0; // Retornar 0 si no hay registros
        }
        
        public static function mdlObtenerTiposPago() {
            $stmt = Conexion::conectar()->prepare("SELECT idcat_tipo_pago, nombre FROM cat_tipo_pago");
            $stmt->execute();
            return $stmt->fetchAll();
        }
    
    public static function mdlActualizarMontoTarjeta($cajaId, $montoTarjeta) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE caja 
             SET Ttarjeta = :montoTarjeta 
             WHERE idCaja = :idCaja"
        );

        $stmt->bindParam(":montoTarjeta", $montoTarjeta, PDO::PARAM_STR);
        $stmt->bindParam(":idCaja", $cajaId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function mdlActualizarMontoTransferencia($cajaId, $montoTransferencia) {
        $db = Conexion::conectar();
        $stmt = $db->prepare(
            "UPDATE caja 
             SET Ttransferencia = :montoTransferencia 
             WHERE idCaja = :idCaja"
        );

        $stmt->bindParam(":montoTransferencia", $montoTransferencia, PDO::PARAM_STR);
        $stmt->bindParam(":idCaja", $cajaId, PDO::PARAM_INT);

        return $stmt->execute();
    }
}
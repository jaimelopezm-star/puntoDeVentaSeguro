    <?php 
    // archivo: inventario.model.php
    require_once "conexion.php";

    class InventarioModel {
        public static function mdlAgregarProductoInventario($datos) {
            $stmt = Conexion::conectar()->prepare(
                "INSERT INTO inventario (nombre, categoria, cantidad, unidadM, descripcion, esMenu) 
                VALUES (:nombre, :categoria, :cantidad, :unidadM, :descripcion, :esMenu)"
            );
            $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
            $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
            $stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_INT);
            $stmt->bindParam(":unidadM", $datos["unidadM"], PDO::PARAM_STR);
            $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
            $stmt->bindParam(":esMenu", $datos["esMenu"], PDO::PARAM_BOOL);

            if ($stmt->execute()) {
                return ["success" => true];
            } else {
                return ["success" => false, "error" => $stmt->errorInfo()];
            }

            $stmt = null;
        }

        public static function mdlSumarProductoInventario($idInventario, $cantidad) {
            $stmt = Conexion::conectar()->prepare(
                "UPDATE inventario SET cantidad = cantidad + :cantidad WHERE idInventario = :idInventario"
            );
            $stmt->bindParam(":cantidad", $cantidad, PDO::PARAM_INT);
            $stmt->bindParam(":idInventario", $idInventario, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ["success" => true];
            } else {
                return ["success" => false, "error" => $stmt->errorInfo()];
            }

            $stmt = null;
        }

        public static function mdlRestarProductoInventario($idInventario, $cantidad) {
            $stmt = Conexion::conectar()->prepare(
                "UPDATE inventario SET cantidad = cantidad - :cantidad WHERE idInventario = :idInventario AND cantidad >= :cantidad"
            );
            $stmt->bindParam(":cantidad", $cantidad, PDO::PARAM_INT);
            $stmt->bindParam(":idInventario", $idInventario, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ["success" => true];
            } else {
                return ["success" => false, "error" => $stmt->errorInfo()];
            }

            $stmt = null;
        }

        public static function mdlMostrarInventario() {
            $stmt = Conexion::conectar()->prepare(
                "SELECT 
                    i.*, 
                    ci.nombre AS nombre_categoria,
                    cum.nombre AS nombre_unidad,
                    CASE 
                        WHEN i.esMenu = 1 THEN p.nombrePlatillo
                        ELSE i.nombre 
                    END AS nombre_mostrar
                FROM 
                    inventario i
                LEFT JOIN 
                    categoria_inventario ci ON i.categoria = ci.idcategoria_inventario
                LEFT JOIN 
                    cat_unidad_medida cum ON i.unidadM = cum.idcat_unidad_medida
                LEFT JOIN 
                    platillos p ON i.esMenu = 1 AND i.nombre = p.idplatillos"
            );
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        

        public static function mdlVerHistorialInventario($idInventario) {
            $stmt = Conexion::conectar()->prepare(
                "SELECT historial_inventario.*, inventario.nombre, usuarios.nombreUsuario AS nombre_usuario 
                 FROM historial_inventario 
                 LEFT JOIN inventario ON historial_inventario.IdProducto = inventario.idinventario 
                 LEFT JOIN usuarios ON historial_inventario.idUsuario = usuarios.idUsuario 
                 WHERE historial_inventario.IdProducto = :idInventario"
            );
            $stmt->bindParam(":idInventario", $idInventario, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        public static function mdlRegistrarHistorialInventario($datos) {
            $stmt = Conexion::conectar()->prepare(
                "INSERT INTO historial_inventario (movimiento, cantidad, motivo, comentario, idUsuario, fechaAlteracion, idProducto) 
                VALUES (:movimiento, :cantidad, :motivo, :comentario, :idUsuario, NOW(), :idProducto)"
            );
            $stmt->bindParam(":movimiento", $datos["movimiento"], PDO::PARAM_STR);
            $stmt->bindParam(":cantidad", $datos["cantidad"], PDO::PARAM_INT);
            $stmt->bindParam(":motivo", $datos["motivo"], PDO::PARAM_STR);
            $stmt->bindParam(":comentario", $datos["comentario"], PDO::PARAM_STR);
            $stmt->bindParam(":idUsuario", $datos["idUsuario"], PDO::PARAM_INT);
            $stmt->bindParam(":idProducto", $datos["idProducto"], PDO::PARAM_INT);
        
            if ($stmt->execute()) {
                return ["success" => true];
            } else {
                return ["success" => false, "error" => $stmt->errorInfo()];
            }
        
            $stmt = null;
        }

        public static function mdlEditarProductoInventario($datos) {
            $stmt = Conexion::conectar()->prepare(
                "UPDATE inventario SET nombre = :nombre, categoria = :categoria, unidadM = :unidadM, descripcion = :descripcion WHERE idinventario = :idProducto"
            );
            $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
            $stmt->bindParam(":categoria", $datos["categoria"], PDO::PARAM_STR);
            $stmt->bindParam(":unidadM", $datos["unidadM"], PDO::PARAM_STR);
            $stmt->bindParam(":descripcion", $datos["descripcion"], PDO::PARAM_STR);
            $stmt->bindParam(":idProducto", $datos["idProducto"], PDO::PARAM_INT);
        
            if ($stmt->execute()) {
                return ["success" => true];
            } else {
                return ["success" => false, "error" => $stmt->errorInfo()];
            }
        
            $stmt = null;
        }

        public static function mdlObtenerProductoInventario($idProducto) {
            $stmt = Conexion::conectar()->prepare(
                "SELECT i.*, cum.nombre AS unidadMNombre, cum.abreviatura AS abreviatura_unidad
                 FROM inventario i 
                 LEFT JOIN cat_unidad_medida cum ON i.unidadM = cum.idcat_unidad_medida 
                 WHERE i.idinventario = :idProducto"
            );
            $stmt->bindParam(":idProducto", $idProducto, PDO::PARAM_INT);
            $stmt->execute();
        
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public static function mdlObtenerProductoInventarioDirecto($nombreProducto) {
            try {
                $stmt = Conexion::conectar()->prepare(
                    "SELECT i.*, cum.nombre AS unidadMNombre, cum.abreviatura AS abreviatura_unidad
                     FROM inventario i 
                     LEFT JOIN cat_unidad_medida cum ON i.unidadM = cum.idcat_unidad_medida 
                     WHERE i.nombre = :idProducto"
                );
                $stmt->bindParam(":idProducto", $nombreProducto, PDO::PARAM_STR);
                $stmt->execute();
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("Error en mdlObtenerProductoInventarioDirecto: " . $e->getMessage());
                return false;
            }
        }

        public static function mdlEliminarProductoInventario($idProducto) {
            try {
                $stmt = Conexion::conectar()->prepare(
                    "DELETE FROM inventario WHERE idinventario = :idProducto"
                );
                $stmt->bindParam(":idProducto", $idProducto, PDO::PARAM_INT);
        
                if ($stmt->execute()) {
                    return ["success" => true];
                } else {
                    return ["success" => false, "error" => $stmt->errorInfo()];
                }
        
                $stmt = null;
            } catch (Exception $e) {
                return ["success" => false, "error" => $e->getMessage()];
            }
        }

        public static function mdlReducirInventario($idInsumo, $cantidadReducir) {
            $db = Conexion::conectar();
            $stmt = $db->prepare("UPDATE inventario SET cantidad = cantidad - :cantidadReducir WHERE idInventario = :idInsumo");
            $stmt->bindParam(":cantidadReducir", $cantidadReducir, PDO::PARAM_INT);
            $stmt->bindParam(":idInsumo", $idInsumo, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ["success" => true];
            } else {
                return ["success" => false, "msg" => "Error al reducir el inventario"];
            }

            $stmt = null;
        }

        public static function mdlActualizarInventario($idInsumo, $cantidadFinal) {
            $stmt = Conexion::conectar()->prepare(
                "UPDATE inventario SET cantidad = :cantidadFinal WHERE idInventario = :idInsumo"
            );
            $stmt->bindParam(":cantidadFinal", $cantidadFinal, PDO::PARAM_STR);
            $stmt->bindParam(":idInsumo", $idInsumo, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ["success" => true];
            } else {
                return ["success" => false, "msg" => "Error al actualizar el inventario"];
            }

            $stmt = null;
        }
    }

    ?>
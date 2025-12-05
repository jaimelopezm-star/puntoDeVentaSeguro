<?php

require_once "conexion.php";

class RecetarioModel
{
    public static function mdlGuardarReceta($platillo, $insumos, $cantidades, $unidades)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("INSERT INTO recetario (platillo) VALUES (:platillo)");
        $stmt->bindParam(":platillo", $platillo, PDO::PARAM_STR);

        if ($stmt->execute()) {
            $recetaId = $db->lastInsertId();

            foreach ($insumos as $index => $insumo) {
                $cantidad = $cantidades[$index];
                $unidad = $unidades[$index];

                $stmt = $db->prepare("INSERT INTO receta_insumos (receta_id, insumo_id, cantidad, unidad) VALUES (:receta_id, :insumo_id, :cantidad, :unidad)");
                $stmt->bindParam(":receta_id", $recetaId, PDO::PARAM_INT);
                $stmt->bindParam(":insumo_id", $insumo, PDO::PARAM_INT);
                $stmt->bindParam(":cantidad", $cantidad, PDO::PARAM_STR);
                $stmt->bindParam(":unidad", $unidad, PDO::PARAM_STR);

                if (!$stmt->execute()) {
                    return ["success" => false, "message" => "Error al guardar los insumos"];
                }
            }

            return ["success" => true, "message" => "Receta guardada correctamente"];
        } else {
            return ["success" => false, "message" => "Error al guardar la receta"];
        }
    }

    public static function mdlObtenerInsumos()
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("SELECT I.*, CU.idcat_unidad_medida, CU.nombre as nombreUM, CU.abreviatura
        FROM inventario AS I
        LEFT JOIN cat_unidad_medida CU ON CU.idcat_unidad_medida = I.unidadM");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function mdlObtenerUnidades()
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("SELECT idcat_unidad_medida, nombre FROM cat_unidad_medida");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function mdlObtenerUnidadesCompatibles($insumoId)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("
            SELECT cu.idcat_unidad_medida, cu.nombre
            FROM inventario i
            JOIN cat_unidad_medida cu ON i.unidadM = cu.idcat_unidad_medida
            WHERE i.idinventario = :insumoId
            UNION
            SELECT cu.idcat_unidad_medida, cu.nombre
            FROM inventario i
            JOIN unidad_compatibilidad uc ON i.unidadM = uc.unidad_id
            JOIN cat_unidad_medida cu ON uc.unidad_compatible_id = cu.idcat_unidad_medida
            WHERE i.idinventario = :insumoId
        ");
        $stmt->bindParam(":insumoId", $insumoId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function mdlObtenerRecetas()
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("
            SELECT r.id, p.nombrePlatillo AS platillo, ri.insumo_id, i.nombre, ri.cantidad, ri.unidad, cu.nombre AS unidad_nombre, cu.abreviatura
            FROM recetario r
            LEFT JOIN platillos p ON r.platillo = p.idplatillos
            LEFT JOIN receta_insumos ri ON r.id = ri.receta_id
            LEFT JOIN inventario i ON ri.insumo_id = i.idinventario
            LEFT JOIN cat_unidad_medida cu ON ri.unidad = cu.idcat_unidad_medida
        ");
        $stmt->execute();
        $recetas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        foreach ($recetas as $receta) {
            if (!isset($result[$receta['id']])) {
                $result[$receta['id']] = [
                    'id' => $receta['id'],
                    'platillo' => $receta['platillo'],
                    'insumos' => []
                ];
            }
            $result[$receta['id']]['insumos'][] = [
                'id' => $receta['insumo_id'],
                'nombre' => $receta['nombre'],
                'cantidad' => $receta['cantidad'],
                'unidad' => $receta['unidad_nombre'],
                'unidadAbreviatura' => $receta['abreviatura']
            ];
        }

        return array_values($result);
    }

    public static function mdlEliminarReceta($id)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("DELETE FROM receta_insumos WHERE receta_id = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $stmt = $db->prepare("DELETE FROM recetario WHERE id = :id");
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            if ($stmt->execute()) {
                return ["success" => true, "message" => "Receta eliminada correctamente"];
            } else {
                return ["success" => false, "message" => "Error al eliminar la receta"];
            }
        } else {
            return ["success" => false, "message" => "Error al eliminar los insumos de la receta"];
        }
    }

    public static function mdlObtenerReceta($id)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("
            SELECT r.id, p.nombrePlatillo AS platillo, ri.insumo_id, i.nombre, ri.cantidad, ri.unidad
            FROM recetario r
            LEFT JOIN platillos p ON r.platillo = p.idplatillos
            LEFT JOIN receta_insumos ri ON r.id = ri.receta_id
            LEFT JOIN inventario i ON ri.insumo_id = i.idinventario
            WHERE r.id = :id
        ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $recetas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($recetas)) {
            return ["success" => false, "message" => "Receta no encontrada"];
        }

        $result = [
            'id' => $recetas[0]['id'],
            'platillo' => $recetas[0]['platillo'],
            'insumos' => []
        ];

        foreach ($recetas as $receta) {
            $result['insumos'][] = [
                'id' => $receta['insumo_id'],
                'nombre' => $receta['nombre'],
                'cantidad' => $receta['cantidad'],
                'unidad' => $receta['unidad']
            ];
        }

        return ["success" => true, "data" => $result];
    }

    public static function mdlActualizarReceta($id, $platillo, $insumos, $cantidades, $unidades)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("UPDATE recetario SET platillo = :platillo WHERE id = :id");
        $stmt->bindParam(":platillo", $platillo, PDO::PARAM_STR);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            $stmt = $db->prepare("DELETE FROM receta_insumos WHERE receta_id = :id");
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->execute();

            foreach ($insumos as $index => $insumo) {
                $cantidad = $cantidades[$index];
                $unidad = $unidades[$index];

                $stmt = $db->prepare("INSERT INTO receta_insumos (receta_id, insumo_id, cantidad, unidad) VALUES (:receta_id, :insumo_id, :cantidad, :unidad)");
                $stmt->bindParam(":receta_id", $id, PDO::PARAM_INT);
                $stmt->bindParam(":insumo_id", $insumo, PDO::PARAM_INT);
                $stmt->bindParam(":cantidad", $cantidad, PDO::PARAM_STR);
                $stmt->bindParam(":unidad", $unidad, PDO::PARAM_STR);

                if (!$stmt->execute()) {
                    return ["success" => false, "message" => "Error al actualizar los insumos"];
                }
            }

            return ["success" => true, "message" => "Receta actualizada correctamente"];
        } else {
            return ["success" => false, "message" => "Error al actualizar la receta"];
        }
    }

    public static function mdlBuscarPlatillos($search)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("SELECT idplatillos, nombrePlatillo FROM platillos WHERE nombrePlatillo LIKE :search LIMIT 10");
        $search = "%$search%";
        $stmt->bindParam(":search", $search, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function mdlObtenerRecetaByIdPlatillo($id)
    {
        $db = Conexion::conectar();
        $stmt = $db->prepare("
            SELECT r.id, p.nombrePlatillo AS platillo, ri.insumo_id, i.nombre, ri.cantidad, ri.unidad,cum.abreviatura
            FROM recetario r
            LEFT JOIN platillos p ON r.platillo = p.idplatillos
            LEFT JOIN receta_insumos ri ON r.id = ri.receta_id
            LEFT JOIN inventario i ON ri.insumo_id = i.idinventario
             LEFT JOIN cat_unidad_medida cum ON ri.unidad = cum.idcat_unidad_medida
            WHERE r.platillo = :id
        ");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        $recetas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($recetas)) {
            return ["success" => false, "message" => "Receta no encontrada"];
        }

        $result = [
            'id' => $recetas[0]['id'],
            'platillo' => $recetas[0]['platillo'],
            'insumos' => []
        ];

        foreach ($recetas as $receta) {
            $result['insumos'][] = [
                'id' => $receta['insumo_id'],
                'nombre' => $receta['nombre'],
                'cantidad' => $receta['cantidad'],
                'unidad' => $receta['unidad'],
                'unidadAbreviatura' => $receta['abreviatura']
            ];
        }

        return ["success" => true, "data" => $result];
    }
}

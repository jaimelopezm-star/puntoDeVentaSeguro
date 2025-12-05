<?php 

require_once "conexion.php";

class CategoriaInventarioModel {
    public static function mdlMostrarCategorias($tabla, $item, $valor) {
        $stmt = Conexion::conectar()->prepare(
            $item ? "SELECT * FROM $tabla WHERE $item = :$item" : "SELECT * FROM $tabla"
        );
        if ($item) $stmt->bindParam(":$item", $valor, PDO::PARAM_STR);
        $stmt->execute();
        return $item ? $stmt->fetch() : $stmt->fetchAll();
    }

    public static function mdlAgregarCategoria($tabla, $data) {
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla (nombre) VALUES (:nombre)");
        $stmt->bindParam(":nombre", $data["nombre"], PDO::PARAM_STR);
        return $stmt->execute() ? "ok" : "error";
    }

    public static function mdlEditarCategoria($tabla, $data) {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET nombre = :nombre WHERE idcategoria_inventario = :id");
        $stmt->bindParam(":nombre", $data["nombre"], PDO::PARAM_STR);
        $stmt->bindParam(":id", $data["idCategoria"], PDO::PARAM_INT);
        return $stmt->execute() ? "ok" : "error";
    }

    public static function mdlEliminarCategoria($tabla, $id) {
        $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE idcategoria_inventario = :id");
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute() ? "ok" : "error";
    }

    public static function mdlMostrarUnidadMedida($tabla) {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla");
        $stmt->execute();
        return $stmt->fetchAll();
    }

}
?>

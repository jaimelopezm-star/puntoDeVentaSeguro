<?php
require 'database/conexion.php';

$pdo = Conexion::conectar();

// Verificar usuario
$stmt = $pdo->query("SELECT idUsuario, email, nombreUsuario FROM usuarios WHERE email = 'sebas@gmail.com'");
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "Usuario encontrado:\n";
    echo "ID: " . $user['idUsuario'] . "\n";
    echo "Email: " . $user['email'] . "\n";
    echo "Nombre: " . $user['nombreUsuario'] . "\n";
} else {
    echo "Usuario NO encontrado en la BD\n";
}

// Verificar tabla usuarios_bloqueados
echo "\n--- Estructura usuarios_bloqueados ---\n";
$stmt = $pdo->query("DESCRIBE usuarios_bloqueados");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['Field'] . " - " . $row['Type'] . " - " . $row['Null'] . "\n";
}

// Ver bloqueados actuales
echo "\n--- Bloqueados actuales ---\n";
$stmt = $pdo->query("SELECT * FROM usuarios_bloqueados WHERE activo = 1");
$blocks = $stmt->fetchAll(PDO::FETCH_ASSOC);
if (count($blocks) > 0) {
    foreach ($blocks as $block) {
        print_r($block);
    }
} else {
    echo "No hay bloqueos activos\n";
}

<?php
require 'database/conexion.php';

$pdo = Conexion::conectar();

// Ver tabla login_attempts
echo "--- Tabla login_attempts ---\n";
try {
    $stmt = $pdo->query("SELECT * FROM login_attempts WHERE email = 'sebas@gmail.com'");
    $attempts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($attempts) > 0) {
        foreach ($attempts as $attempt) {
            print_r($attempt);
        }
    } else {
        echo "No hay registros en login_attempts\n";
    }
} catch (PDOException $e) {
    echo "Error o tabla no existe: " . $e->getMessage() . "\n";
}

// Ver usuarios_bloqueados (todos, incluso inactivos)
echo "\n--- Tabla usuarios_bloqueados (TODOS) ---\n";
$stmt = $pdo->query("SELECT * FROM usuarios_bloqueados");
$blocks = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($blocks) > 0) {
    foreach ($blocks as $block) {
        print_r($block);
    }
} else {
    echo "No hay registros\n";
}

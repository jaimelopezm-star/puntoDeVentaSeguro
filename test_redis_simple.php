<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test Redis Simple</h1>";

// Test 1: Probar socket connection
echo "<h3>Test 1: Verificar socket TCP</h3>";
$host = '127.0.0.1';
$port = 6379;
$timeout = 5;

$errno = 0;
$errstr = '';
$socket = @fsockopen($host, $port, $errno, $errstr, $timeout);

if ($socket) {
    echo "✅ Socket TCP conectado a {$host}:{$port}<br>";
    fclose($socket);
} else {
    echo "❌ No se pudo conectar al socket TCP: [{$errno}] {$errstr}<br>";
    echo "<strong>Solución:</strong> Redis no está accesible desde PHP. Verifica que Docker Desktop esté corriendo correctamente.<br>";
}

// Test 2: Probar con localhost
echo "<h3>Test 2: Probar con 'localhost'</h3>";
$socket2 = @fsockopen('localhost', $port, $errno2, $errstr2, $timeout);
if ($socket2) {
    echo "✅ Socket TCP conectado a localhost:{$port}<br>";
    fclose($socket2);
} else {
    echo "❌ No se pudo conectar con localhost: [{$errno2}] {$errstr2}<br>";
}

// Test 3: Verificar extensiones PHP
echo "<h3>Test 3: Extensiones PHP</h3>";
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Sockets: " . (extension_loaded('sockets') ? '✅ Cargada' : '❌ No cargada') . "<br>";
echo "OpenSSL: " . (extension_loaded('openssl') ? '✅ Cargada' : '❌ No cargada') . "<br>";

// Test 4: Predis con timeout largo
echo "<h3>Test 4: Predis con timeout extendido</h3>";
require_once __DIR__ . '/vendor/autoload.php';

try {
    $redis = new Predis\Client([
        'scheme' => 'tcp',
        'host'   => '127.0.0.1',
        'port'   => 6379,
        'timeout' => 10.0,          // 10 segundos
        'read_write_timeout' => 10.0, // 10 segundos
        'persistent' => false,
    ]);
    
    echo "Intentando PING...<br>";
    $response = $redis->ping();
    echo "✅ Redis responde: " . var_export($response, true) . "<br>";
    
    // Test SET/GET
    $redis->set('test_key', 'Hello from PHP!');
    $value = $redis->get('test_key');
    echo "✅ SET/GET funciona: {$value}<br>";
    $redis->del('test_key');
    
} catch (Predis\Connection\ConnectionException $e) {
    echo "❌ Error de conexión Predis: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
} catch (Exception $e) {
    echo "❌ Error general: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// Test 5: Probar con host.docker.internal (si aplica)
echo "<h3>Test 5: Info del sistema</h3>";
echo "Sistema Operativo: " . PHP_OS . "<br>";
echo "SAPI: " . php_sapi_name() . "<br>";

// Test 6: Comando redis-cli desde PHP
echo "<h3>Test 6: Ejecutar redis-cli desde PHP</h3>";
$command = 'docker exec punto_venta_redis redis-cli PING 2>&1';
$output = shell_exec($command);
echo "Comando: <code>{$command}</code><br>";
echo "Resultado: <code>" . htmlspecialchars($output) . "</code><br>";

if (trim($output) === 'PONG') {
    echo "✅ Redis responde a redis-cli<br>";
    echo "<strong>Conclusión:</strong> Redis funciona, pero PHP no puede conectarse. Problema de red/firewall.<br>";
} else {
    echo "❌ Redis no responde a redis-cli<br>";
}

?>

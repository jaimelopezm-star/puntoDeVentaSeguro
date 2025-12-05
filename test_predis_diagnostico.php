<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Diagnóstico Predis 2.4.1</h1>";

require_once __DIR__ . '/vendor/autoload.php';

// Test 1: Verificar versión de Predis
echo "<h3>1. Versión de Predis</h3>";
$reflector = new ReflectionClass('Predis\Client');
echo "Predis Client: " . $reflector->getFileName() . "<br>";

// Test 2: Probar diferentes configuraciones
$configurations = [
    'Default (localhost:6379)' => [
        'scheme' => 'tcp',
        'host'   => 'localhost',
        'port'   => 6379,
    ],
    '127.0.0.1:6379' => [
        'scheme' => 'tcp',
        'host'   => '127.0.0.1',
        'port'   => 6379,
    ],
    'Con timeouts largos' => [
        'scheme' => 'tcp',
        'host'   => 'localhost',
        'port'   => 6379,
        'timeout' => 30.0,
        'read_write_timeout' => 30.0,
    ],
    'Con async = false' => [
        'scheme' => 'tcp',
        'host'   => 'localhost',
        'port'   => 6379,
        'async' => false,
        'timeout' => 10.0,
    ],
];

foreach ($configurations as $name => $config) {
    echo "<h3>Test: {$name}</h3>";
    echo "<code>Config: " . json_encode($config) . "</code><br>";
    
    try {
        $redis = new Predis\Client($config);
        
        // Intentar PING
        $start = microtime(true);
        $response = $redis->ping();
        $elapsed = round((microtime(true) - $start) * 1000, 2);
        
        echo "✅ PING exitoso en {$elapsed}ms: " . var_export($response, true) . "<br>";
        
        // Intentar SET
        $redis->set('test_key', 'test_value_' . time());
        echo "✅ SET exitoso<br>";
        
        // Intentar GET
        $value = $redis->get('test_key');
        echo "✅ GET exitoso: {$value}<br>";
        
        // Limpiar
        $redis->del('test_key');
        echo "✅ DEL exitoso<br>";
        
        // Desconectar
        $redis->disconnect();
        echo "<strong style='color: green;'>✅ Configuración FUNCIONA</strong><br><br>";
        
    } catch (Predis\Connection\ConnectionException $e) {
        echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
        echo "<pre style='color: red; font-size: 11px;'>" . $e->getTraceAsString() . "</pre><br>";
    } catch (Exception $e) {
        echo "❌ Error general: " . $e->getMessage() . "<br>";
        echo "<pre style='color: red; font-size: 11px;'>" . $e->getTraceAsString() . "</pre><br>";
    }
}

// Test 3: Información del sistema
echo "<h3>3. Información del Sistema</h3>";
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "PHP SAPI: " . php_sapi_name() . "<br>";
echo "OS: " . PHP_OS . "<br>";
echo "Extension 'sockets': " . (extension_loaded('sockets') ? 'Sí' : 'No') . "<br>";
echo "Extension 'redis': " . (extension_loaded('redis') ? 'Sí' : 'No') . "<br>";
echo "Stream select available: " . (function_exists('stream_select') ? 'Sí' : 'No') . "<br>";

// Test 4: Ver si Apache/XAMPP está bloqueando conexiones salientes
echo "<h3>4. Test de Socket Directo</h3>";
$hosts = ['localhost', '127.0.0.1'];
foreach ($hosts as $host) {
    $errno = 0;
    $errstr = '';
    $fp = @fsockopen($host, 6379, $errno, $errstr, 5);
    
    if ($fp) {
        echo "✅ Socket a {$host}:6379 abierto<br>";
        
        // Intentar comando Redis raw
        fwrite($fp, "*1\r\n$4\r\nPING\r\n");
        $response = fgets($fp, 1024);
        echo "Respuesta raw: " . htmlspecialchars($response) . "<br>";
        
        fclose($fp);
    } else {
        echo "❌ No se puede conectar a {$host}:6379 - Error: [{$errno}] {$errstr}<br>";
    }
}

// Test 5: Verificar si hay firewall bloqueando
echo "<h3>5. Verificar Conectividad Docker</h3>";
$dockerCommand = 'docker exec punto_venta_redis redis-cli PING 2>&1';
$output = shell_exec($dockerCommand);
echo "Comando: <code>{$dockerCommand}</code><br>";
echo "Resultado: <code>" . htmlspecialchars(trim($output)) . "</code><br>";

if (trim($output) === 'PONG') {
    echo "✅ Docker Redis responde correctamente<br>";
} else {
    echo "❌ Docker Redis no responde o no está corriendo<br>";
}

// Test 6: Ver logs de error de PHP
echo "<h3>6. Últimos Errores PHP</h3>";
$errorLog = __DIR__ . '/error_log.txt';
if (file_exists($errorLog)) {
    $lines = file($errorLog);
    $lastErrors = array_slice($lines, -10);
    echo "<pre style='background: #f5f5f5; padding: 10px; font-size: 11px;'>";
    foreach ($lastErrors as $line) {
        if (strpos($line, 'Redis') !== false || strpos($line, 'Predis') !== false) {
            echo htmlspecialchars($line);
        }
    }
    echo "</pre>";
}

?>

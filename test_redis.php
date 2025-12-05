<?php
/**
 * Script de prueba de conexión Redis
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test de Conexión Redis</h1>";

// 1. Verificar que Predis está instalado
echo "<h3>1. Verificar Predis</h3>";
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
    echo "✅ Predis está instalado<br>";
} else {
    echo "❌ Predis NO está instalado. Ejecuta: composer require predis/predis<br>";
    exit;
}

// 2. Verificar config.php
echo "<h3>2. Verificar Configuración</h3>";
if (file_exists(__DIR__ . '/common/config.php')) {
    require_once __DIR__ . '/common/config.php';
    echo "✅ Config.php cargado<br>";
    echo "REDIS_HOST: " . REDIS_HOST . "<br>";
    echo "REDIS_PORT: " . REDIS_PORT . "<br>";
    echo "REDIS_PASSWORD: " . (REDIS_PASSWORD ? '***' : 'sin contraseña') . "<br>";
} else {
    echo "❌ Config.php NO encontrado<br>";
    exit;
}

// 3. Intentar conexión con Predis directamente
echo "<h3>3. Conexión Directa con Predis</h3>";
try {
    $redis = new Predis\Client([
        'scheme' => 'tcp',
        'host'   => REDIS_HOST,
        'port'   => REDIS_PORT,
        'password' => REDIS_PASSWORD ?: null,
    ]);
    
    $pong = $redis->ping();
    echo "✅ Redis responde: " . print_r($pong, true) . "<br>";
    
    // Probar SET y GET
    $redis->set('test_key', 'Hello Redis!');
    $value = $redis->get('test_key');
    echo "✅ SET/GET funciona: " . $value . "<br>";
    
    // Limpiar
    $redis->del('test_key');
    echo "✅ DEL funciona<br>";
    
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
    exit;
}

// 4. Probar RedisConnection
echo "<h3>4. Probar RedisConnection (Singleton)</h3>";
try {
    require_once __DIR__ . '/utils/RedisConnection.php';
    
    $redisConn = RedisConnection::getInstance();
    
    if ($redisConn && $redisConn->isConnected()) {
        echo "✅ RedisConnection conectado<br>";
        
        // Probar operación
        $redisConn->set('test_singleton', 'Singleton works!');
        $val = $redisConn->get('test_singleton');
        echo "✅ Singleton SET/GET: " . $val . "<br>";
        $redisConn->del('test_singleton');
    } else {
        echo "❌ RedisConnection NO conectado<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Error en RedisConnection: " . $e->getMessage() . "<br>";
}

// 5. Probar LoginAttempts
echo "<h3>5. Probar LoginAttempts</h3>";
try {
    require_once __DIR__ . '/utils/LoginAttempts.php';
    require_once __DIR__ . '/utils/SecurityLogger.php';
    
    $loginAttempts = new LoginAttempts();
    
    // Probar checkRateLimit
    $rateLimit = $loginAttempts->checkRateLimit('127.0.0.1');
    echo "✅ checkRateLimit funciona: ";
    echo "Limited=" . ($rateLimit['limited'] ? 'true' : 'false');
    echo ", Attempts=" . $rateLimit['attempts'] . "<br>";
    
    // Probar recordFailedAttempt
    $attempt = $loginAttempts->recordFailedAttempt('test@example.com', '127.0.0.1');
    echo "✅ recordFailedAttempt funciona: ";
    echo "Blocked=" . ($attempt['blocked'] ? 'true' : 'false');
    echo ", Attempts=" . $attempt['attempts'] . "<br>";
    
    // Limpiar
    $loginAttempts->resetAttempts('test@example.com');
    echo "✅ resetAttempts ejecutado<br>";
    
} catch (Exception $e) {
    echo "❌ Error en LoginAttempts: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

// 6. Probar SessionManager
echo "<h3>6. Probar SessionManager</h3>";
try {
    require_once __DIR__ . '/utils/SessionManager.php';
    
    $sessionManager = new SessionManager();
    
    // Generar token
    $token = $sessionManager->generateToken(16);
    echo "✅ generateToken funciona: " . $token . " (" . strlen($token) . " caracteres)<br>";
    
    // Probar crear sesión
    $userData = [
        'userId' => 999,
        'nombre' => 'Test User',
        'email' => 'test@example.com',
        'foto' => '',
        'idRol' => 1,
        'rol' => 'admin'
    ];
    
    $result = $sessionManager->createSession(999, $userData, '127.0.0.1', false);
    
    if ($result['success']) {
        echo "✅ createSession funciona: Token=" . substr($result['token'], 0, 16) . "...<br>";
        
        // Limpiar
        $sessionManager->destroySession(999);
        echo "✅ destroySession ejecutado<br>";
    } else {
        echo "⚠️ createSession retornó: " . $result['reason'] . " - " . $result['message'] . "<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Error en SessionManager: " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<hr>";
echo "<h2 style='color: green;'>✅ TODAS LAS PRUEBAS COMPLETADAS</h2>";
echo "<p><strong>Nota:</strong> Si ves este mensaje, significa que Redis está funcionando correctamente.</p>";
echo "<p><a href='login'>Volver al login</a></p>";
?>

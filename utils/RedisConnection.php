<?php

/**
 * RedisConnection - Singleton para manejar la conexión a Redis
 * 
 * Proporciona una única instancia de conexión Redis en toda la aplicación
 * Usa la librería Predis para conectarse al servidor Redis
 * 
 * @author Sistema de Seguridad
 * @version 1.0
 * @date 2025-11-21
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../common/config.php';

use Predis\Client;

class RedisConnection 
{
    private static $instance = null;
    private $redis = null;
    private $connected = false;
    
    /**
     * Constructor privado para patrón Singleton
     */
    private function __construct() 
    {
        // Verificar si Redis está habilitado
        if (defined('REDIS_ENABLED') && REDIS_ENABLED === false) {
            $this->connected = false;
            error_log("Redis: Deshabilitado por configuración (REDIS_ENABLED = false)");
            return;
        }
        
        try {
            // Configuración simplificada para Windows - Solo parámetros esenciales
            $config = [
                'scheme' => 'tcp',
                'host'   => REDIS_HOST,
                'port'   => REDIS_PORT,
                'timeout' => 2.5,                    // Timeout más corto
                'read_write_timeout' => -1,          // Sin timeout de lectura/escritura (modo bloqueante)
            ];
            
            // Agregar password si está configurado
            if (REDIS_PASSWORD !== null && REDIS_PASSWORD !== '') {
                $config['password'] = REDIS_PASSWORD;
            }
            
            // Agregar database
            if (defined('REDIS_DATABASE') && REDIS_DATABASE !== null) {
                $config['database'] = REDIS_DATABASE;
            }
            
            // Crear cliente Predis sin opciones complejas
            $options = [
                'exceptions' => true,
            ];
            
            $this->redis = new Client($config, $options);
            
            // Verificar conexión con PING
            $response = $this->redis->ping();
            $this->connected = true;
            
            // Log de conexión exitosa
            error_log("Redis: Conexión exitosa a " . REDIS_HOST . ":" . REDIS_PORT);
            
        } catch (Predis\Connection\ConnectionException $e) {
            $this->connected = false;
            $errorMsg = "Redis Connection Error: No se pudo conectar a " . REDIS_HOST . ":" . REDIS_PORT . " - " . $e->getMessage();
            error_log($errorMsg);
            
            // Intentar diagnosticar el problema
            $socketTest = @fsockopen(REDIS_HOST, REDIS_PORT, $errno, $errstr, 2);
            if (!$socketTest) {
                error_log("Redis Socket Test Failed: [$errno] $errstr");
            } else {
                fclose($socketTest);
                error_log("Redis Socket OK, pero Predis falló. Revisa timeout o protocolo.");
            }
            
        } catch (Exception $e) {
            $this->connected = false;
            error_log("Redis General Error: " . $e->getMessage());
        }
    }
    
    /**
     * Prevenir clonación del Singleton
     */
    private function __clone() {}
    
    /**
     * Prevenir deserialización del Singleton
     */
    public function __wakeup() 
    {
        throw new Exception("Cannot unserialize singleton");
    }
    
    /**
     * Obtener instancia única de Redis
     * 
     * @return Client|null Cliente de Predis o null si no se pudo conectar
     */
    public static function getInstance() 
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        
        return self::$instance->redis;
    }
    
    /**
     * Verificar si Redis está conectado
     * 
     * @return bool True si está conectado
     */
    public static function isConnected() 
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        
        return self::$instance->connected;
    }
    
    /**
     * Cerrar conexión (útil para testing)
     */
    public static function disconnect() 
    {
        if (self::$instance !== null && self::$instance->redis !== null) {
            self::$instance->redis->disconnect();
            self::$instance->connected = false;
            self::$instance = null;
        }
    }
    
    /**
     * Verificar si una key existe
     * 
     * @param string $key Nombre de la key
     * @return bool
     */
    public static function exists($key) 
    {
        $redis = self::getInstance();
        if ($redis === null) return false;
        
        return (bool) $redis->exists($key);
    }
    
    /**
     * Obtener información del servidor Redis
     * 
     * @return array|null Información del servidor
     */
    public static function getServerInfo() 
    {
        $redis = self::getInstance();
        if ($redis === null) return null;
        
        try {
            $info = $redis->info();
            return [
                'redis_version' => $info['Server']['redis_version'] ?? 'unknown',
                'used_memory_human' => $info['Memory']['used_memory_human'] ?? 'unknown',
                'connected_clients' => $info['Clients']['connected_clients'] ?? 0,
                'total_commands_processed' => $info['Stats']['total_commands_processed'] ?? 0,
                'uptime_in_seconds' => $info['Server']['uptime_in_seconds'] ?? 0,
            ];
        } catch (Exception $e) {
            error_log("Redis Info Error: " . $e->getMessage());
            return null;
        }
    }
}

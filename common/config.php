<?php
/*
 *  © 2024 ComandaPerfecta . All rights reserved. Privacy Policy
 *  Creado: 05/07/2024
 *  Por: Jaime Sebastian López - JGP
 *  Descripción: Values neccessary for connection
 */

/* -------------------------------------------------------------------------- */
/*                       Database connection parameters                       */
/* -------------------------------------------------------------------------- */

$cfg_server = 'localhost';
$cfg_user = 'root';
$cfg_db = 'puntodeventa_cp';
$cfg_pw = 'PPCDSALVJSMBD#1';
$siteURL = 'http://www.losangeles.comandaperfecta.online/';

/* -------------------------------------------------------------------------- */
/*                  CONFIGURACIONES PARA ENVIO DE EMAIL SMTP                  */
/* -------------------------------------------------------------------------- */

/*$email_from = 'tester@framelova.info';
$name_from = 'AEET - No responder';
$smtp_host = "mail.framelova.info"; // SMTP server
$smtp_Port = 465;                    // set the SMTP port for the server
$smtp_Username = "tester@framelova.info"; // SMTP account username
$smtp_Password = "nOfvOTiJ3u1r";        // SMTP account password
$smtp_SMTPSecure = 'ssl';*/


$email_from = 'tester@framelova.net';
$name_from = 'AEET - No responder';
$smtp_host = "mail.framelova.net"; // SMTP server
$smtp_Port = 465;                    // set the SMTP port for the server
$smtp_Username = "tester@framelova.net"; // SMTP account username
$smtp_Password = "HiJ5B1wAoApl";        // SMTP account password
$smtp_SMTPSecure = 'ssl';


/* -------------------------------------------------------------------------- */
/*                     CONFIGURACIÓN DE REDIS Y SEGURIDAD                     */
/* -------------------------------------------------------------------------- */

// Redis Connection
define('REDIS_ENABLED', true);         // ✅ Habilitado con configuración optimizada para Windows
define('REDIS_HOST', 'localhost');     // Usar 'localhost' en lugar de 127.0.0.1
define('REDIS_PORT', 6380);            // ⚠️ Puerto cambiado a 6380 para evitar conflictos
define('REDIS_PASSWORD', null);        // Cambiar si configuraste password en redis.conf
define('REDIS_TIMEOUT', 10.0);         // Timeout de conexión en segundos
define('REDIS_DATABASE', 0);           // Base de datos Redis (0-15)

// Seguridad - Intentos de login
define('LOGIN_MAX_ATTEMPTS_TEMP', 5);         // Intentos antes de bloqueo temporal
define('LOGIN_MAX_ATTEMPTS_PERM', 10);        // Intentos antes de bloqueo permanente
define('LOGIN_BLOCK_TIME_MINUTES', 15);       // Duración del bloqueo temporal en minutos

// Seguridad - Sesiones
define('SESSION_TIMEOUT_SECONDS', 1800);      // 30 minutos de inactividad (se renueva con actividad)
define('SESSION_ALLOW_MULTIPLE', false);      // false = una sesión por usuario, true = múltiples sesiones
define('SESSION_MAX_ABSOLUTE_TIME', 28800);   // 8 horas máximo incluso con actividad (0 = sin límite)

// Seguridad - Rate limiting
define('RATE_LIMIT_IP_ENABLED', true);        // Habilitar rate limiting por IP
define('RATE_LIMIT_IP_MAX_REQUESTS', 20);     // Máximo de requests por IP por ventana
define('RATE_LIMIT_IP_WINDOW_SECONDS', 60);   // Ventana de tiempo para rate limiting

// Logs
define('LOG_DIRECTORY', __DIR__ . '/../logs/security/');
define('LOG_ENABLED', true);                  // Habilitar/deshabilitar logging

// Permisos (para uso futuro con sistema de roles granular)
define('PERMISSIONS_ENABLED', true);

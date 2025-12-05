<?php

// Cargar las clases de seguridad
require_once __DIR__ . '/../utils/LoginAttempts.php';
require_once __DIR__ . '/../utils/SessionManager.php';
require_once __DIR__ . '/../utils/SecurityLogger.php';

class UsuariosController
{
    /**
     * Login user and create session with security controls
     */
    public static function ctrIngresoUsuario()
    {
        if (isset($_POST["usr_email"])) {

            $email = $_POST["usr_email"];
            $password = $_POST["usr_pass"];
            $forceLogout = isset($_POST["force_logout"]) && $_POST["force_logout"] === "1";

            // Instanciar clases de seguridad
            $loginAttempts = new LoginAttempts();
            $sessionManager = new SessionManager();
            $securityLogger = new SecurityLogger();

            // ========================================
            // 1. VERIFICAR RATE LIMIT POR IP
            // ========================================
            $clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $rateLimitExceeded = $loginAttempts->checkRateLimit($clientIp);
            
            if ($rateLimitExceeded) {
                $securityLogger->logRateLimitExceeded(
                    $email, 
                    $clientIp, 
                    20,
                    60
                );
                echo "<br><br><div class='alert alert-danger'>
                        Demasiados intentos desde esta IP. Por favor espera unos minutos.
                      </div>";
                return;
            }

            // ========================================
            // 2. VERIFICAR BLOQUEO PERMANENTE
            // ========================================
            $permanentBlock = $loginAttempts->checkPermanentBlock($email);
            
            if ($permanentBlock) {
                $securityLogger->logLoginAttemptWhileBlocked($email, $clientIp, 'permanent');
                echo "<br><br><div class='alert alert-danger' id='server-block-message'>
                        <strong>Cuenta bloqueada permanentemente</strong><br>
                        Tu cuenta ha sido bloqueada por razones de seguridad.<br>
                        Motivo: " . htmlspecialchars($permanentBlock['motivo']) . "<br>
                        Fecha: " . date('d/m/Y H:i', strtotime($permanentBlock['fecha_bloqueo'])) . "<br>
                        Intentos totales: " . $permanentBlock['total_intentos'] . "<br>
                        <small>Contacta al administrador para desbloquear tu cuenta.</small>
                      </div>
                      <script>
                      $(document).ready(function() {
                          $('#btn-login').prop('disabled', true).text('Bloqueado Permanente');
                          $('#usr_email, #usr_pass').prop('disabled', true);
                          $('#block-message').hide();
                      });
                      </script>";
                return;
            }

            // ========================================
            // 3. VERIFICAR BLOQUEO TEMPORAL
            // ========================================
            $blockStatus = $loginAttempts->isBlocked($email);
            
            if ($blockStatus['blocked']) {
                if ($blockStatus['type'] === 'temporary') {
                    $blockInfo = $blockStatus['info'];
                    $minutesLeft = $blockInfo['minutes_remaining'] ?? 0;
                    $totalAttempts = $loginAttempts->getAttemptCount($email);
                    
                    echo "<br><br><div class='alert alert-warning' id='server-block-message'>
                            <strong>Cuenta bloqueada temporalmente</strong><br>
                            Demasiados intentos fallidos de inicio de sesión.<br>
                            Podrás intentar nuevamente en <strong>" . $minutesLeft . " minutos</strong>.<br>
                            <small>Intentos: " . $totalAttempts . " / " . LOGIN_MAX_ATTEMPTS_TEMP . "</small>
                          </div>
                          <script>
                          $(document).ready(function() {
                              $('#btn-login').prop('disabled', true).text('Bloqueado');
                              $('#usr_email, #usr_pass').prop('disabled', true);
                              $('#block-message').hide();
                          });
                          </script>";
                    return;
                }
            }

            // ========================================
            // 4. BUSCAR USUARIO EN BASE DE DATOS
            // ========================================
            $tabla = "usuarios";
            $item = "email";
            $valor = $email;

            $respuesta = UsuariosModel::mdlMostrarUsuarios($tabla, $item, $valor);
            
            // ========================================
            // 5. VERIFICAR CREDENCIALES
            // ========================================
            if (
                is_array($respuesta) &&
                $respuesta["email"] == $email &&
                password_verify($password, $respuesta["password"])
            ) {
                
                // =====================================
                // 6. VERIFICAR QUE ESTÉ ACTIVO
                // =====================================
                if ($respuesta["estatusUsuario"] != 1) {
                    $securityLogger->logLoginFailed($email, 1, 0);
                    echo "<br><br><div class='alert alert-danger'>
                            No tienes permisos de ingresar, el administrador debe activar la opción
                          </div>";
                    return;
                }

                // =====================================
                // 7. RESETEAR INTENTOS FALLIDOS
                // =====================================
                $loginAttempts->clearAttempts($email);

                // =====================================
                // 8. REGISTRAR FECHA DE ÚLTIMO LOGIN
                // =====================================
                date_default_timezone_set("America/Mexico_City");
                $fechaActual = date("Y-m-d H:i:s");
                
                $item1 = "ultimoLogin";
                $valor1 = $fechaActual;
                $item2 = "idUsuario";
                $valor2 = $respuesta["idUsuario"];
                
                UsuariosModel::mdlActualizarUsuario($tabla, $item1, $valor1, $item2, $valor2);

                // =====================================
                // 9. CREAR SESIÓN EN REDIS
                // =====================================
                $userId = $respuesta["idUsuario"];
                $userData = [
                    'userId' => $userId,
                    'nombre' => $respuesta["nombreUsuario"],
                    'email' => $respuesta["email"],
                    'foto' => $respuesta["url"] ?? '',
                    'idRol' => $respuesta["idRol"],
                    'rol' => $respuesta["rol"]
                ];

                $sessionResult = $sessionManager->createSession($userId, $userData, $clientIp, $forceLogout);

                if (!$sessionResult['success']) {
                    
                    if ($sessionResult['reason'] === 'session_exists' && !$forceLogout) {
                        // Mostrar formulario para forzar cierre de sesión anterior
                        $existingSessionData = [
                            'ip_address' => $sessionResult['existing_session']['ip'] ?? 'unknown',
                            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
                            'login_time' => isset($sessionResult['existing_session']['created']) ? 
                                           date('Y-m-d H:i:s', $sessionResult['existing_session']['created']) : 'unknown'
                        ];
                        $securityLogger->logSessionConflict($userId, $email, $existingSessionData);
                        
                        echo "<br><br><div class='alert alert-warning'>
                                <strong>Sesión activa detectada</strong><br>
                                Ya existe una sesión activa para esta cuenta.<br>
                                Iniciada desde: <code>" . htmlspecialchars($sessionResult['existing_session']['ip']) . "</code><br>
                                Última actividad: " . date('d/m/Y H:i:s', $sessionResult['existing_session']['last_activity']) . "<br><br>
                                
                                <form method='POST' action='' style='display:inline;'>
                                    <input type='hidden' name='usr_email' value='" . htmlspecialchars($email) . "'>
                                    <input type='hidden' name='usr_pass' value='" . htmlspecialchars($password) . "'>
                                    <input type='hidden' name='force_logout' value='1'>
                                    <button type='submit' class='btn btn-warning'>
                                        <i class='fa fa-sign-out'></i> Cerrar sesión anterior e ingresar
                                    </button>
                                </form>
                                <a href='login' class='btn btn-default'>Cancelar</a>
                              </div>";
                        return;
                    }
                    
                    // Error al crear sesión
                    $securityLogger->logLoginFailed($email, 1, 0);
                    echo "<br><br><div class='alert alert-danger'>
                            Error al crear la sesión. Por favor intenta nuevamente.
                          </div>";
                    return;
                }

                // =====================================
                // 10. GUARDAR TOKEN EN PHP SESSION
                // =====================================
                $token = $sessionResult['token'];
                $_SESSION["session_token"] = $token;
                $_SESSION["iniciarSesion"] = "ok";
                $_SESSION["id"] = $userId;
                $_SESSION["nombre"] = $userData['nombre'];
                $_SESSION["email"] = $userData['email'];
                $_SESSION["foto"] = $userData['foto'];
                $_SESSION["idRol"] = $userData['idRol'];
                $_SESSION["rol"] = $userData['rol'];

                // =====================================
                // 11. REGISTRAR LOGIN EXITOSO
                // =====================================
                $securityLogger->logLoginSuccess($userId, $email, $token);

                // =====================================
                // 12. REDIRIGIR
                // =====================================
                echo "<script>
                        window.location = 'pedidoRapido';
                      </script>";

            } else {
                
                // ========================================
                // CONTRASEÑA INCORRECTA O USUARIO NO EXISTE
                // ========================================
                
                // Registrar intento fallido
                $attemptResult = $loginAttempts->recordFailedAttempt($email, $clientIp);
                
                // Buscar idUsuario si existe
                $userId = null;
                if (is_array($respuesta) && isset($respuesta['idUsuario'])) {
                    $userId = $respuesta['idUsuario'];
                }
                
                // Registrar en logs según el tipo de bloqueo
                if ($attemptResult['blocked']) {
                    if ($attemptResult['type'] === 'temporary') {
                        $blockedUntil = date('Y-m-d H:i:s', time() + $attemptResult['block_duration']);
                        $securityLogger->logBlockedTemporary($userId, $email, $blockedUntil);
                        
                        $minutesLeft = ceil($attemptResult['block_duration'] / 60);
                        echo "<br><br><div class='alert alert-danger' id='server-block-message'>
                                <strong>Cuenta bloqueada temporalmente</strong><br>
                                Has excedido el número máximo de intentos permitidos.<br>
                                Tu cuenta ha sido bloqueada por <strong>" . $minutesLeft . " minutos</strong>.<br>
                                <small>Intentos: " . $attemptResult['attempts'] . " / " . LOGIN_MAX_ATTEMPTS_TEMP . "</small>
                              </div>
                              <script>
                              $(document).ready(function() {
                                  $('#btn-login').prop('disabled', true).text('Bloqueado');
                                  $('#usr_email, #usr_pass').prop('disabled', true);
                                  $('#block-message').hide();
                              });
                              </script>";
                        return;
                        
                    } else if ($attemptResult['type'] === 'permanent') {
                        $mysqlBlockId = $attemptResult['mysql_block_id'] ?? null;
                        $securityLogger->logBlockedPermanent($userId, $email, $mysqlBlockId);
                        
                        echo "<br><br><div class='alert alert-danger' id='server-block-message'>
                                <strong>Cuenta bloqueada permanentemente</strong><br>
                                Has excedido el número máximo de intentos permitidos.<br>
                                Tu cuenta ha sido bloqueada por razones de seguridad.<br>
                                <small>Contacta al administrador para desbloquear tu cuenta.</small>
                              </div>
                              <script>
                              $(document).ready(function() {
                                  $('#btn-login').prop('disabled', true).text('Bloqueado Permanente');
                                  $('#usr_email, #usr_pass').prop('disabled', true);
                                  $('#block-message').hide();
                              });
                              </script>";
                        return;
                    }
                } else {
                    $remainingAttempts = LOGIN_MAX_ATTEMPTS_TEMP - $attemptResult['attempts'];
                    $securityLogger->logLoginFailed($email, $attemptResult['attempts'], $remainingAttempts, $userId);
                    
                    echo "<br><br><div class='alert alert-danger'>
                            <strong>Error al ingresar</strong><br>
                            Email o contraseña incorrectos.<br>
                            <small>Intentos restantes: " . $remainingAttempts . " de " . LOGIN_MAX_ATTEMPTS_TEMP . "</small>
                          </div>";
                }
            }
        }
    }

    public static function ctrAgregarUsuario($data)
    {
        $tabla = "usuarios";

        $respuestaProducto = UsuariosModel::mdlAgregarUsuario($tabla, $data);

        if ($respuestaProducto["success"] == true) {
            $idUsuario = $respuestaProducto["id"];
            if (isset($data["foto"])) {
              $archivo = $data["foto"];
              if ($archivo) {
                $carpeta = "../upload/users/usuarioImg_" . $idUsuario . "/";
                if (!file_exists($carpeta)) {
                  mkdir($carpeta, 0777, true);
                }
                if (isset($data["foto"]) && $data["foto"]["error"] == 0) {
                  date_default_timezone_set('America/Mexico_City');
                  $fecha = date('Y-m-d H:i:s');
                  if (move_uploaded_file($data["foto"]["tmp_name"], $carpeta . $data["foto"]["name"])) {
                    $url = 'upload/users/usuarioImg_' . $idUsuario . '/' . $data["foto"]["name"];
                    $tabla = "fotos_usuarios";

                    $datos = array(
                      "url" =>  $url,
                      "idUsuario" => $idUsuario,
                      "fecha" => $fecha,
                    );
                    //require_once "../database/fotosEmbarque.model.php";
                    $foto = new UsuariosModel();
                    $respuesta2 = $foto->mdlAgregarFotoUsuario($tabla, $datos);
                    //print_r($respuesta);
    
                    if ($respuesta2 == "ok") {
                    #print_r("entro");exit();
                      $resp = array(
                        "success" => true,
                        "msg" => "ok",
                        "data" => $respuestaProducto
                      );
                    } else {
                      $resp = array(
                        "success" => false,
                        "msg" => "no",
                      );
                    }
                    return $resp;
                  }
                }
                } else {
                    $resp = array(
                    "success" => true,
                    "msg" => "ok",
                    );
                }
            }
    
            $resp = array(
              "success" => true,
              "msg" => "ok",
              "data" => $respuestaProducto
            );
          }
        return $resp;
    }

    /**
     * Get users or user
     */
    public static function ctrMostrarUsuarios($item, $valor)
    {

        $tabla = "usuarios";

        $respuesta = UsuariosModel::mdlMostrarUsuarios($tabla, $item, $valor);

        return $respuesta;
    }


       /**
     * Get user by id
     */
    public static function ctrCategoriaRolController($item, $valor)
    {

        $tabla = "roles";

        $respuesta = UsuariosModel::mdlCategoriaRol($tabla, $item, $valor);

        return $respuesta;
    }

     /**
     * Editar usuario por id 
     */

    public static function ctrEdit($data)
    {
      if(!empty($data)){

          $tabla = "usuarios";
          $respuestaActualizar = UsuariosModel::mdlEditarUsuario($tabla, $data);
            #var_dump($respuestaActualizar);
          if ($respuestaActualizar == "ok") {
            $idUsuario = $data["idUsuario"];
            
            #var_dump($id_fotos);
            //var_dump($data["idFotosUsuarios"]);exit();
            if (isset($data["foto"])) {
              $id_fotos = $data["idFotosUsuarios"];
              
              $archivo = $data["foto"];

              if ($id_fotos != "" || $id_fotos != null) {
                $foto = new UsuariosModel();
                $eliminarRes = $foto->mdlEliminarImg($tabla, $id_fotos);
              }

              if ($archivo) {
                $carpeta = "../upload/users/usuarioImg_" . $idUsuario . "/";
                if (!file_exists($carpeta)) {
                  mkdir($carpeta, 0777, true);
                }
                if (isset($data["foto"]) && $data["foto"]["error"] == 0) {
                  date_default_timezone_set('America/Mexico_City');
                  $fecha = date('Y-m-d H:i:s');
                  if (move_uploaded_file($data["foto"]["tmp_name"], $carpeta . $data["foto"]["name"])) {
                    $url = 'upload/users/usuarioImg_' . $idUsuario . '/' . $data["foto"]["name"];
                    $tabla = "fotos_usuarios";
                    //var_dump($url_pdf);
                    $datos = array(
                      "url" =>  $url,
                      "idUsuario" => $idUsuario,
                      "fecha" => $fecha,
                    );
                    
                        #var_dump($eliminarRes);
                        //require_once "../database/fotosEmbarque.model.php";
                    $foto = new UsuariosModel();
                    $tablaFotos = "fotos_usuarios";
                    $respuesta2 = $foto->mdlAgregarFotoUsuario($tablaFotos, $datos);
                    //print_r($respuesta);
    
                    if ($respuesta2 == "ok") {
                    #print_r("entro");exit();
                      $resp = array(
                        "success" => true,
                        "msg" => "ok",
                        "data" => $respuestaActualizar
                      );
                    } else {
                      $resp = array(
                        "success" => false,
                        "msg" => "no",
                      );
                    }
                
                    return $resp;
                  }
                }
                } else {
                    $resp = array(
                    "success" => true,
                    "msg" => "ok",
                    );
                }
            }
    
            $resp = array(
              "success" => true,
              "msg" => "ok",
              "data" => $respuestaActualizar
            );
          }
            $resp = array(
              "success" => true,
              "msg" => "ok",
            );
          return $resp;
          }
        
    }

    public static function ctrEliminarUsuario($data)
    {
      if(!empty($data)){

          $tabla = "usuarios";
          $respuestaEliminar = UsuariosModel::mdlEliminarUsuario($tabla, $data);
            #var_dump($respuestaActualizar);
          if ($respuestaEliminar == "ok") {
            $idUsuario = $data["idUsuario"];
            
            #var_dump($id_fotos);
            //var_dump($data["foto"]);exit();
            if (isset($data["foto"])) {
              $id_fotos = $data["idFotosUsuarios"];
              
              $archivo = $data["foto"];

              if ($id_fotos != "" || $id_fotos != null) {
                $foto = new UsuariosModel();
                $eliminarRes = $foto->mdlEliminarImg($tabla, $id_fotos);
              }
            }
    
            $resp = array(
              "success" => true,
              "msg" => "ok",
              "data" => $respuestaEliminar
            );
          }
            $resp = array(
              "success" => true,
              "msg" => "ok",
            );
          return $resp;
          }
        
    }


    public static function ctrInfoUserById($item, $valor)
    {
        $tabla = "usuarios";
        $respuesta = UsuariosModel::mdlInfoUserById($tabla, $item, $valor);
        return $respuesta;
    }

    



}

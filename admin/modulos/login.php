<div id="background-login"></div>

<div class="login-box">

<div class="login-logo">
    <img src="images/plantilla/logo_panel.png" class="img-fluid circular-logo">
</div>

    <div class="card">

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Ingresar al sistema
            </p>

            <form method="post" role="login">

                <div class="input-group mb-3">

                    <input type="email" class="form-control" name="usr_email" id="usr_email" placeholder="Correo electrónico" required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>

                </div>

                <div class="input-group mb-3">
                    <input type="password" class="form-control" name="usr_pass" id="usr_pass" placeholder="Contraseña" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <button type="submit" id="btn-login" class="btn btn-primary btn-block">Ingresar</button>
                    </div>
                </div>

                <!-- Mensaje de bloqueo -->
                <div id="block-message" class="alert alert-warning mt-3" style="display:none;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span id="block-text"></span>
                </div>

                <?php 
                    $login = new UsuariosController();
                    $login->ctrIngresoUsuario();
                ?>
            </form>
        </div>
    </div>
</div>

<script>
// Deshabilitar botón si está bloqueado
$(document).ready(function() {
    // 1. Detectar mensaje de bloqueo del servidor (PHP echo)
    if ($('#server-block-message').length > 0) {
        $('#btn-login').prop('disabled', true).text('Bloqueado');
        $('#usr_email, #usr_pass').prop('disabled', true);
        return; // No permitir submit
    }
    
    // 2. Detectar parámetros en URL
    const urlParams = new URLSearchParams(window.location.search);
    const blocked = urlParams.get('blocked');
    
    if (blocked) {
        const minutes = urlParams.get('minutes') || '15';
        disableLogin(minutes);
        return;
    }
    
    // 3. Manejar submit del formulario
    $('form[role="login"]').on('submit', function(e) {
        const btnLogin = $('#btn-login');
        
        // Prevenir submit si ya está bloqueado
        if (btnLogin.prop('disabled')) {
            e.preventDefault();
            return false;
        }
        
        btnLogin.prop('disabled', true).text('Verificando...');
        
        // Se rehabilitará automáticamente si no hay bloqueo
        setTimeout(function() {
            if (!$('#server-block-message').length && !$('#block-message').is(':visible')) {
                btnLogin.prop('disabled', false).text('Ingresar');
            }
        }, 2000);
    });
});

function disableLogin(minutes) {
    const btnLogin = $('#btn-login');
    const blockMessage = $('#block-message');
    const blockText = $('#block-text');
    
    btnLogin.prop('disabled', true).text('Bloqueado');
    blockMessage.show();
    blockText.text(`Cuenta bloqueada. Podrás intentar nuevamente en ${minutes} minutos.`);
    
    // Deshabilitar inputs también
    $('#usr_email, #usr_pass').prop('disabled', true);
}
</script>
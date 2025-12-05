<!DOCTYPE html>
<?php 
    $idUsuario = $_SESSION["id"]; // Asegúrate de que el ID del usuario esté disponible en la sesión
    $idRoll = $_SESSION["idRol"];
    #var_dump($idUsuario);
    $CajasAbiertas = CajaController::ctrVerificarCajaAbierta($idUsuario);

    if (is_array($CajasAbiertas) && count($CajasAbiertas) > 0) {
        $cajaIniciada = true; 
        $type = "hidden";

        // Imprime JavaScript para redirigir
        echo "<script type='text/javascript'>
        window.location.href = 'caja?id=" . $CajasAbiertas[0]["idCaja"] . "';
        </script>";

    } else {
        
        $cajaIniciada = false; 
        $type = "";
    }
?> 
<head>
    <style>
        .caja {
            text-align: center;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .caja i {
            font-size: 4em; /* Tamaño del icono */
        }
        .caja h4 {
            margin-top: 10px;
        }
        .caja-abierta i,
        .caja-abierta h4 {
            color: red; /* Color del icono y del texto para cajas abiertas */
        }

        /* Tamaño del icono más grande en pantallas medianas */
        @media (min-width: 768px) and (max-width: 991px) {
            .caja i {
                font-size: 9vw;
            }
        }
        /* Tamaño del icono aún más grande en pantallas grandes */
        @media (min-width: 992px) {
            .caja i {
                font-size: 11vw;
            }
            .content .row {
                height: 75vh;
            }
        }
    </style>
</head>
<body>
    <?php 
    $Cajas = CajaController::ctrMostrarCaja();
    ?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Cajas</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                        <li class="breadcrumb-item active">Cajas</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section <?php echo $type ?> class="content">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <?php foreach ($Cajas as $caja) { 
                    $idCaja = $caja['idCaja'];
                    $estatus = $caja['estatus']; // Suponiendo que 'estatus' indica si la caja está abierta o cerrada
                    $cajaEstado = $estatus == 0 ? ' caja-disponible' : ' caja-abierta'; 
                    $mensaje = $estatus == 0 ? "Caja $idCaja Disponible" : "Caja $idCaja (Abierta)";
                    $href = $estatus == 0 ? "javascript:void(0)" : "#"; // Evitar enlace si está abierta
                    $dataTarget = $estatus == 0 ? "data-toggle='modal' data-target='#modalMontoInicial' data-id='$idCaja'" : ""; // Evitar modal si está abierta
                ?>
                <div class="mesa<?php echo $cajaEstado; ?>">
                    <a href="<?php echo $href; ?>" class="nav-link dashboardNegro caja" <?php echo $dataTarget; ?>>
                        <i class="material-icons-outlined">point_of_sale</i>
                        <h4><?php echo $mensaje; ?></h4>
                    </a>
                    <?php if ($estatus != 0 && $idRoll == 1) { ?>
                        <p>Monto Total: <?php echo number_format($caja['montoT'], 2, '.', ','); ?></p>
                    <?php } ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </section>
</div>

<!-- Modal para solicitar el monto inicial -->
<div class="modal" id="modalMontoInicial" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Ingresar Monto Inicial</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formAbrirCaja">
                    <input type="hidden" id="idCajaSeleccionada">
                    <input type="hidden" id="idUsuario" value="<?php echo $_SESSION['id']; ?>">
                    <div class="form-group">
                        <label for="">Monto Inicial</label>
                        <input type="tel" class="form-control" id="montoInicial" name="montoInicial" placeholder="Ingresa el monto inicial">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="validarYAbrirCaja()">Aceptar</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('#modalMontoInicial').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); // Botón que activó el modal
        var idCaja = button.data('id'); // Extraer la información de los atributos data-*
        var modal = $(this);
        modal.find('#idCajaSeleccionada').val(idCaja);
    });

    document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("montoInicial").addEventListener("input", function (event) {
        let inputValue = event.target.value.replace(/,/g, ""); // Eliminar comas previas
        if (!isNaN(inputValue) && inputValue !== "") {
            event.target.value = formatNumberWithCommas(inputValue);
        }
    });
});

</script>


    
</body>
</html>

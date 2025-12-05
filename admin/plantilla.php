<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!--=============================
          Titulo del proyecto
    ==============================-->
    <title>Sistema de Control Comanda Perfecta </title>

    <!-- Favicon -->
    <link rel="icon" href="images/plantilla/logo_panel.jpg">

    <!--============================
           PLUGINS DE CSS
    =============================-->
    <link href="https://fonts.googleapis.com/css2?family=Material+Icons+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="plugins/fontawesome-freeV5/css/all.min.css">
    <!-- <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous"> -->
    <link rel="stylesheet" href="dist/css/adminlte.css">
    <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <link rel="stylesheet" href="plugins/chart.js/Chart.min.css">
    <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="plugins/jquery-ui/jquery-ui.min.css">
    <link rel="stylesheet" href="plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/chosen.css">
    <link rel="stylesheet" href="plugins/select2/css/select2.min.css">


    <link rel="stylesheet" href="plugins/toastr/toastr.min.css">

        <!-- -------------------------------------------------------------------------- -->
    <!--                            JAVASCRIPT DE MODULOS                           -->
    <!-- -------------------------------------------------------------------------- -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/jquery-validation/jquery.validate.js"></script>
    <script src="plugins/jquery-validation/additional-methods.js"></script>
    <script src="plugins/jquery-serialize/jquery.serializejson.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
    <script src="plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="plugins/jszip/jszip.min.js"></script>
    <script src="plugins/pdfmake/pdfmake.min.js"></script>
    <script src="plugins/pdfmake/vfs_fonts.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <script src="plugins/sweetalert2/sweetalert2.all.js"></script>
    <script src="plugins/chart.js/Chart.min.js"></script>
    <script src="plugins/moment/moment.min.js"></script>
    <script src="plugins/daterangepicker/daterangepicker.js"></script>
    <script src="plugins/jquery-ui/jquery-ui.min.js"></script>
    <script src="plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
    <script src="plugins/day/dayjs.min.js"></script>

    <script src="plugins/select2/js/select2.min.js"></script>

    <!-- Include Select2 CSS and JS -->
<!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->

    <!-- <script src="https://unpkg.com/dayjs@1.10.7/dayjs.min.js"></script> -->



    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"> -->
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script> -->

    <script src="plugins/troastr/toastr.min.js"></script>




</head>

<body class="hold-transition sidebar-collapse sidebar-mini <?php echo (isset($_SESSION["iniciarSesion"]) && $_SESSION["iniciarSesion"] == "ok") ? "" : "login-page"; ?>">

    <?php
    if (isset($_SESSION["iniciarSesion"]) && $_SESSION["iniciarSesion"] == "ok") {
        $rol = $_SESSION["rol"];
        
        // Definir rutas permitidas por cada rol
        $rutasMesero = ["mesas", "mesa", "pedidos", "pedido", "pedidos", "concentradoPlatillos", "salir", "pedidoRapido"];
        $rutasCajero = ["mesas", "platillosPedidosRecientes", "pedidos", "mesa", "pedido", "cajas", "caja", "pedidosRecientes", "cancelaciones", "salir", "pedidoRapido"];
        $rutasAdmin = ["clientes", "recetario", "historialCajas", "platillosPedidosRecientes", "catInventario", "catPlatillos", "historialGastos", "historialInventario", "inventario","usuarios", "seguridad", "pedidos", "platillos", "mesas", "mesa", "cajas", "caja", "cuentasPagadas", "historialPedidos", "cancelaciones", "pedidosRecientes", "pedido", "salir", "detalleHistorialCaja", "pedidoRapido"];

        // Establecer rutas permitidas según el rol del usuario
        if ($rol === "Mesero") {
            $rutasPermitidas = $rutasMesero;
        } elseif ($rol === "Cajero") {
            $rutasPermitidas = $rutasCajero;
        } elseif ($rol === "SuperAdmin" || $rol === "Administrador") {
            $rutasPermitidas = $rutasAdmin;
        }

        echo '<div class="wrapper">';

        /* -------------------------------------------------------------------------- */
        /*                                 ENCABEZADO                                 */
        /* -------------------------------------------------------------------------- */
        include "modulos/cabezote.php";

        /* -------------------------------------------------------------------------- */
        /*                                    MENU                                    */
        /* -------------------------------------------------------------------------- */
        include "modulos/menu.php";

        /* -------------------------------------------------------------------------- */
        /*                                  CONTENIDO                                 */
        /* -------------------------------------------------------------------------- */
        $rutas = array();
        if (isset($_GET["ruta"])) {
            $rutas = explode("/", $_GET["ruta"]);
            $rutaActual = $rutas[0];

            // Verificar si la ruta está permitida según el rol
            if (in_array($rutaActual, $rutasPermitidas)) {
                // Incluir directamente el archivo correspondiente
                include "modulos/" . $rutaActual . ".php";
            } else {
                // Ruta no permitida para el rol
                include "modulos/404.php";
            }
        } else {
            // Página de inicio por defecto
            include "modulos/pedidoRapido.php";
        }

        /* -------------------------------------------------------------------------- */
        /*                                   FOOTER                                   */
        /* -------------------------------------------------------------------------- */
        include "modulos/footer.php";

        echo '</div>';
    } else {
        // Si no hay sesión iniciada, mostrar la página de login
        include "modulos/login.php";
    }
    ?>


     <!-- -------------------------------------------------------------------------- -->
    <!--                            JAVASCRIPT DE MODULOS                           -->
    <!-- -------------------------------------------------------------------------- -->
    <!--script src="js/catEquipos.js"></script-->
        <!-- este apenas lo agrege -->
    <script src="https://unpkg.com/qz-tray/qz-tray.js"></script>

    
    <script src="utils/fetchData.js"></script>
    <script src="js/functionsGlobals.js"></script> 
    
    <script src="js/plantilla.js"></script>
    <script src="js/cabezote.js"></script>
    <script src="js/dashboard.js"></script>
    <script src="js/usuarios.js"></script>
    <script src="js/platillos.js"></script>
    <script src="js/mesa.js"></script>
    <script src="js/caja.js"></script>
    <script src="js/cuentasPagadas.js"></script>
    <script src="js/historialPedidos.js"></script>
    <script src="js/cancelacion.js"></script>
    <script src="js/pedidosRecientes.js"></script>
    <script src="js/pedidos.js"></script>
    <script src="js/inventario.js"></script>
    <script src="js/historialGastos.js"></script>
    <script src="js/catPlatillos.js"></script>
    <script src="js/catInventario.js"></script>
    <script src="js/recetario.js"></script>
    <script src="js/historialCajas.js"></script>
    <script src="js/pedidoRapido.js"></script>

    <script src="js/platillosPedidosRecientes.js"></script>

    <script src="js/historialCajas.js"></script>
    

    <script src="js/app.js"></script>
    
    

</body>
</html>

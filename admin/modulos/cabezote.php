<!--=======================
    BARRA DE NAVEGACION
========================-->

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- links en el header de lado izquierdo-->
    <ul class="navbar-nav">

        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>

        <li class="nav-item d-none d-sm-inline-block">
            <a href="dashboard" class="nav-link">Dashboard</a>
        </li>

    </ul>

    <!-- links en el header de lado derecho -->
    <ul class="navbar-nav ml-auto">

        <!-- Menu desplegable de Notificaciones -->
        <!--<li class="nav-item dropdown">

            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">15</span>
            </a>

            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                <span class="dropdown-item dropdown-header">15 Notificaciones</span>
                
                <div class="dropdown-divider"></div>

                <a href="#" class="dropdown-item">
                    <i class="fas fa-envelope mr-2"></i> 4 nuevos mensajes
                    <span class="float-right text-muted text-sm">3 minutos</span>
                </a>

                <div class="dropdown-divider"></div>

                <a href="#" class="dropdown-item">
                    <i class="fas fa-users mr-2"></i>
                    8 solicitudes de amistad
                    <span class="float-right text-muted text-sm">
                        12 horas
                    </span>
                </a>

                <div class="dropdown-divider"></div>

                <a href="#" class="dropdown-item">
                    <i class="fas fa-file mr-2"></i>
                    3 nuevos reportes
                    <span class="float-right text-muted text-sm">
                        2 dias
                    </span>
                </a>

                <div class="dropdown-divider"></div>

                <a href="#" class="dropdown-item dropdown-footer">Ver todas las notificaciones</a>

            </div>

        </li>-->

        <!-- Boton para pantalla completa -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        <li class="nav-item">
            <a onclick="darkMode()" class="nav-link" id="darkMode" href="#" role="button">
                <i class="far fa-moon"></i>
            </a>
        </li>

    </ul>

</nav>
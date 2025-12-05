<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- Logo -->
    <a href="cuentasPagadas" class="brand-link">
        <img src="images/plantilla/logo_panel.png" alt="logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Comanda Perfecta</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">

        <!-- User Section -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= isset($_SESSION['foto']) ? $_SESSION['foto'] : 'images/anonymous.png' ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?= $_SESSION['nombre'] ?? 'Usuario' ?></a>
            </div>
        </div>

        <!-- Search Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Buscar" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <!-- General -->
                <?php if ($rol !== "Mesero" && $rol !== "Cajero"): ?>
                <li class="nav-header">GENERAL</li>
                <li class="nav-item">
                    <a href="cuentasPagadas" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Informes</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Operaciones -->
                <li class="nav-header">OPERACIONES</li>
                <?php if (in_array($rol, ["Mesero", "Cajero", "SuperAdmin"])): ?>
                <li class="nav-item">
                    <a href="pedidoRapido" class="nav-link">
                        <i class="nav-icon fas fa-table"></i>
                        <p>Pedidos Rapidos</p>
                    </a>
                </li>
                <?php endif; ?>
                

                <!-- Catálogos -->
                <?php if ($rol !== "Mesero" && $rol !== "Cajero"): ?>
                <li class="nav-header">CATÁLOGOS</li>
                <li class="nav-item">
                    <a href="inventario" class="nav-link">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Inventario</p>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="recetario" class="nav-link">
                        <i class="nav-icon fas fa-box"></i>
                        <p>Recetario</p>
                    </a>
                </li> -->
                <li class="nav-item">
                    <a href="catInventario" class="nav-link">
                        <i class="nav-icon fas fa-boxes"></i>
                        <p>Categorías de Inventario</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="platillos" class="nav-link">
                        <i class="nav-icon fas fa-concierge-bell"></i>
                        <p>Productos</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="catPlatillos" class="nav-link">
                        <i class="nav-icon fas fa-th-list"></i>
                        <p>Categorías de Productos</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="historialGastos" class="nav-link">
                        <i class="nav-icon fas fa-wallet"></i>
                        <p>Gastos</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Finanzas -->
                <?php if ($rol !== "Mesero"): ?>
                    <li class="nav-header">FINANZAS</li>
                    <li class="nav-item">
                        <a href="cajas" class="nav-link">
                            <i class="nav-icon fas fa-cash-register"></i>
                            <p>Cajas</p>
                            <span id="confirmedAccountsNotificationText" class="badge badge-warning navbar-badge" style="display: none;"></span>
                        </a>
                    </li>

                <li class="nav-item">
                    <a href="cancelaciones" class="nav-link">
                        <i class="nav-icon fas fa-ban"></i>
                        <p>Cancelaciones</p>
                        <span id="cancellationNotificationText" class="badge badge-warning navbar-badge" style="display: none;"></span>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Gestión -->
                <?php if ($rol === "SuperAdmin" || $rol === "Administrador"): ?>
                <li class="nav-header">GESTIÓN</li>
                <li class="nav-item">
                    <a href="usuarios" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Usuarios</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="seguridad" class="nav-link">
                        <i class="nav-icon fas fa-shield-alt"></i>
                        <p>Seguridad</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="historialPedidos" class="nav-link">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Historial Cuentas</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="historialCajas" class="nav-link">
                        <i class="nav-icon fas fa-history"></i>
                        <p>Historial Cajas</p>
                    </a>
                </li>
                <?php endif; ?>

                <!-- Salir -->
                <li class="nav-header">SALIR</li>
                <li class="nav-item">
                    <a href="salir" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Cerrar sesión</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>

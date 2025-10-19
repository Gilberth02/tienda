<header class="header">
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <!-- Buscador -->
            <form class="d-flex mx-auto" style="width: 40%;">
                <input class="form-control me-2" type="search" placeholder="Buscar" aria-label="Buscar">
                <button class="btn btn-outline-dark" type="button">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <!-- Menú Admin -->
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <a class="nav-link nav-link-custom" href="inventario.php">
                        <i class="fas fa-warehouse me-1"></i>Inventario
                    </a>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link nav-link-custom active" href="compras.php">
                        <i class="fas fa-truck-loading me-1"></i>Compras
                    </a>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link nav-link-custom" href="usuarios.php">
                        <i class="fas fa-users me-1"></i>Usuarios
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link nav-link-custom dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i>Cuenta
                    </a>
                    <ul class="dropdown-menu dropdown-menu-custom">
                        <li><a class="dropdown-item dropdown-item-custom" href="<?php echo $BASE; ?>/auth/logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i>Cerrar sesión
                        </a></li>
                        <li><a class="dropdown-item dropdown-item-custom" href="#contacto">
                            <i class="fas fa-info-circle me-2"></i>Contacto
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
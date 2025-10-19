<header class="header">
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <!-- LOGO -->
            <a class="navbar-brand navbar-brand-custom" href="<?php echo $BASE; ?>/index.php">
                <img class="icon" src="<?php echo $BASE; ?>/img/icon.png" alt="Logo">
            </a>

            <!-- Barra de búsqueda -->
            <form class="d-flex mx-auto search-form">
                <input class="form-control me-2" type="search" placeholder="Buscar productos" aria-label="Buscar">
                <button class="btn btn-outline-dark" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            <!-- Menú -->
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <a class="nav-link nav-link-custom" href="<?php echo $BASE; ?>/index.php">
                        <i class="fas fa-home me-1"></i>Inicio
                    </a>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link nav-link-custom" href="<?php echo $BASE; ?>/page/producto.php">
                        <i class="fas fa-box-open me-1"></i>Productos
                    </a>
                </li>
                <li class="nav-item me-3">
                    <a class="nav-link nav-link-custom" href="#">
                        <i class="fas fa-shopping-cart me-1"></i>Mi Carrito
                    </a>
                </li>

                <!-- Dropdown Cuenta -->
                <li class="nav-item dropdown">
                    <a class="nav-link nav-link-custom dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user me-1"></i>Cuenta
                    </a>
                    <ul class="dropdown-menu dropdown-menu-custom" aria-labelledby="navbarDropdown">
                        <?php if($pagina_actual == 'sesion'): ?>
                            <li><a class="dropdown-item dropdown-item-custom" href="<?php echo $BASE; ?>/page/registrar.php">
                                <i class="fas fa-user-plus me-2"></i>Registrarse
                            </a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item dropdown-item-custom" href="<?php echo $BASE; ?>/page/sesion.php">
                                <i class="fas fa-sign-in-alt me-2"></i>Ingresar
                            </a></li>
                        <?php endif; ?>
                        <li><a class="dropdown-item dropdown-item-custom" href="#contacto">
                            <i class="fas fa-info-circle me-2"></i>Contacto
                        </a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</header>
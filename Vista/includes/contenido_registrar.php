<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="card shadow" style="max-width:400px; width:100%;">
        <div class="card-body">
            <h3 class="text-center mb-3">Registro de Usuarios</h3>
            <p class="text-center text-muted">Complete todos los campos</p>

            <form method="post" action="<?php echo $BASE; ?>/auth/registrarclientes.php" autocomplete="off">
                <div class="mb-3">
                    <label class="form-label" for="nombre">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingrese nombre" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Correo</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="correo@gmail.com" required>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="minimo 6 caracteres" minlength="6" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Crear cuenta</button>
                </div>
            </form>

            <div class="text-center mt-3">
                <small>¿Ya tienes cuenta? <a href="<?php echo $BASE; ?>/page/sesion.php">Iniciar sesión</a></small>
            </div>
        </div>
    </div>
</div>
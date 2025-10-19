<main>
    <div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
      <div class="card shadow" style="max-width:400px; width:100%;">
        <div class="card-body">
          <h3 class="text-center mb-3">LOGIN</h3>
          <p class="text-center text-muted">Ingrese su correo y contraseña</p>

          <form id="loginForm" method="post" action="<?php echo $BASE; ?>/auth/login.php" autocomplete="off" novalidate>
            <div class="mb-3">
              <label for="email" class="form-label">Correo</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="correo@ejemplo.com" required autocomplete="username">
            </div>

            <div class="mb-4">
              <label for="password" class="form-label">Contraseña</label>
              <input type="password" class="form-control" id="password" name="password" placeholder="mínimo 8 caracteres" required autocomplete="current-password">
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Iniciar sesión</button>
            </div>
          </form>

          <div class="text-center mt-3">
            <small>¿Aún no tienes cuenta?
              <a href="registrar.php">Registrar</a>
            </small>
          </div>
        </div>
      </div>
    </div>
</main>
<?php
require __DIR__ . '/../Configuracionbd/config.php';
require_login('admin');
disable_cache();

require __DIR__ . '/../Configuracionbd/conexion.php';

// Traer usuarios (solo campos visibles)
$sql = "SELECT id, nombre, email, rol FROM usuarios ORDER BY id DESC";
$res = mysqli_query($con, $sql);

function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$BASE = "/tienda";
$titulo = "Usuarios";
$pagina_actual = "usuarios";
$excluir_css_global = true;
$css_especifico = "estilosesion.css";

include '../Vista/includes/cabeza.php';
include '../Vista/includes/navbar_admin.php';
include '../Vista/includes/contenido_usuarios.php';  // ← CON contenido
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
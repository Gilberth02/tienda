<?php
require __DIR__ . '/../Configuracionbd/config.php';
require_login('admin');
disable_cache();

$BASE = "/tienda";
$titulo = "Inventario";
$pagina_actual = "inventario";
$excluir_css_global = true;  //Para no cargar estilos.css y q no se sobre ponga
$css_especifico = "estilosesion.css";

include '../Vista/includes/cabeza.php';
include '../Vista/includes/navbar_admin.php';

?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
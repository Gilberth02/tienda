<?php
require '../Configuracionbd/config.php';
require_login('cliente');
disable_cache();

$BASE = "/tienda";
$titulo = "Productos - Minimarket";
$pagina_actual = "productos";
$js_especifico = "productos.js";  //  para usar el js especifico para la pagina
$css_especifico = "estilosproductos.css";  //  para usar el css especifico para la pagina

include '../Vista/includes/cabeza.php';
include '../Vista/includes/navbar.php';
include '../Vista/includes/banner.php';
include '../Vista/includes/contenido_productos.php';
include '../Vista/includes/pie.php';
?>
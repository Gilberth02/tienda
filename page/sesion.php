<?php
$BASE = "/tienda";
$titulo = "Inicio de sesión";
$pagina_actual = "sesion";
$excluir_css_global = true;
$css_especifico = "estilosesion.css";
$js_especifico = "sesion.js";

include '../Vista/includes/cabeza.php';
include '../Vista/includes/navbar_sesion.php';  
include '../Vista/includes/contenido_sesion.php';

?>
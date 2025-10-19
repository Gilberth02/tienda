<?php
$servidor = "localhost";
$usuario = "root";
$password = "";

$con = mysqli_connect($servidor, $usuario, $password);
if(!$con){ die("Conexión fallida: " . mysqli_connect_error()); }

// Crear BD
$sql = "CREATE DATABASE IF NOT EXISTS bdtienda";
mysqli_query($con, $sql);

echo "Configuración completada - Usuario tienda_user ";
?>
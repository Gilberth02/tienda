<?php 
// Datos de conexion
	$servidor = "localhost";
	$usuario  = "root";
	$password = "";
	$basedatos = "bdtienda";   

	// Cadena de conexión (incluyendo la BD)
	$con = mysqli_connect($servidor, $usuario, $password, $basedatos);

	// Probar la conexión
	if(!$con){
	    die("Conexión fallida: " . mysqli_connect_error());
	}
	

	mysqli_set_charset($con, "utf8mb4");  //para interpretar texto
?>
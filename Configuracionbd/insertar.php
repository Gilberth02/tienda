<?php 
include 'conexion.php';

// insertar el admin
$sql = "INSERT INTO usuarios (nombre, email, password_hash, rol) 
        VALUES ('admin', 'admin@gmail.com', '12345678', 'admin')";

if (mysqli_query($con, $sql)) {
    echo "Usuario administrador creado exitosamente";
} else {
    echo "Error: " . mysqli_error($con);
}
?>
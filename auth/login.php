<?php
session_start();
require __DIR__ . '/../Configuracionbd/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /tienda/page/sesion.php'); 
    exit;
}

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $pass === '') {
    header('Location: /tienda/page/sesion.php?error=datos');
    exit;
}

$sql = "SELECT id, nombre, email, password_hash, rol
        FROM usuarios 
        WHERE email = ? LIMIT 1";

$stmt = mysqli_prepare($con, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($res)) {
    // COMPARACIÓN DIRECTA ORIGINAL - SIN CAMBIOS
    if ($pass === $row['password_hash']) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$row['id'],
            'nombre' => $row['nombre'],
            'email' => $row['email'],
            'rol' => $row['rol'],
            'login_time' => time()
        ];

        // Redirigir según el rol
        if ($row['rol'] === 'admin') {
            header('Location: /tienda/pageadmin/inventario.php');
        } else {
            header('Location: /tienda/page/producto.php');
        }
        exit;
    }
}

// Credenciales incorrectas
header('Location: /tienda/page/sesion.php?error=credenciales');
exit;
?>
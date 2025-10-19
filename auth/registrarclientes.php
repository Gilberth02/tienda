<?php
session_start();
require __DIR__ . '/../Configuracionbd/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /tienda/page/registrar.php");
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$email  = trim($_POST['email'] ?? '');
$pass   = $_POST['password'] ?? '';

if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
    header('Location: /tienda/page/registrar.php?error=datos');
    exit;
}

// Verificar correo existente
$stmt = mysqli_prepare($con, "SELECT id FROM usuarios WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$existe = mysqli_stmt_get_result($stmt);

if ($existe && mysqli_fetch_assoc($existe)) {
    header('Location: /tienda/page/registrar.php?error=email_existe');
    exit;
}

// INSERCIÓN ORIGINAL - SIN CAMBIOS EN PASSWORD
$stmt = mysqli_prepare($con, "INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (?, ?, ?, 'cliente')");
mysqli_stmt_bind_param($stmt, "sss", $nombre, $email, $pass);

if (mysqli_stmt_execute($stmt)) {
    header('Location: /tienda/page/sesion.php?registro=exitoso');
    exit;
} else {
    header('Location: /tienda/page/registrar.php?error=servidor');
    exit;
}
?>
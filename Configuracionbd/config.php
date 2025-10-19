
<?php //restriccion de ruta por rol
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$BASE = '/tienda'; // ruta del proyecto

function require_login(string $rol = null) {
  global $BASE;
  if (empty($_SESSION['user'])) {
    header("Location: {$BASE}/page/sesion.php");
    exit;
  }
  if ($rol && ($_SESSION['user']['rol'] ?? '') !== $rol) {
    http_response_code(403);
    exit('Acceso prohibido');
  }
}

//evita que al volver atras puedas ver el contenido cuando ya estas deslogueado
function disable_cache(): void {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Cache-Control: post-check=0, pre-check=0", false);
    header("Pragma: no-cache");
  }
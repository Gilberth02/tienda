<?php
session_start();
session_unset();               // limpia variables de sesión
session_destroy();             // destruye la sesión del servidor

//evita que guarde los datos al volver atras en  la pagina
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() +0, //elimina la cokki cuando cierras la sesion
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}


header("Location: /tienda/page/sesion.php"); // vuelve al login
exit;

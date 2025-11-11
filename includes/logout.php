<?php
// logout.php en includes/
session_start();

// Limpiar todas las variables de sesión
$_SESSION = [];

// Destruir la sesión
session_unset();
session_destroy();

// Eliminar cookie de sesión (por seguridad adicional)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}


header("Location: ../index.html");
exit;
?>

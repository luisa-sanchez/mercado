<?php
session_start();

if (isset($_POST['cantidades']) && isset($_SESSION['carrito'])) {
    foreach ($_POST['cantidades'] as $index => $cantidad) {
        if (isset($_SESSION['carrito'][$index])) {
            $_SESSION['carrito'][$index]['cantidad'] = max(1, intval($cantidad));
        }
    }
}

header("Location: carrito.php");
exit;
?>

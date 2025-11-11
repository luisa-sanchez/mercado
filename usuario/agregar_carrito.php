<?php
session_start();
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();

// Verificar si el usuario está logueado
if (!isset($_SESSION['id'])) {
    header("Location: ../index.html");
    exit;
}

// Validar si se envió el código del producto
if (!isset($_POST['id_producto']) || !isset($_POST['cantidad'])) {
    header("Location: ver_todos.php");
    exit;
}

$codigo = $_POST['id_producto'];
$cantidad = (int)$_POST['cantidad'];

// Obtener los datos del producto desde la base de datos
$sql = $con->prepare("SELECT codigo, nombre, descripcion, precio, imagen_url FROM productos WHERE codigo = ?");
$sql->execute([$codigo]);
$producto = $sql->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header("Location: ver_todos.php");
    exit;
}

// Crear la sesión del carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$encontrado = false;

// Verificar si el producto ya está en el carrito
foreach ($_SESSION['carrito'] as &$item) {
    if ($item['codigo'] == $codigo) {
        $item['cantidad'] += $cantidad; // sumar cantidad
        $encontrado = true;
        break;
    }
}
unset($item); // romper referencia

// Si no existe en el carrito, agregarlo
if (!$encontrado) {
    $_SESSION['carrito'][] = [
        'codigo' => $producto['codigo'],
        'nombre' => $producto['nombre'],
        'precio' => $producto['precio'],
        'cantidad' => $cantidad,
        'imagen_url' => $producto['imagen_url']
    ];
}

// Redirigir al carrito
header("Location: carrito.php");
exit;
?>

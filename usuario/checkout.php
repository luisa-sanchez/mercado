<?php
session_start();
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();

if (!isset($_SESSION['id'])) {
  header("Location: ../index.html");
  exit;
}

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
  header("Location: carrito.php");
  exit;
}

$id_usuario = $_SESSION['id'];
$carrito = $_SESSION['carrito'];

try {
  $con->beginTransaction();

  // 1️⃣ Crear la compra
  $sql_compra = $con->prepare("INSERT INTO compras (id_usuario, total) VALUES (?, ?)");
  $total = 0;
  foreach ($carrito as $producto) {
    $total += $producto['precio'] * $producto['cantidad'];
  }
  $sql_compra->execute([$id_usuario, $total]);
  $id_compra = $con->lastInsertId();

  // 2️⃣ Insertar los detalles
  $sql_detalle = $con->prepare("INSERT INTO detalle_compra (id_compra, id_producto, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
  foreach ($carrito as $producto) {
    $idProducto = $producto['codigo'] ?? null;
    if (!$idProducto) {
      throw new Exception("Falta el campo 'codigo' en el producto del carrito.");
    }

    $subtotal = $producto['precio'] * $producto['cantidad'];

    $sql_detalle->execute([
      $id_compra,
      $idProducto,
      $producto['cantidad'],
      $producto['precio'],
      $subtotal
    ]);
  }

  // 3️⃣ Vaciar carrito
  unset($_SESSION['carrito']);

  $con->commit();

  echo "<script>
    alert('Compra realizada con éxito');
    window.location.href = 'ver_todos.php';
  </script>";
} catch (Exception $e) {
  $con->rollBack();
  echo "Error al procesar la compra: " . $e->getMessage();
}
?>

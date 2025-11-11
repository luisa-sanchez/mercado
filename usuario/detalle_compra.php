<?php
session_start();
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();

if (!isset($_SESSION['id'])) {
  header("Location: ../index.html");
  exit;
}

$id_usuario = $_SESSION['id'];
$id_compra = $_GET['id'] ?? 0;

// Verificar que la compra pertenezca al usuario logueado
$sql = $con->prepare("SELECT * FROM compras WHERE id = ? AND id_usuario = ?");
$sql->execute([$id_compra, $id_usuario]);
$compra = $sql->fetch(PDO::FETCH_ASSOC);

if (!$compra) {
  die("⚠️ No tienes acceso a esta compra o no existe.");
}

// Obtener detalles de la compra
$sql_detalle = $con->prepare("
  SELECT d.*, p.nombre 
  FROM detalle_compra d
  JOIN productos p ON d.id_producto = p.codigo
  WHERE d.id_compra = ?
");
$sql_detalle->execute([$id_compra]);
$detalles = $sql_detalle->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Detalle de Compra</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center mb-4">🧾 Detalle de Compra #<?= htmlspecialchars($id_compra) ?></h2>

  <a href="historial_compras.php" class="btn btn-outline-primary mb-3">← Volver al historial</a>

  <table class="table table-striped table-bordered bg-white">
    <thead class="table-info">
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio Unitario</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($detalles as $item): ?>
        <tr>
          <td><?= htmlspecialchars($item['nombre']) ?></td>
          <td><?= htmlspecialchars($item['cantidad']) ?></td>
          <td>$<?= number_format($item['precio_unitario'], 2) ?></td>
          <td>$<?= number_format($item['subtotal'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <div class="alert alert-success text-end">
    <strong>Total: $<?= number_format($compra['total'], 2) ?></strong>
  </div>
</div>

</body>
</html>

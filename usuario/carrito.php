<?php
session_start();

// Verifica si hay sesión de usuario activa
if (!isset($_SESSION['id'])) {
  header("Location: ../index.html");
  exit;
}

// Inicializa el carrito si no existe
if (!isset($_SESSION['carrito'])) {
  $_SESSION['carrito'] = [];
}

// Eliminar un producto del carrito
if (isset($_GET['eliminar'])) {
  $codigo = $_GET['eliminar'];
  foreach ($_SESSION['carrito'] as $key => $producto) {
    if ($producto['codigo'] == $codigo) {
      unset($_SESSION['carrito'][$key]);
      $_SESSION['carrito'] = array_values($_SESSION['carrito']); // Reindexar
      break;
    }
  }
  header("Location: carrito.php");
  exit;
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrito'] as $producto) {
  $total += $producto['precio'] * $producto['cantidad'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Carrito de Compras</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Helvetica Neue', Arial, sans-serif;
    }
    .navbar {
      background-color: #ffe600;
    }
    .table img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index_usuario.php">Mercado Libre</a>
    <div class="d-flex">
      <a href="categoria.php" class="btn btn-outline-dark me-2"><i class="bi bi-box-seam"></i> Productos</a>
      <a href="../logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i></a>
    </div>
  </div>
</nav>

<!-- CONTENIDO -->
<div class="container py-5">
  <h2 class="mb-4 text-center"> Carrito de Compras</h2>

  <?php if (empty($_SESSION['carrito'])): ?>
    <div class="alert alert-warning text-center">
      Tu carrito está vacío. <a href="ver_todos.php" class="alert-link">Ver productos</a>.
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle text-center">
        <thead class="table-warning">
          <tr>
            <th>Imagen</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($_SESSION['carrito'] as $producto): ?>
            <tr>
              <td><img src="../admi/<?= htmlspecialchars($producto['imagen_url']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>"></td>
              <td><?= htmlspecialchars($producto['nombre']) ?></td>
              <td>$<?= number_format($producto['precio'], 2) ?></td>
              <td><?= $producto['cantidad'] ?></td>
              <td>$<?= number_format($producto['precio'] * $producto['cantidad'], 2) ?></td>
              <td>
                <a href="carrito.php?eliminar=<?= $producto['codigo'] ?>" class="btn btn-danger btn-sm">
                  <i class="bi bi-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="text-end mt-4">
      <h4>Total: <span class="text-primary">$<?= number_format($total, 2) ?></span></h4>
      <a href="checkout.php" class="btn btn-success btn-lg mt-3">
        <i class="bi bi-credit-card"></i> Finalizar compra
      </a>
    </div>
  <?php endif; ?>
</div>

</body>
</html>

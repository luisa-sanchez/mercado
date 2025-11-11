<?php
session_start();
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();

if (!isset($_SESSION['id'])) {
  header("Location: ../index.html");
  exit;
}

// Validar que se envíe el ID del producto
if (!isset($_GET['id'])) {
  header("Location: categoria.php");
  exit;
}

$id_producto = $_GET['id'];

// Obtener datos del producto
$sql = $con->prepare("SELECT p.codigo, p.nombre, p.descripcion, p.precio, p.imagen_url, c.nombre AS categoria 
                      FROM productos p
                      INNER JOIN categorias c ON p.id_categoria = c.id
                      WHERE p.codigo = ?");
$sql->execute([$id_producto]);
$producto = $sql->fetch(PDO::FETCH_ASSOC);

// Si el producto no existe, redirigir
if (!$producto) {
  header("Location: ver_todos.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($producto['nombre']) ?> | Detalle del Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Helvetica Neue', Arial, sans-serif;
    }
    .navbar {
      background-color: #ffe600;
    }
    .card {
      border: none;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
    }
    .product-img {
      max-width: 100%;
      height: 400px;
      object-fit: cover;
      border-radius: 10px;
    }
    .btn-warning {
      background-color: #ffe600;
      border: none;
      color: #000;
      font-weight: bold;
    }
    .btn-warning:hover {
      background-color: #ffeb3b;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index_usuario.php">Mercado Libre</a>
    <div class="d-flex">
      <a href="ver_todos.php" class="btn btn-outline-dark me-2"><i class="bi bi-box-seam"></i> Productos</a>
      <a href="carrito.php" class="btn btn-outline-dark me-2"><i class="bi bi-cart"></i> Carrito</a>
      <a href="../logout.php" class="btn btn-danger"><i class="bi bi-box-arrow-right"></i></a>
    </div>
  </div>
</nav>

<!-- Contenido principal -->
<div class="container py-5">
  <div class="card p-4">
    <div class="row align-items-center">
      <div class="col-md-6 text-center">
        <img src="../admi/<?= htmlspecialchars($producto['imagen_url']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>" class="product-img">
      </div>
      <div class="col-md-6">
        <h2 class="fw-bold"><?= htmlspecialchars($producto['nombre']) ?></h2>
        <p class="text-muted"><?= htmlspecialchars($producto['descripcion']) ?></p>
        <h4 class="text-primary mb-3">$<?= number_format($producto['precio'], 2) ?></h4>
        <p><strong>Categoría:</strong> <?= htmlspecialchars($producto['categoria']) ?></p>

        <div class="d-flex align-items-center mt-4">
          <form action="agregar_carrito.php" method="POST" class="d-flex align-items-center">
            <input type="hidden" name="id_producto" value="<?= $producto['codigo'] ?>">
            <label for="cantidad" class="me-2 fw-semibold">Cantidad:</label>
            <input type="number" name="cantidad" id="cantidad" value="1" min="1" class="form-control me-3" style="width:90px;">
            <button type="submit" class="btn btn-warning"><i class="bi bi-cart-plus"></i> Agregar al carrito</button>
          </form>
        </div>

        <div class="mt-4">
          <a href="ver_todos.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Volver</a>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>

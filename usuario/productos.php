<?php
require_once '../config/database.php';
$db = new Database();
$con = $db->conectar();

$id_categoria = $_GET['categoria'] ?? 0;

// Traer el nombre de la categoría
$sql_cat = $con->prepare("SELECT nombre FROM categorias WHERE id = ?");
$sql_cat->execute([$id_categoria]);
$categoria = $sql_cat->fetch(PDO::FETCH_ASSOC);

// Traer productos de la categoría
$sql_prod = $con->prepare("SELECT * FROM productos WHERE id_categoria = ?");
$sql_prod->execute([$id_categoria]);
$productos = $sql_prod->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Productos - <?= htmlspecialchars($categoria['nombre'] ?? 'Desconocida') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    header {
      background-color: #ffe600;
      padding: 10px 0;
    }
    header img {
      width: 220px;
      margin-left: 40px;
    }
    .card:hover {
      transform: scale(1.02);
      transition: 0.3s;
    }
  </style>
</head>

<body class="bg-light">
<header>
  <img src="../img/logo.webp" alt="Mercado Libre">
</header>

<div class="container py-5">
  <h1 class="text-center mb-4">
    Productos de <?= htmlspecialchars($categoria['nombre'] ?? 'Categoría no encontrada') ?>
  </h1>

  <div class="text-center mb-4">
    <a href="categoria_admi.php" class="btn btn-secondary">Volver a categorías</a>
  </div>

  <div class="row g-4">
    <?php if (empty($productos)): ?>
      <p class="text-center text-muted">No hay productos registrados en esta categoría.</p>
    <?php else: ?>
      <?php foreach ($productos as $prod): ?>
  <div class="col-md-4">
    <div class="card h-100 shadow-sm border-0">
      <img src="../admi/<?= htmlspecialchars($prod['imagen_url']) ?>" 
      alt="<?= htmlspecialchars($prod['nombre']) ?>" 
      class="card-img-top" 
      style="height:250px; object-fit:cover;">

      <div class="card-body text-center">
        <h5 class="card-title"><?= htmlspecialchars($prod['nombre']) ?></h5>
        <p class="fw-bold text-primary">$<?= number_format($prod['precio'], 2) ?></p>

        <a href="detalle_producto.php?id=<?= $prod['codigo'] ?>" class="btn btn-outline-primary">
          <i class="bi bi-eye"></i> Ver Detalle
        </a>
      </div>
    </div>
  </div>
<?php endforeach; ?>

    <?php endif; ?>
  </div>
</div>

</body>
</html>

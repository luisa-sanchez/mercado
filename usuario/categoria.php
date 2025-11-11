<?php
require_once '../config/database.php';
$db = new Database();
$con = $db->conectar();

// Traer categorías
$sql = $con->prepare("SELECT * FROM categorias");
$sql->execute();
$categorias = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Categorías</title>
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
    </style>
</head>
<body class="bg-light">
<header>
  <img src="../img/logo.webp" alt="Mercado Libre">
</header>
<div class="container py-5">
  <a href="usuario.php" class="btn btn-primary">
  ← Volver al inicio
</a>


<div class="container py-5">
  <h1 class="text-center mb-4">CATEGORÍAS</h1>
  <p class="text-center text-muted mb-5">Selecciona una categoría para ver sus productos</p>

  <div class="row g-4">
    <?php foreach ($categorias as $cat): ?>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0 text-center">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($cat['nombre']) ?></h5>
            <a href="productos.php?categoria=<?= $cat['id'] ?>" class="btn btn-primary mt-3">
              Ver productos
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

</body>
</html>

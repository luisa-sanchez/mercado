<?php
session_start();
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id'])) {
  header("Location: ../login.php");
  exit;
}

// Obtener datos del usuario
$sql = $con->prepare("SELECT nombre, id_rol FROM usuarios WHERE id = ?");
$sql->execute([$_SESSION['id']]);
$user = $sql->fetch(PDO::FETCH_ASSOC);

$sql = $con->prepare("SELECT roles FROM roles WHERE id = ?");
$sql->execute([$user['id_rol']]);
$rol = $sql->fetch(PDO::FETCH_ASSOC);

$nombre = $user['nombre'];
$roles = $rol['roles'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bienvenido | Mercado Libre</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <style>
    body {
      font-family: 'Helvetica Neue', Arial, sans-serif;
      background-color: #f5f5f5;
    }
    .sidebar {
      height: 100vh;
      background-color: #ffe600;
      padding-top: 20px;
      position: fixed;
      width: 250px;
    }
    .sidebar a {
      display: block;
      color: #000;
      padding: 12px 20px;
      text-decoration: none;
      font-weight: 500;
    }
    .sidebar a:hover {
      background-color: #fff176;
      border-radius: 8px;
    }
    .content {
      margin-left: 260px;
      padding: 30px;
    }
    .navbar {
      background-color: #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div class="text-center mb-4">
      <img src="../img/logo.webp" width="150" alt="Logo">
      <div style="text-align:center; background:#ffeb00; padding:10px;">
        <h2><?php echo htmlspecialchars($nombre) . " eres " . htmlspecialchars($roles); ?></h2>
      </div>
    </div>

    <a href="index_usuario.php"><i class="bi bi-house"></i> Inicio</a>
    <a href="ver_categorias.php"><i class="bi bi-grid"></i> Categorías</a>
    <a href="ver_todos.php"><i class="bi bi-box-seam"></i> Productos</a>
    <a href="carrito.php"><i class="bi bi-cart"></i> Mi carrito</a>
    <a href="compras_usuario.php"><i class="bi bi-receipt"></i> Mis compras</a>
    <a href="perfil_usuario.php"><i class="bi bi-person-circle"></i> Mi perfil</a>
    <a href="../includes/logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
  </div>

  <!-- Contenido -->
  <div class="content">
    <nav class="navbar mb-4">
      <div class="container-fluid">
        <h4 class="m-0">Bienvenido al Mercado</h4>
      </div>
    </nav>

    <div class="text-center mb-5">
      <h2>¡Hola <?php echo htmlspecialchars($nombre); ?>!</h2>
      <p class="text-muted">Explora nuestros productos y realiza tus compras fácilmente.</p>
    </div>

    <div class="row">
      <!-- Ver categorías -->
      <div class="col-md-4 mb-4">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <i class="bi bi-grid fs-1 text-primary"></i>
            <h5 class="mt-3">Categorías</h5>
            <p>Explora nuestros productos por categoría</p>
            <a href="categoria.php" class="btn btn-primary">Ver categorías</a>
          </div>
        </div>
      </div>
      <!-- Mis compras -->
      <div class="col-md-4 mb-4">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <i class="bi bi-receipt fs-1 text-success"></i>
            <h5 class="mt-3">Mis Compras</h5>
            <p>Consulta tu historial de compras</p>
            <a href="historial_compras.php" class="btn btn-success">Ver compras</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>

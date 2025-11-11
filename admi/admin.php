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


// Obtener datos del usuario logueado
$sql = $con->prepare("SELECT nombre, id_rol FROM usuarios WHERE id = ?");
$sql->execute([$_SESSION['id']]);
$user = $sql->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die(" Usuario no encontrado en la base de datos.");
}

// Obtener el rol del usuario
$sql = $con->prepare("SELECT roles FROM roles WHERE id = ?");
$sql->execute([$user['id_rol']]);
$rol = $sql->fetch(PDO::FETCH_ASSOC);

if (!$rol) {
    die(" Rol no encontrado en la base de datos.");
}

$nombre = $user['nombre'];
$roles = $rol['roles'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Administrador | Mercado Libre</title>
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

  
  <div class="sidebar">
    <div class="text-center mb-4">
      <img src="../img/logo.webp" width="150" alt="Logo">
      <div style="text-align:center; background:#ffeb00; padding:10px;">
    
    <h2><?php echo $nombre . " eres " . $roles; ?></h2>
</div>
    </div>
    <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
    <a href="productos_admi.php"><i class="bi bi-box-seam"></i> Gestionar Productos</a>
    <a href="usuarios.php"><i class="bi bi-people"></i> Gestionar Usuarios</a>
    <a href="compras.php"><i class="bi bi-cart"></i> Ver Compras</a>
    <a href="perfil.php"><i class="bi bi-person-circle"></i> Mi Perfil</a>
    <a href="../includes/logout.php" class="text-danger"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a>
  </div>

  
  <div class="content">
    <nav class="navbar mb-4">
      <div class="container-fluid">
        <h4 class="m-0">Panel de Control</h4>
      </div>
    </nav>

    <div class="row">
      <!-- Tarjetas resumen -->
      <div class="col-md-4 mb-4">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <i class="bi bi-box-seam fs-1 text-warning"></i>
            <h5 class="mt-3">Productos</h5>
            <p>registros de productos publicados</p>
            <a href="productos_todos.php" class="btn btn-warning text-dark">Ver productos</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <i class="bi bi-people fs-1 text-primary"></i>
            <h5 class="mt-3">CATEGORIAS</h5>
            <p>categorias disponibles</p>
            <a href="categoria_admi.php" class="btn btn-primary">Ver usuarios</a>
          </div>
        </div>
      </div>

      <div class="col-md-4 mb-4">
        <div class="card text-center shadow-sm">
          <div class="card-body">
            <i class="bi bi-cart-check fs-1 text-success"></i>
            <h5 class="mt-3">Compras</h5>
            <p>Consulta las compras realizadas</p>
            <a href="compras.php" class="btn btn-success">Ver compras</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>

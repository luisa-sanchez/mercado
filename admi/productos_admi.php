<?php
session_start();
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();

$id_admin = 1;

// Obtener categorías
$categorias = $con->query("SELECT * FROM categorias")->fetchAll(PDO::FETCH_ASSOC);

// ----- REGISTRAR PRODUCTO -----
if (isset($_POST['guardar'])) {
    $codigo = preg_replace('/[^A-Za-z0-9_-]/', '_', $_POST['codigo']); // Evita caracteres raros
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria = $_POST['categoria']; 
    
    // Crear carpeta con el código del producto
    $carpeta = "uploads/" . $codigo . "/";
    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0777, true);
    }

    $nombreArchivo = basename($_FILES['imagen']['name']);
    $ruta = $carpeta . $nombreArchivo;

    //  Subir imagen
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
        $sql = $con->prepare("INSERT INTO productos (codigo, nombre, descripcion, precio, stock, imagen_url, id_categoria) 
                              VALUES (?, ?, ?, ?, ?, ?, ?)");
        $sql->execute([$codigo, $nombre, $descripcion, $precio, $stock, $ruta, $categoria]);

        echo "<script>alert(' Producto registrado correctamente');</script>";
    } else {
        echo "<script>alert(' Error al subir la imagen');</script>";
    }
}

// ----- MOSTRAR PRODUCTOS -----
$sql = $con->query("SELECT p.*, c.nombre AS categoria_nombre FROM productos p 
                    INNER JOIN categorias c ON p.id_categoria = c.id");
$productos = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel de Productos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff;
      margin: 0;
      padding: 0;
      font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    }
    header {
      background-color: #ffe600;
      padding: 10px 0;
    }
    header img {
      width: 220px;
      margin-left: 40px;
    }
    .titulo {
      text-align: center;
      background-color: #ffe600;
      padding: 40px 0 10px 0;
      font-size: 22px;
      font-weight: 600;
    }
    .registro-container {
      max-width: 400px;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      padding: 30px;
      margin-top: 20px;
    }
    .form-control {
      border-radius: 10px;
    }
    .btn-primary {
      background-color: #3483fa;
      border: none;
      border-radius: 10px;
      width: 100%;
      font-weight: bold;
    }
    .btn-primary:hover {
      background-color: #2968c8;
    }
    .productos-lista {
      margin-top: 40px;
      width: 80%;
    }
    .productos-lista img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
    }
  </style>
</head>

<body>
<header>
  <img src="../img/logo.webp" alt="Mercado Libre">
</header>

<div class="titulo">
  GESTIÓN DE PRODUCTOS
</div>

<div class="p-4 d-flex flex-column align-items-center">

  <!-- FORMULARIO -->
  <div class="registro-container">
    <h2 class="text-center mb-3">Registrar nuevo producto</h2>
    
    <form method="POST" enctype="multipart/form-data" class="mb-4">

      <div class="mb-3">
        <label>Código del producto</label>
        <input type="text" name="codigo" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Nombre del producto</label>
        <input type="text" name="nombre" class="form-control" required>
      </div>

      <!-- SELECT DE CATEGORIA -->
      <div class="mb-3">
        <label>Categoría</label>
        <select name="categoria" class="form-control" required>
          <option value="">Seleccione una categoría</option>
          <?php foreach ($categorias as $cat): ?>
            <option value="<?= $cat['id']; ?>"><?= htmlspecialchars($cat['nombre']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Descripción</label>
        <textarea name="descripcion" class="form-control"></textarea>
      </div>

      <div class="mb-3">
        <label>Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Stock</label>
        <input type="number" name="stock" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Imagen del producto</label>
        <input type="file" name="imagen" class="form-control" accept="image/*" required>
      </div>

      <button type="submit" name="guardar" class="btn btn-primary">Guardar producto</button>
    </form>
  </div>

</div>
</body>
</html>

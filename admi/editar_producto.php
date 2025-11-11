<?php
require_once '../config/database.php';
$db = new Database();
$con = $db->conectar();

// ✅ Verificar si se recibe el ID del producto
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: productos_admi.php");
    exit;
}

$id_producto = $_GET['id'];

// 🔹 Obtener datos del producto
$sql = $con->prepare("SELECT * FROM productos WHERE codigo = ?");
$sql->execute([$id_producto]);
$producto = $sql->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header("Location: productos_admi.php");
    exit;
}

// 🔹 Obtener todas las categorías
$sqlCat = $con->prepare("SELECT * FROM categorias ORDER BY nombre ASC");
$sqlCat->execute();
$categorias = $sqlCat->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Guardar cambios al enviar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $categoria = $_POST['categoria'];
    $stock = $_POST['stock'];

    // Imagen actual
    $imagen_url = $producto['imagen_url'];

    // Si se sube una nueva imagen
    if (!empty($_FILES['imagen']['name'])) {
        $carpeta = "../uploads/";
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $nombre_imagen = basename($_FILES['imagen']['name']);
        $ruta_imagen = $carpeta . $nombre_imagen;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_imagen)) {
            $imagen_url = "uploads/" . $nombre_imagen;
        }
    }

    // ✅ Actualizar producto
    $sqlUpdate = $con->prepare("
        UPDATE productos 
        SET nombre = ?, descripcion = ?, precio = ?, id_categoria = ?, stock = ?, imagen_url = ?
        WHERE codigo = ?
    ");
    $resultado = $sqlUpdate->execute([$nombre, $descripcion, $precio, $categoria, $stock, $imagen_url, $id_producto]);

    if ($resultado) {
        echo "<script>alert('✅ Producto actualizado correctamente'); window.location='productos_admi.php';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Error al actualizar el producto');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="card shadow-lg">
    <div class="card-header bg-warning">
      <h3 class="mb-0">Editar Producto</h3>
    </div>
    <div class="card-body">
      <form action="" method="POST" enctype="multipart/form-data">
        
        <div class="mb-3">
          <label class="form-label">Nombre:</label>
          <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Descripción:</label>
          <textarea name="descripcion" class="form-control" rows="3" required><?= htmlspecialchars($producto['descripcion']) ?></textarea>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Precio:</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="<?= htmlspecialchars($producto['precio']) ?>" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Stock:</label>
            <input type="number" name="stock" class="form-control" value="<?= htmlspecialchars($producto['stock']) ?>" required>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Categoría:</label>
          <select name="categoria" class="form-select" required>
            <option value="">Seleccione una categoría</option>
            <?php foreach ($categorias as $cat): ?>
              <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $producto['id_categoria']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['nombre']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Imagen actual:</label><br>
          <img src="<?= htmlspecialchars($producto['imagen_url']) ?>" alt="Imagen del producto" class="img-thumbnail" width="180">
        </div>

        <div class="mb-3">
          <label class="form-label">Cambiar imagen (opcional):</label>
          <input type="file" name="imagen" class="form-control">
        </div>

        <div class="d-flex justify-content-between mt-4">
          <a href="productos_admi.php" class="btn btn-secondary">Volver</a>
          <button type="submit" class="btn btn-warning">Guardar Cambios</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>

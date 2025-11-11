<?php
require_once '../config/database.php';
$db = new Database();
$con = $db->conectar();

// Traer productos con su categoría correcta
$sql = $con->prepare("
    SELECT p.*, c.nombre AS categoria
    FROM productos p
    LEFT JOIN categorias c ON p.id_categoria = c.id
    ORDER BY p.codigo DESC
");
$sql->execute();
$productos = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Productos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Gestión de Productos</h1>
    <a href="categoria_admi.php" class="btn btn-secondary">Volver a Categorías</a>
  </div>

  <!-- 🔍 Filtro de búsqueda -->
  <div class="input-group mb-4">
    <input type="text" id="busqueda" class="form-control" placeholder="Buscar producto por nombre o descripción...">
    <span class="input-group-text"><i class="bi bi-search"></i></span>
  </div>

  <!-- 🧱 Lista de productos -->
  <div class="row g-4" id="listaProductos">
    <?php foreach ($productos as $prod): ?>
      <div class="col-md-4 producto-card">
        <div class="card h-100 shadow-sm border-0">
          <img src="<?= htmlspecialchars($prod['imagen_url']) ?>" 
               alt="<?= htmlspecialchars($prod['nombre']) ?>" 
               class="card-img-top" style="height:250px;object-fit:cover;">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($prod['nombre']) ?></h5>
            <p class="card-text text-muted small mb-1">
              Categoría: <?= htmlspecialchars($prod['categoria']) ?>
            </p>
            <p class="card-text"><?= htmlspecialchars($prod['descripcion']) ?></p>
            <p class="fw-bold text-primary">$<?= number_format($prod['precio'], 2) ?></p>
          </div>
          <div class="card-footer bg-transparent border-0 text-center">
            <a href="editar_producto.php?id=<?= $prod['codigo'] ?>" class="btn btn-warning btn-sm me-2">
              <i class="bi bi-pencil"></i> Editar
            </a>
            <button class="btn btn-danger btn-sm eliminar-btn" data-id="<?= $prod['codigo'] ?>">
              <i class="bi bi-trash"></i> Eliminar
            </button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<script>
//Filtro de búsqueda
const inputBusqueda = document.getElementById("busqueda");
const cards = document.querySelectorAll(".producto-card");

inputBusqueda.addEventListener("input", () => {
  const texto = inputBusqueda.value.toLowerCase();
  cards.forEach(card => {
    const nombre = card.querySelector(".card-title").textContent.toLowerCase();
    const descripcion = card.querySelector(".card-text").textContent.toLowerCase();
    card.style.display = (nombre.includes(texto) || descripcion.includes(texto)) ? "" : "none";
  });
});

//  Eliminar producto
document.querySelectorAll(".eliminar-btn").forEach(btn => {
  btn.addEventListener("click", async () => {
    if (!confirm("¿Seguro que deseas eliminar este producto?")) return;
    const id = btn.getAttribute("data-id");

    try {
      const res = await axios.post("eliminar_producto.php", new URLSearchParams({ id }));
      alert(res.data.message || "Producto eliminado correctamente");
      location.reload();
    } catch (error) {
      console.error(error);
      alert("Error al eliminar el producto");
    }
  });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
document.querySelectorAll(".eliminar-btn").forEach(btn => {
  btn.addEventListener("click", async () => {
    const id = btn.getAttribute("data-id");

    if (!confirm("¿Seguro que deseas eliminar este producto?")) return;

    try {
      const res = await axios.post("eliminar_producto.php", { id });

      if (res.data.message) {
        alert(res.data.message);
        location.reload(); // 🔁 recarga la página
      } else {
        alert(res.data.error || "Error desconocido al eliminar");
      }

    } catch (error) {
      console.error(error);
      alert("❌ Error al intentar eliminar el producto.");
    }
  });
});
</script>
</body>
</html>

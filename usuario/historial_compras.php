<?php
session_start();
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();

// Verificar sesión
if (!isset($_SESSION['id'])) {
  header("Location: ../index.html");
  exit;
}

$id_usuario = $_SESSION['id'];

// Obtener las compras del usuario
$sql = $con->prepare("SELECT * FROM compras WHERE id_usuario = ? ORDER BY fecha DESC");
$sql->execute([$id_usuario]);
$compras = $sql->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Historial de Compras</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h2 class="text-center mb-4">🛍️ Historial de Compras</h2>

  <div class="mb-3">
    <a href="../index.html" class="btn btn-outline-primary">← Volver al inicio</a>
  </div>

  <?php if (count($compras) > 0): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-hover bg-white">
        <thead class="table-primary text-center">
          <tr>
            <th>ID Compra</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($compras as $compra): ?>
            <tr>
              <td><?= htmlspecialchars($compra['id']) ?></td>
              <td><?= htmlspecialchars($compra['fecha']) ?></td>
              <td>$<?= number_format($compra['total'], 2) ?></td>
              <td class="text-center">
                <a href="detalle_compra.php?id=<?= $compra['id'] ?>" class="btn btn-sm btn-info">
                  Ver Detalles
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-warning text-center">
      No tienes compras registradas.
    </div>
  <?php endif; ?>
</div>

</body>
</html>

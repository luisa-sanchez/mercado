<?php
require_once '../config/database.php';
$db = new Database();
$con = $db->conectar();

header('Content-Type: application/json');

// 🔹 Leer datos del cuerpo JSON o FormData
$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? $_POST['id'] ?? null;

if (!$id) {
    echo json_encode(["error" => "ID no recibido"]);
    exit;
}

try {
    // 🔹 Ejecutar la eliminación
    $sql = $con->prepare("DELETE FROM productos WHERE codigo = ?");
    $resultado = $sql->execute([$id]);

    if ($resultado) {
        echo json_encode(["message" => "✅ Producto eliminado correctamente"]);
    } else {
        echo json_encode(["error" => "❌ No se pudo eliminar el producto"]);
    }

} catch (PDOException $e) {
    echo json_encode(["error" => "⚠️ Error en la base de datos: " . $e->getMessage()]);
}
?>

<?php
require_once '../config/database.php';
$db = new Database();
$con = $db->conectar();

header('Content-Type: application/json; charset=utf-8');

if (!isset($_GET['categoria'])) {
    echo json_encode([]);
    exit;
}

$id_categoria = $_GET['categoria'];

try {
    // Traer productos por categoría
    $sql = $con->prepare("SELECT * FROM productos WHERE id_categoria = ?");
    $sql->execute([$id_categoria]);
    $productos = $sql->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($productos, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    
    echo json_encode([
        "error" => true,
        "mensaje" => $e->getMessage()
    ]);
}
?>

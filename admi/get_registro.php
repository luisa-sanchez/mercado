<?php
require_once("../config/database.php");
$db = new Database();
$con = $db->conectar();

$sql = $con->query("SELECT p.codigo, p.nombre, p.precio, p.fecha_registro, c.nombre AS categoria
                    FROM productos p
                    LEFT JOIN categorias c ON p.id_categoria = c.id
                    ORDER BY p.fecha_registro DESC
                    LIMIT 5");

$data = $sql->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($data);

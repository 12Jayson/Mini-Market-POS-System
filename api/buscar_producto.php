<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

$query = $_GET['q'] ?? '';

if (!empty($query)) {
    // Búsqueda dual: Código exacto o Nombre parcial
    $sql = "SELECT * FROM products WHERE codigo_barras = :q OR nombre LIKE :like_q LIMIT 10";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['q' => $query, 'like_q' => "%$query%"]);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => (bool)$productos, 'data' => $productos]);
}
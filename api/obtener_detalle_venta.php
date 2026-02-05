<?php
require_once '../includes/db.php';
header('Content-Type: application/json');

$id = $_GET['id'] ?? 0;

try {
    // 1. Obtener datos generales de la venta
    $stmtVenta = $pdo->prepare("SELECT s.total, s.fecha_venta, u.username 
                                FROM sales s 
                                JOIN users u ON s.user_id = u.id 
                                WHERE s.id = ?");
    $stmtVenta->execute([$id]);
    $venta = $stmtVenta->fetch(PDO::FETCH_ASSOC);

    // 2. Obtener los productos de esa venta (Usando precio_venta de tu TablePlus)
    $stmtItems = $pdo->prepare("SELECT si.cantidad, si.precio_venta, p.nombre 
                                FROM sale_items si 
                                JOIN products p ON si.product_id = p.id 
                                WHERE si.sale_id = ?");
    $stmtItems->execute([$id]);
    $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'venta' => $venta,
        'items' => $items
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
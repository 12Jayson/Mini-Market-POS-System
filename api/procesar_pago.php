<?php
require_once '../includes/db.php';
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

try {
    $pdo->beginTransaction();

    // 1. Tabla sales: fecha_venta (Coincide con tu captura 3:05:05)
    $stmt = $pdo->prepare("INSERT INTO sales (user_id, total, fecha_venta) VALUES (?, ?, NOW())");
    $stmt->execute([$_SESSION['user_id'], $data['total']]);
    $idVenta = $pdo->lastInsertId();

    foreach ($data['productos'] as $p) {
        // 2. Tabla sale_items: precio_venta (Coincide con tu captura 3:05:40)
        $ins = $pdo->prepare("INSERT INTO sale_items (sale_id, product_id, cantidad, precio_venta) VALUES (?, ?, ?, ?)");
        $ins->execute([$idVenta, $p['id'], $p['cantidad'], $p['precio']]);
        
        // 3. Descontar Stock
        $upd = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
        $upd->execute([$p['cantidad'], $p['id']]);
    }

    $pdo->commit();
    echo json_encode(['success' => true]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
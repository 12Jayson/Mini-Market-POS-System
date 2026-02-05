<?php require_once 'functions.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mini Market System</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <?php if(isLoggedIn()): ?>
    <nav style="background: #2c3e50; padding: 15px; color: white;">
        <div class="container" style="display: flex; justify-content: space-between;">
            <a href="/index.php" style="color: white; font-weight: bold; text-decoration: none;">🛒 MiniMarket</a>
            <ul style="display: flex; gap: 20px; list-style: none; margin: 0;">
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <li><a href="/admin/dashboard.php" style="color: white; text-decoration: none;">Dashboard</a></li>
                    <li><a href="/admin/productos.php" style="color: white; text-decoration: none;">Inventario</a></li>
                <?php endif; ?>
                <li><a href="/caja.php" style="color: white; text-decoration: none;">Punto de Venta</a></li>
                <li><a href="/process.php?action=logout" style="color: #ff7675; text-decoration: none;">Salir</a></li>
            </ul>
        </div>
    </nav>
    <?php endif; ?>
    <div class="container" style="padding: 20px;">
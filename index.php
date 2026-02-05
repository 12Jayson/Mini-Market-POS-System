<?php 
require_once 'includes/functions.php';
// Si ya hay sesión, mandarlo directo al dashboard
if (isLoggedIn()) {
    header("Location: /mini-market/admin/dashboard.php");
    exit();
}
include 'includes/header.php'; 
?>

<div style="max-width: 400px; margin: 80px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; margin-bottom: 20px; font-family: sans-serif;">Iniciar Sesión</h2>
    
    <form action="/process.php?action=login" method="POST">
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px;">Usuario:</label>
            <input type="text" name="username" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
        </div>
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px;">Contraseña:</label>
            <input type="password" name="password" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;" required>
        </div>
        <button type="submit" style="width: 100%; padding: 12px; background: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Entrar al Sistema</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
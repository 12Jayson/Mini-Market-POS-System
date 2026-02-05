<?php 
require_once '../includes/db.php'; 
require_once '../includes/functions.php'; 
require_once '../includes/header.php'; 
requireAuth(); // Solo administradores pueden entrar aquí
?>

<div style="max-width: 500px; margin: 40px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
    <h2 style="color: #2c3e50; text-align: center; margin-bottom: 25px;">👤 Crear Nuevo Usuario</h2>
    
    <form action="../process.php?action=register_user" method="POST">
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nombre de Usuario:</label>
            <input type="text" name="username" required placeholder="Ej: jayson_cajero" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Contraseña:</label>
            <input type="password" name="password" required placeholder="Mínimo 6 caracteres" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Rol del Usuario:</label>
            <select name="role" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; background: white;">
                <option value="cajero">Cajero (Solo ventas)</option>
                <option value="admin">Administrador (Control total)</option>
            </select>
        </div>

        <button type="submit" style="width: 100%; padding: 15px; background: #2c3e50; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; font-size: 1rem;">
            Guardar Usuario
        </button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
<?php 
require_once '../includes/header.php'; 
requireAuth(); 
?>

<div style="max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
    <h2 style="margin-bottom: 20px; color: #2c3e50;">Registrar Nuevo Producto</h2>

    <?php if(isset($_GET['error']) && $_GET['error'] == 'duplicate'): ?>
        <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #f87171;">
            ❌ <strong>Error:</strong> Este código de barras ya existe. Intenta con uno nuevo.
        </div>
    <?php endif; ?>
    
    <form action="../process.php?action=add_product" method="POST">
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Código de Barras:</label>
            <input type="text" name="barcode" autofocus required placeholder="Escanea aquí..." style="width: 100%; padding: 12px; border: 2px solid #3498db; border-radius: 6px; font-size: 1.1rem;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nombre del Producto:</label>
            <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
            <div>
                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Precio:</label>
                <input type="number" step="0.01" name="price" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
            <div>
                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Stock:</label>
                <input type="number" name="stock" required value="0" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
        </div>

        <button type="submit" style="width: 100%; padding: 15px; background: #27ae60; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Guardar Producto
        </button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
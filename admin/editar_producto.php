<?php 
require_once '../includes/db.php'; 
require_once '../includes/functions.php'; 
require_once '../includes/header.php'; 
requireAuth(); 

$id = $_GET['id'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) { die("Producto no encontrado."); }
?>

<div style="max-width: 600px; margin: 20px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
    <h2 style="color: #2c3e50; margin-bottom: 20px;">Editar Producto: <?php echo htmlspecialchars($p['nombre']); ?></h2>
    
    <form action="../process.php?action=edit_product" method="POST">
        <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Código de Barras:</label>
            <input type="text" name="barcode" value="<?php echo htmlspecialchars($p['codigo_barras']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Nombre del Producto:</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($p['nombre']); ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
            <div>
                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Precio:</label>
                <input type="number" step="0.01" name="price" value="<?php echo $p['precio']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
            <div>
                <label style="display: block; font-weight: bold; margin-bottom: 5px;">Stock:</label>
                <input type="number" name="stock" value="<?php echo $p['stock']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>
        </div>

        <button type="submit" style="width: 100%; padding: 15px; background: #3498db; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Actualizar Cambios
        </button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
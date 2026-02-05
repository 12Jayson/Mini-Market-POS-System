<?php 
require_once '../includes/db.php'; 
require_once '../includes/functions.php'; 
require_once '../includes/header.php'; 

requireAuth(); 

// Consultar todos los productos iniciales
$stmt = $pdo->query("SELECT * FROM products ORDER BY nombre ASC");
$productos = $stmt->fetchAll();
?>

<div class="dashboard-container" style="max-width: 1100px; margin: 20px auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
    
    <div class="inventory-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; gap: 20px;">
        <h2 style="margin: 0; color: #2c3e50; min-width: 200px;">🛠️ Panel de Inventario</h2>
        
        <div style="flex-grow: 1;">
            <input type="text" id="busquedaInput" placeholder="🔍 Buscar por nombre o código de barras..." 
                style="width: 100%; padding: 12px 20px; border: 2px solid #edf2f7; border-radius: 10px; font-size: 1rem;">
        </div>

        <a href="agregar_productos.php" style="background: #27ae60; color: white; padding: 12px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; white-space: nowrap;">
            + Registrar Producto
        </a>
    </div>

    <table style="width: 100%; border-collapse: collapse;" id="tablaProductos">
        <thead>
            <tr style="background: #f8fafc; color: #64748b; text-transform: uppercase; font-size: 0.85rem; border-bottom: 2px solid #edf2f7;">
                <th style="padding: 15px; text-align: left;">Código</th>
                <th style="padding: 15px; text-align: left;">Nombre</th>
                <th style="padding: 15px; text-align: left;">Precio</th>
                <th style="padding: 15px; text-align: left;">Stock</th>
                <th style="padding: 15px; text-align: center;">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($productos as $p): ?>
            <tr class="producto-fila" style="border-bottom: 1px solid #f1f5f9;">
                <td class="col-codigo" style="padding: 15px; font-family: monospace; color: #4a5568;"><?php echo htmlspecialchars($p['codigo_barras']); ?></td>
                <td class="col-nombre" style="padding: 15px; font-weight: 500; color: #1a202c;"><?php echo htmlspecialchars($p['nombre']); ?></td>
                <td style="padding: 15px; color: #27ae60; font-weight: bold;">$<?php echo number_format($p['precio'], 2); ?></td>
                <td style="padding: 15px;">
                    <span style="background: <?php echo ($p['stock'] <= 5) ? '#fff5f5' : '#f0fff4'; ?>; color: <?php echo ($p['stock'] <= 5) ? '#c53030' : '#2f855a'; ?>; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: bold;">
                        <?php echo $p['stock']; ?>
                    </span>
                </td>
                <td style="padding: 15px; text-align: center;">
                    <a href="editar_producto.php?id=<?php echo $p['id']; ?>" style="color: #3182ce; text-decoration: none; margin-right: 15px; font-weight: bold;">Editar</a>
                    <a href="../process.php?action=delete_product&id=<?php echo $p['id']; ?>" 
                       style="color: #e53e3e; text-decoration: none; font-weight: bold;"
                       onclick="return confirm('¿Eliminar este producto?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
// Lógica de búsqueda en tiempo real
document.getElementById('busquedaInput').addEventListener('keyup', function() {
    let filtro = this.value.toLowerCase();
    let filas = document.querySelectorAll('.producto-fila');

    filas.forEach(fila => {
        let codigo = fila.querySelector('.col-codigo').textContent.toLowerCase();
        let nombre = fila.querySelector('.col-nombre').textContent.toLowerCase();

        if (codigo.includes(filtro) || nombre.includes(filtro)) {
            fila.style.display = "";
        } else {
            fila.style.display = "none";
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
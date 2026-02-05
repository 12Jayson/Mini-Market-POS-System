<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../index.php'); exit; }

// Consulta usando tus columnas reales: fecha_venta y username
$query = "SELECT s.id, s.total, s.fecha_venta, u.username 
          FROM sales s 
          JOIN users u ON s.user_id = u.id 
          ORDER BY s.fecha_venta DESC";
$ventas = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>📜 Historial de Ventas</h1>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>FECHA</th>
                    <th>HORA</th>
                    <th>TOTAL</th>
                    <th>CAJERO</th>
                    <th>ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($ventas as $v): ?>
                <tr>
                    <td>#<?php echo $v['id']; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($v['fecha_venta'])); ?></td>
                    <td><?php echo date('H:i', strtotime($v['fecha_venta'])); ?></td>
                    <td><strong>$<?php echo number_format($v['total'], 2); ?></strong></td>
                    <td><?php echo htmlspecialchars($v['username']); ?></td>
                    <td>
                        <button class="btn-view" onclick="verDetalle(<?php echo $v['id']; ?>)">👁️ Ver Detalle</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="modal-detalle" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:1000;">
    <div style="background:white; padding:30px; border-radius:15px; width:450px; box-shadow: 0 5px 20px rgba(0,0,0,0.3);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; border-bottom:1px solid #eee; padding-bottom:10px;">
            <h2 id="det-titulo" style="margin:0;">Venta #</h2>
            <button onclick="cerrarModal()" style="border:none; background:none; font-size:24px; cursor:pointer;">&times;</button>
        </div>
        
        <div id="det-info" style="margin-bottom:20px; font-size:14px; color:#666;"></div>

        <table style="width:100%; border-collapse:collapse; margin-bottom:20px;">
            <thead>
                <tr style="border-bottom:2px solid #f4f4f4; color:#888; font-size:12px;">
                    <th align="left">PRODUCTO</th>
                    <th align="center">CANT.</th>
                    <th align="right">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody id="det-lista"></tbody>
        </table>

        <div style="text-align:right; border-top:1px solid #eee; padding-top:15px;">
            <span style="font-size:18px; font-weight:bold;">TOTAL: </span>
            <span id="det-total" style="font-size:22px; font-weight:bold; color:#27ae60;">$0.00</span>
        </div>

        <button onclick="window.print()" style="width:100%; margin-top:20px; padding:10px; background:#34495e; color:white; border:none; border-radius:5px; cursor:pointer;">🖨️ Imprimir Copia</button>
    </div>
</div>

<script>
function verDetalle(id) {
    // Llamamos a la API que consulta los items
    fetch(`../api/obtener_detalle_venta.php?id=${id}`)
    .then(r => r.json())
    .then(res => {
        if(res.success) {
            document.getElementById('det-titulo').innerText = `Venta #${id}`;
            document.getElementById('det-info').innerHTML = `Fecha: ${res.venta.fecha_venta} <br> Cajero: ${res.venta.username}`;
            
            const lista = document.getElementById('det-lista');
            lista.innerHTML = '';
            res.items.forEach(i => {
                const sub = parseFloat(i.precio_venta) * i.cantidad;
                lista.innerHTML += `
                    <tr style="border-bottom:1px solid #fafafa;">
                        <td style="padding:10px 0;">${i.nombre}</td>
                        <td align="center">${i.cantidad}</td>
                        <td align="right">$${sub.toFixed(2)}</td>
                    </tr>`;
            });
            
            document.getElementById('det-total').innerText = `$${parseFloat(res.venta.total).toFixed(2)}`;
            document.getElementById('modal-detalle').style.display = 'flex';
        }
    });
}

function cerrarModal() {
    document.getElementById('modal-detalle').style.display = 'none';
}
</script>

<?php require_once '../includes/footer.php'; ?>
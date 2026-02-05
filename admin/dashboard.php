<?php 
require_once '../includes/db.php'; 
require_once '../includes/functions.php'; 
require_once '../includes/header.php'; 

requireAuth(); 

if ($_SESSION['role'] !== 'admin') {
    header("Location: /caja.php");
    exit();
}
?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>📊 Panel de Control</h1>
        <p>Bienvenido, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>.</p>
    </div>
    
    <?php if(isset($_GET['user_created'])): ?>
        <div class="alert alert-success">✅ Usuario registrado correctamente.</div>
    <?php endif; ?>

    <div class="card history">
        <h3>📜 Historial</h3>
        <p>Revisa todas las ventas realizadas.</p>
        <a href="ventas_historial.php" class="btn-card btn-admin">Ver Reportes</a>
    </div>

    <div class="grid-cards">
        <div class="card sales">
            <h3>Ventas de Hoy</h3>
            <p class="amount">$0.00</p>
            <span style="font-size: 0.8rem; color: #7f8c8d;">Actualizado ahora</span>
        </div>

        <div class="card inventory">
            <h3>Inventario</h3>
            <p>Control de existencias y precios.</p>
            <a href="productos.php" class="btn-card btn-info">Ver Productos</a>
        </div>

        <div class="card users">
            <h3>Usuarios</h3>
            <p>Registra administradores o cajeros.</p>
            <a href="nuevo_usuario.php" class="btn-card btn-admin">+ Crear Usuario</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
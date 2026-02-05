<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$action = $_GET['action'] ?? '';

// --- LOGIN ---
if ($action == 'login') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $u = $stmt->fetch();

    if ($u && password_verify($pass, $u['password_hash'])) {
        $_SESSION['user_id'] = $u['id'];
        $_SESSION['role'] = $u['role'];
        $_SESSION['name'] = $u['username'];
        
        $target = ($u['role'] == 'admin') ? 'admin/dashboard.php' : 'caja.php';
        header("Location: " . $target);
        exit();
    } else {
        header("Location: index.php?error=invalid");
        exit();
    }
}

// --- AGREGAR PRODUCTO (Sincronizado con TablePlus) ---
if ($action == 'add_product') {
    requireAuth();

    $barcode = trim($_POST['barcode'] ?? '');
    $name    = trim($_POST['name'] ?? '');
    $price   = $_POST['price'] ?? 0;
    $stock   = $_POST['stock'] ?? 0;

    if (!empty($barcode) && !empty($name)) {
        try {
            // USANDO TUS COLUMNAS: codigo_barras, nombre, precio, stock
            $stmt = $pdo->prepare("INSERT INTO products (codigo_barras, nombre, precio, stock) VALUES (?, ?, ?, ?)");
            $stmt->execute([$barcode, $name, $price, $stock]);
            
            // Redirección exitosa (ajustada a la raíz)
            header("Location: /admin/productos.php?success=1");
            exit();
        } catch (PDOException $e) {
            // Si sale error aquí, es que el barcode ya existe o la tabla no coincide
            header("Location: /admin/agregar_producto.php?error=duplicate");
            exit();
        }
    } else {
        header("Location: /admin/agregar_producto.php?error=empty");
        exit();
    }
}

// --- LOGOUT ---
if ($action == 'logout') {
    session_destroy();
    header("Location: /index.php");
    exit();
}


// --- ACCIÓN: ELIMINAR PRODUCTO ---
if ($action == 'delete_product') {
    requireAuth();
    $id = $_GET['id'] ?? '';
    if (!empty($id)) {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: /admin/productos.php");
    exit();
}

// --- ACCIÓN: EDITAR PRODUCTO ---
if ($action == 'edit_product') {
    requireAuth();
    $id      = $_POST['id'];
    $barcode = trim($_POST['barcode']);
    $name    = trim($_POST['name']);
    $price   = $_POST['price'];
    $stock   = $_POST['stock'];

    $stmt = $pdo->prepare("UPDATE products SET codigo_barras = ?, nombre = ?, precio = ?, stock = ? WHERE id = ?");
    $stmt->execute([$barcode, $name, $price, $stock, $id]);
    
    header("Location: /admin/productos.php?updated=1");
    exit();
}

// --- ACCIÓN: REGISTRAR NUEVO USUARIO ---
if ($action == 'register_user') {
    requireAuth(); // Seguridad: solo el admin logueado puede crear otros

    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'cajero';

    if (!empty($user) && !empty($pass)) {
        // Encriptamos la contraseña antes de guardarla
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
            $stmt->execute([$user, $hash, $role]);
            
            header("Location: /admin/dashboard.php?user_created=1");
            exit();
        } catch (PDOException $e) {
            die("Error: El nombre de usuario ya existe.");
        }
    }
}

header("Location: /admin/dashboard.php?user_created=1");
exit();
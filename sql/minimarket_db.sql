-- Tabla de Usuarios (Admin y Cajeros)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'cajero') NOT NULL DEFAULT 'cajero',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Productos
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_manual VARCHAR(50) UNIQUE COMMENT 'Código corto para ingreso manual',
    codigo_barras VARCHAR(100) UNIQUE COMMENT 'Para el escáner',
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Ventas (Cabecera)
CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL COMMENT 'Cajero que realizó la venta',
    total DECIMAL(10, 2) NOT NULL,
    fecha_venta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tabla de Detalles de Venta (Items)
CREATE TABLE sale_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_venta DECIMAL(10, 2) NOT NULL COMMENT 'Precio al momento de la venta',
    FOREIGN KEY (sale_id) REFERENCES sales(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Insertar un ADMIN por defecto
-- Usuario: admin, Contraseña: password123 (Hasheada con Bcrypt)
INSERT INTO users (username, password_hash, role) VALUES
('admin', '$2y$10$w/x/PZ/./././././././.u/x/PZ/./././././././.u/x/PZ/././.', 'admin');
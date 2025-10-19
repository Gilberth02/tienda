<?php
include("conexion.php");

// Configurar charset para evitar problemas de caracteres
mysqli_set_charset($con, "utf8mb4");


// Crear tabla Usuarios
$sql = "CREATE TABLE IF NOT EXISTS usuarios(
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(50) NOT NULL,
        
        email VARCHAR(50) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        rol ENUM('admin','vendedor','cliente','delivery') NOT NULL DEFAULT 'cliente',
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_rol (rol),
        INDEX idx_email (email)
    )";
if (mysqli_query($con, $sql)) {
    echo "Tabla 'usuarios' creada con éxito<br>";
} else {
    die("Error: " . mysqli_error($con));
}


// Crear tabla Categorias
$sql = "CREATE TABLE IF NOT EXISTS categorias(
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(50) NOT NULL UNIQUE,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
if (mysqli_query($con, $sql)) {
    echo "Tabla 'categorias' creada con éxito<br>";
} else {
    die("Error: " . mysqli_error($con));
}


// Crear tabla Pedidos
$sql = "CREATE TABLE IF NOT EXISTS pedidos(
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        usuario_id INT UNSIGNED NOT NULL,
        estado ENUM('pendiente','confirmado','preparando','en_camino','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
        direccion_envio VARCHAR(255) NOT NULL,
        total DECIMAL(10,2) NOT NULL CHECK (total >= 0),
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON UPDATE CASCADE ON DELETE RESTRICT,
        INDEX idx_estado (estado), -- INDEX para mejor el rendimineto en las consultas
        INDEX idx_usuario_id (usuario_id) -- INDEX para mejor el rendimineto en las consultas
    )";
if (mysqli_query($con, $sql)) {
    echo "Tabla 'pedidos' creada con éxito<br>";
} else {
    die("Error: " . mysqli_error($con));
}


// Crear tabla Productos
$sql = "CREATE TABLE IF NOT EXISTS productos(
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        categoria_id INT UNSIGNED NOT NULL,
        vendedor_id INT UNSIGNED NOT NULL,
        nombre VARCHAR(150) NOT NULL,
        descripcion TEXT NULL,
        imagen VARCHAR(255) NULL,
        precio DECIMAL(10,2) NOT NULL CHECK (precio >= 0),
        stock INT NOT NULL DEFAULT 0,
        activo TINYINT(1) NOT NULL DEFAULT 1,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON UPDATE CASCADE ON DELETE RESTRICT, -- si se actualiza el id se actualiza de toda las demas tablas , no te permite eliminar 
        FOREIGN KEY (vendedor_id) REFERENCES usuarios(id) ON UPDATE CASCADE ON DELETE RESTRICT,
        INDEX idx_categoria_id (categoria_id), -- INDEX para mejor el rendimineto en las consultas
        INDEX idx_vendedor_id (vendedor_id), -- INDEX para mejor el rendimineto en las consultas
        INDEX idx_activo (activo) -- INDEX para mejor el rendimineto en las consultas
    )";
if (mysqli_query($con, $sql)) {
    echo "Tabla 'productos' creada con éxito<br>";
} else {
    die("Error: " . mysqli_error($con));
}


// Crear tabla Detalle_pedido
$sql = "CREATE TABLE IF NOT EXISTS detalle_pedido(
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        pedido_id INT UNSIGNED NOT NULL,
        producto_id INT UNSIGNED NOT NULL,
        cantidad INT UNSIGNED NOT NULL CHECK (cantidad > 0),
        precio_unitario DECIMAL(10,2) NOT NULL CHECK (precio_unitario >= 0),
        subtotal DECIMAL(10,2) NOT NULL CHECK (subtotal >= 0),
        FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON UPDATE CASCADE ON DELETE CASCADE,
        FOREIGN KEY (producto_id) REFERENCES productos(id) ON UPDATE CASCADE ON DELETE RESTRICT,
        INDEX idx_pedido_id (pedido_id),
        UNIQUE KEY uk_pedido_producto (pedido_id, producto_id)
    )";
if (mysqli_query($con, $sql)) {
    echo "Tabla 'detalle_pedido' creada con éxito<br>";
} else {
    die("Error: " . mysqli_error($con));
}

mysqli_close($con);
?>

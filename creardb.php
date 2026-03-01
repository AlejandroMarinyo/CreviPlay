<?php
// creardb.php - Script para crear la base de datos del estudio de videojuegos
require_once __DIR__ . '/config.php';

$servername = DB_HOST;
$username = DB_USER;
$password = DB_PASSWORD;

// Crear conexión
$conn = new mysqli($servername, $username, $password);

// Verificar conexión
if ($conn->connect_error) { 
    die("Conexión fallida: " . $conn->connect_error); 
}

// Crear base de Datos
$sql = "CREATE DATABASE IF NOT EXISTS EstudioVideojuegos CHARACTER SET utf8 COLLATE utf8_spanish_ci";
if ($conn->query($sql) === TRUE) {
    echo "Base de datos creada exitosamente<br>"; 
} else {
    echo "Error al crear la base de datos:" . $conn->error . "<br>"; 
}

// Seleccionar base de Datos
$conn->select_db(DB_NAME);

// Crear tabla de Usuarios
$sql = "CREATE TABLE IF NOT EXISTS Usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8 COLLATE utf8_spanish_ci";

if ($conn->query($sql) === TRUE) {
    echo "Tabla 'Usuario' creada exitosamente.<br>";
} else {
    echo "Error al crear la tabla Usuario: " . $conn->error . "<br>";
}

// Crear tabla de Videojuegos
$sql = "CREATE TABLE IF NOT EXISTS Videojuego (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    desarrollador VARCHAR(100) NOT NULL,
    plataforma ENUM('PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile', 'Multiplataforma') NOT NULL,
    genero ENUM('Casual', 'Indie', 'Aventura', 'Puzzle', 'Estrategia', 'Simulación', 'Otros') NOT NULL,
    fechaLanzamiento DATE,
    precio DECIMAL(6,2),
    descripcion TEXT,
    estado ENUM('En desarrollo', 'Lanzado', 'En actualización') DEFAULT 'En desarrollo'
) CHARACTER SET utf8 COLLATE utf8_spanish_ci";

if ($conn->query($sql) === TRUE) {
    echo "Tabla 'Videojuego' creada exitosamente.<br>";
} else {
    echo "Error al crear la tabla Videojuego: " . $conn->error . "<br>";
}

// Insertar usuario por defecto (usuario: admin, password: admin123)
$password_hash = password_hash('admin123', PASSWORD_DEFAULT);
$sql = "INSERT INTO Usuario (usuario, password, nombre) VALUES 
    ('admin', '$password_hash', 'Administrador') 
    ON DUPLICATE KEY UPDATE usuario=usuario";

if ($conn->query($sql) === TRUE) {
    echo "Usuario administrador creado (usuario: admin, contraseña: admin123).<br>";
} else {
    echo "Error al crear usuario: " . $conn->error . "<br>";
}

// Insertar datos de ejemplo de videojuegos
$sql = "INSERT INTO Videojuego (titulo, desarrollador, plataforma, genero, fechaLanzamiento, precio, descripcion, estado) VALUES
    ('Puzzle Quest', 'CreviPlay Studios', 'Mobile', 'Puzzle', '2024-01-15', 2.99, 'Un juego de puzzles adictivo con mecánicas innovadoras', 'Lanzado'),
    ('Aventura Indie', 'CreviPlay Studios', 'PC', 'Indie', '2024-03-20', 9.99, 'Una aventura épica con gráficos pixel art', 'Lanzado'),
    ('Casual Runner', 'CreviPlay Studios', 'Multiplataforma', 'Casual', '2024-05-10', 4.99, 'Corre, salta y esquiva en este juego casual', 'En actualización'),
    ('Estrategia Maestra', 'CreviPlay Studios', 'PC', 'Estrategia', NULL, 14.99, 'Construye tu imperio en este juego de estrategia', 'En desarrollo')";

if ($conn->query($sql) === TRUE) {
    echo "Datos de ejemplo insertados exitosamente.<br>";
} else {
    echo "Error al insertar datos: " . $conn->error . "<br>";
}

$conn->close();
echo "<br><a href='index.php'>[Ir al inicio]</a>";
?>

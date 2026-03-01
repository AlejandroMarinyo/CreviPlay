<?php
session_start();

require_once __DIR__ . '/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if($conn->connect_error) { 
    die("Conexión fallida: " . $conn->connect_error); 
}

$usuario = $_POST['usuario'];
$password = $_POST['password'];

// Buscar usuario en la base de datos
$sql = "SELECT id, usuario, password, nombre FROM Usuario WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Verificar contraseña
    if (password_verify($password, $row['password'])) {
        // Login exitoso
        $_SESSION['usuario'] = $row['usuario'];
        $_SESSION['nombre'] = $row['nombre'];
        $_SESSION['id_usuario'] = $row['id'];
        $stmt->close();
        $conn->close();
        header("Location: inicio.php");
        exit();
    } else {
        // Contraseña incorrecta
        $stmt->close();
        $conn->close();
        header("Location: index.php?error=credenciales");
        exit();
    }
} else {
    // Usuario no encontrado
    $stmt->close();
    $conn->close();
    header("Location: index.php?error=credenciales");
    exit();
}
?>

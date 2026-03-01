<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php?error=sesion");
    exit();
}

require_once __DIR__ . '/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
if($conn->connect_error) { 
    die("Conexión fallida: " . $conn->connect_error); 
}

$id = $_GET['id'];

// Usar prepared statements para prevenir SQL injection
$sql = "DELETE FROM Videojuego WHERE codigo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $mensaje = "Videojuego eliminado exitosamente.";
    $tipo = "success";
} else {
    $mensaje = "Error al eliminar videojuego: " . $conn->error;
    $tipo = "error";
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Resultado - CreviPlay Studios</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 500px;
        }
        .success {
            color: #2ecc71;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .error {
            color: #e74c3c;
            font-size: 18px;
            margin-bottom: 20px;
        }
        a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
            margin: 0 10px;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <p class="<?php echo $tipo; ?>"><?php echo $mensaje; ?></p>
        <div>
            <a href="listado_videojuegos.php">Ver listado</a>
            <a href="inicio.php">Inicio</a>
        </div>
    </div>
</body>
</html>

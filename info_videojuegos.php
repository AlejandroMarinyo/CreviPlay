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
$sql = "SELECT * FROM Videojuego WHERE codigo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Información del Videojuego - CreviPlay Studios</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        h1 {
            color: #667eea;
        }
        .nav-links {
            margin-bottom: 20px;
        }
        .nav-links a {
            color: #667eea;
            text-decoration: none;
            margin-right: 15px;
            font-weight: bold;
        }
        .nav-links a:hover {
            text-decoration: underline;
        }
        .info-list {
            list-style: none;
            padding: 0;
        }
        .info-list li {
            padding: 15px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        .info-list li strong {
            color: #667eea;
            display: inline-block;
            min-width: 150px;
        }
        .estado-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
        }
        .estado-lanzado {
            background: #2ecc71;
            color: white;
        }
        .estado-desarrollo {
            background: #f39c12;
            color: white;
        }
        .estado-actualizacion {
            background: #3498db;
            color: white;
        }
        .not-found {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-links">
            <a href="listado_videojuegos.php">← Volver al listado</a>
        </div>
        <h1>🎮 Información del Videojuego</h1>
        
        <?php if ($result->num_rows > 0): 
            $row = $result->fetch_assoc();
        ?>
            <ul class="info-list">
                <li><strong>Código:</strong> <?php echo $row['codigo']; ?></li>
                <li><strong>Título:</strong> <?php echo htmlspecialchars($row['titulo']); ?></li>
                <li><strong>Desarrollador:</strong> <?php echo htmlspecialchars($row['desarrollador']); ?></li>
                <li><strong>Plataforma:</strong> <?php echo $row['plataforma']; ?></li>
                <li><strong>Género:</strong> <?php echo $row['genero']; ?></li>
                <li><strong>Estado:</strong> 
                    <span class="estado-badge estado-<?php 
                        echo strtolower(str_replace(' ', '', $row['estado'])); 
                    ?>">
                        <?php echo $row['estado']; ?>
                    </span>
                </li>
                <?php if ($row['fechaLanzamiento']): ?>
                    <li><strong>Fecha de Lanzamiento:</strong> <?php echo date('d/m/Y', strtotime($row['fechaLanzamiento'])); ?></li>
                <?php endif; ?>
                <?php if ($row['precio']): ?>
                    <li><strong>Precio:</strong> <?php echo number_format($row['precio'], 2, ',', '.'); ?>€</li>
                <?php endif; ?>
                <?php if ($row['descripcion']): ?>
                    <li><strong>Descripción:</strong><br><?php echo nl2br(htmlspecialchars($row['descripcion'])); ?></li>
                <?php endif; ?>
            </ul>
        <?php else: ?>
            <div class="not-found">
                Videojuego no encontrado.
            </div>
        <?php endif; ?>
        
        <?php 
        $stmt->close();
        $conn->close(); 
        ?>
    </div>
</body>
</html>

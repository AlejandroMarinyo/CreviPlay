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

$sql = "SELECT codigo, titulo, desarrollador, plataforma, genero, estado FROM Videojuego ORDER BY codigo DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Listado de Videojuegos - CreviPlay Studios</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 1200px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .actions a {
            color: #667eea;
            text-decoration: none;
            margin-right: 10px;
            padding: 5px 10px;
            border: 1px solid #667eea;
            border-radius: 3px;
            font-size: 12px;
        }
        .actions a:hover {
            background: #667eea;
            color: white;
        }
        .delete-link {
            color: #e74c3c !important;
            border-color: #e74c3c !important;
        }
        .delete-link:hover {
            background: #e74c3c !important;
            color: white !important;
        }
        .empty-message {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
        }
        .estado-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-links">
            <a href="inicio.php">← Volver al inicio</a>
        </div>
        <h1>🎮 Listado de Videojuegos</h1>
        
        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Desarrollador</th>
                        <th>Plataforma</th>
                        <th>Género</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['codigo']; ?></td>
                            <td><strong><?php echo htmlspecialchars($row['titulo']); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['desarrollador']); ?></td>
                            <td><?php echo $row['plataforma']; ?></td>
                            <td><?php echo $row['genero']; ?></td>
                            <td>
                                <span class="estado-badge estado-<?php 
                                    echo strtolower(str_replace(' ', '', $row['estado'])); 
                                ?>">
                                    <?php echo $row['estado']; ?>
                                </span>
                            </td>
                            <td class="actions">
                                <a href="info_videojuegos.php?id=<?php echo $row['codigo']; ?>">Ver Info</a>
                                <a href="edicion_videojuego.php?id=<?php echo $row['codigo']; ?>">Editar</a>
                                <a href="borrar_videojuego.php?id=<?php echo $row['codigo']; ?>" 
                                   class="delete-link" 
                                   onclick="return confirm('¿Estás seguro de eliminar este videojuego?');">Borrar</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-message">
                No hay videojuegos disponibles.
            </div>
        <?php endif; ?>
        
        <?php $conn->close(); ?>
    </div>
</body>
</html>

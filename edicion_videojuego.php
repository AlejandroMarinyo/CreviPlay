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

if ($result->num_rows == 0) {
    $stmt->close();
    $conn->close();
    header("Location: listado_videojuegos.php");
    exit();
}

$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="es" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Editar Videojuego - CreviPlay Studios</title>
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
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: bold;
        }
        input[type="text"],
        input[type="date"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        input[type="text"]:focus,
        input[type="date"]:focus,
        input[type="number"]:focus,
        textarea:focus,
        select:focus {
            border-color: #667eea;
            outline: none;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        input[type="submit"] {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
        }
        input[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-links">
            <a href="listado_videojuegos.php">← Volver al listado</a>
        </div>
        <h1>🎮 Editar Videojuego</h1>
        
        <form action="modificar_videojuego.php" method="post">
            <input type="hidden" name="codigo" value="<?php echo $row['codigo']; ?>">
            
            <div class="form-group">
                <label for="titulo">Título: *</label>
                <input type="text" name="titulo" id="titulo" value="<?php echo htmlspecialchars($row['titulo']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="desarrollador">Desarrollador/Estudio: *</label>
                <input type="text" name="desarrollador" id="desarrollador" value="<?php echo htmlspecialchars($row['desarrollador']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="plataforma">Plataforma: *</label>
                <select name="plataforma" id="plataforma" required>
                    <option value="PC" <?php echo $row['plataforma'] == 'PC' ? 'selected' : ''; ?>>PC</option>
                    <option value="PlayStation" <?php echo $row['plataforma'] == 'PlayStation' ? 'selected' : ''; ?>>PlayStation</option>
                    <option value="Xbox" <?php echo $row['plataforma'] == 'Xbox' ? 'selected' : ''; ?>>Xbox</option>
                    <option value="Nintendo Switch" <?php echo $row['plataforma'] == 'Nintendo Switch' ? 'selected' : ''; ?>>Nintendo Switch</option>
                    <option value="Mobile" <?php echo $row['plataforma'] == 'Mobile' ? 'selected' : ''; ?>>Mobile</option>
                    <option value="Multiplataforma" <?php echo $row['plataforma'] == 'Multiplataforma' ? 'selected' : ''; ?>>Multiplataforma</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="genero">Género: *</label>
                <select name="genero" id="genero" required>
                    <option value="Casual" <?php echo $row['genero'] == 'Casual' ? 'selected' : ''; ?>>Casual</option>
                    <option value="Indie" <?php echo $row['genero'] == 'Indie' ? 'selected' : ''; ?>>Indie</option>
                    <option value="Aventura" <?php echo $row['genero'] == 'Aventura' ? 'selected' : ''; ?>>Aventura</option>
                    <option value="Puzzle" <?php echo $row['genero'] == 'Puzzle' ? 'selected' : ''; ?>>Puzzle</option>
                    <option value="Estrategia" <?php echo $row['genero'] == 'Estrategia' ? 'selected' : ''; ?>>Estrategia</option>
                    <option value="Simulación" <?php echo $row['genero'] == 'Simulación' ? 'selected' : ''; ?>>Simulación</option>
                    <option value="Otros" <?php echo $row['genero'] == 'Otros' ? 'selected' : ''; ?>>Otros</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="fecha">Fecha de Lanzamiento:</label>
                <input type="date" name="fecha" id="fecha" value="<?php echo $row['fechaLanzamiento'] ? date('Y-m-d', strtotime($row['fechaLanzamiento'])) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="precio">Precio (€):</label>
                <input type="number" name="precio" id="precio" step="0.01" min="0" value="<?php echo $row['precio'] ? $row['precio'] : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea name="descripcion" id="descripcion" rows="4"><?php echo htmlspecialchars($row['descripcion']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="estado">Estado: *</label>
                <select name="estado" id="estado" required>
                    <option value="En desarrollo" <?php echo $row['estado'] == 'En desarrollo' ? 'selected' : ''; ?>>En desarrollo</option>
                    <option value="Lanzado" <?php echo $row['estado'] == 'Lanzado' ? 'selected' : ''; ?>>Lanzado</option>
                    <option value="En actualización" <?php echo $row['estado'] == 'En actualización' ? 'selected' : ''; ?>>En actualización</option>
                </select>
            </div>
            
            <input type="submit" value="Modificar Videojuego">
        </form>
    </div>
</body>
</html>

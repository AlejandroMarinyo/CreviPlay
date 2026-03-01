<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php?error=sesion");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Nuevo Videojuego - CreviPlay Studios</title>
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
            <a href="inicio.php">← Volver al inicio</a>
            <a href="listado_videojuegos.php">Listado de videojuegos</a>
        </div>
        <h1>🎮 Añadir Nuevo Videojuego</h1>
        
        <form action="insertar_videojuego.php" method="post">
            <div class="form-group">
                <label for="titulo">Título: *</label>
                <input type="text" name="titulo" id="titulo" required>
            </div>
            
            <div class="form-group">
                <label for="desarrollador">Desarrollador/Estudio: *</label>
                <input type="text" name="desarrollador" id="desarrollador" value="CreviPlay Studios" required>
            </div>
            
            <div class="form-group">
                <label for="plataforma">Plataforma: *</label>
                <select name="plataforma" id="plataforma" required>
                    <option value="">Seleccione una plataforma</option>
                    <option value="PC">PC</option>
                    <option value="PlayStation">PlayStation</option>
                    <option value="Xbox">Xbox</option>
                    <option value="Nintendo Switch">Nintendo Switch</option>
                    <option value="Mobile">Mobile</option>
                    <option value="Multiplataforma">Multiplataforma</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="genero">Género: *</label>
                <select name="genero" id="genero" required>
                    <option value="">Seleccione un género</option>
                    <option value="Casual">Casual</option>
                    <option value="Indie">Indie</option>
                    <option value="Aventura">Aventura</option>
                    <option value="Puzzle">Puzzle</option>
                    <option value="Estrategia">Estrategia</option>
                    <option value="Simulación">Simulación</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="fecha">Fecha de Lanzamiento:</label>
                <input type="date" name="fecha" id="fecha">
            </div>
            
            <div class="form-group">
                <label for="precio">Precio (€):</label>
                <input type="number" name="precio" id="precio" step="0.01" min="0">
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción:</label>
                <textarea name="descripcion" id="descripcion" rows="4"></textarea>
            </div>
            
            <div class="form-group">
                <label for="estado">Estado: *</label>
                <select name="estado" id="estado" required>
                    <option value="En desarrollo" selected>En desarrollo</option>
                    <option value="Lanzado">Lanzado</option>
                    <option value="En actualización">En actualización</option>
                </select>
            </div>
            
            <input type="submit" value="Añadir Videojuego">
        </form>
    </div>
</body>
</html>

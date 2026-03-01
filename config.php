<?php
/**
 * Configuración de la base de datos.
 * En Docker se usan variables de entorno; en local (XAMPP) los valores por defecto.
 */
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: '');
define('DB_NAME', getenv('DB_NAME') ?: 'EstudioVideojuegos');

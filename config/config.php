<?php

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'edicommer');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('BASE_URL', 'http://localhost/EdiCommerMVC/');
define('ASSETS_URL', BASE_URL . 'assets/');

date_default_timezone_set('America/Mexico_City');

define('SHOW_ERRORS', true);

if (SHOW_ERRORS) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

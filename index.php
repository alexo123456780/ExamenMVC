<?php
session_start();

// Cargar configuración
require_once __DIR__ . '/config/config.php';

// Obtener parámetros de la URL
$controller = $_GET['controller'] ?? 'producto';
$action = $_GET['action'] ?? 'index';

// Mapear controladores
$controllerMap = [
    'producto' => 'ProductoController',
    'categoria' => 'CategoriaController'
];

// Validar controlador
if (!isset($controllerMap[$controller])) {
    $controller = 'producto';
}

$controllerClass = $controllerMap[$controller];
$controllerFile = __DIR__ . "/controller/{$controllerClass}.php";

// Verificar que el archivo del controlador existe
if (!file_exists($controllerFile)) {
    die("Error: Controlador no encontrado");
}

// Cargar el controlador
require_once $controllerFile;

// Instanciar el controlador
$controllerInstance = new $controllerClass();

// Verificar que el método existe
if (!method_exists($controllerInstance, $action)) {
    die("Error: Acción no encontrada");
}

// Ejecutar la acción
$controllerInstance->$action();

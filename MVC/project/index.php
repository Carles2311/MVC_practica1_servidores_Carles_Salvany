<?php
session_start();

require_once __DIR__ . '/config/Database.php';
if (!isset($_SESSION['user'])) {

    require_once 'controllers/UserController.php';
    (new UserController())->login();
    exit;
}

$controllerName = $_GET['controller'] ?? 'post';
$action = $_GET['action'] ?? 'index';

$controllerClass = ucfirst($controllerName) . 'Controller';
$controllerFile = 'controllers/' . $controllerClass . '.php';

if (!file_exists($controllerFile)) {
    die('Controlador no encontrado');
}

require_once $controllerFile;

$controller = new $controllerClass();

if (!method_exists($controller, $action)) {
    die('Acción no encontrada');
}

$controller->$action();

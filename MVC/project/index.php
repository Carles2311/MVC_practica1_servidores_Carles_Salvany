<?php
session_start();

require_once __DIR__ . '/config/Database.php';
if (isset($_SESSION['user'])) {
    $action = "posts";
} else {
    $action = "login";
}


switch ($action) {
    case 'login':
        require_once 'controllers/UserController.php';
        (new UserController())->login();
        break;

    case 'posts':
    default:
        require_once 'controllers/PostController.php';
        (new PostController())->index();
        break;
}

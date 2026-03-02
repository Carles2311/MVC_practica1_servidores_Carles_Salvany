<?php

require_once __DIR__ . '/../models/Users.php';

class UserController
{
    private $usersModel;

    public function __construct()
    {
        $this->usersModel = new Users();
    }

    public function login()
    {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->usersModel->login($username, $password);

            if ($user) {

                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'birth' => $user['birth'],
                    'mail' => $user['mail'],
                    'postal' => $user['postal']                    
                ];


                header("Location: index.php?controller=post&action=index");
                exit;
            }

            $error = "Credenciales incorrectas";
        }

        require dirname(__DIR__) . '/views/users/login.php';
    }

    public function logout()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = [];
    session_destroy();
    header("Location: index.php?controller=user&action=login");
    exit;
}
 public function admin()
    {
         $users = Users::getAll();
        require 'views/users/admin.php';
    }
     public function create()
    {
        if ($_SESSION['user']['role'] !== 'admin') {
            die('Acceso denegado');
        }

        require 'views/users/create.php';
    }

    public function store()
    {
        if ($_SESSION['user']['role'] !== 'admin') {
            die('Acceso denegado');
        }

        Users::create(
        $_POST['username'],
        $_POST['mail'],
        $_POST['password'],
        $_POST['postal'],
        $_POST['birth'],
        $_POST['role']
    );

        header("Location: index.php?controller=user&action=admin");
        exit;
    }
    function edit()
    {
        if ($_SESSION['user']['role'] !== 'admin') {
            die('Acceso denegado');
        }

        $user = $this->usersModel->findByID($_GET['id']);

        require 'views/users/edit.php';
    }
    function update()
    {
        if ($_SESSION['user']['role'] !== 'admin') {
            die('Acceso denegado');
        }

        $this->usersModel->update(
            $_GET['id'],
            $_POST['username'],
            $_POST['mail'],
            $_POST['postal'],
            $_POST['birth'],
            $_POST['role']
        );

        header("Location: index.php?controller=user&action=admin");
        exit;
    }
    public function delete()
    {
        if ($_SESSION['user']['role'] !== 'admin') {
            die('Acceso denegado');
        }

        Users::deleteById($_POST['id']);

        header("Location: index.php?controller=user&action=admin");
        exit;
    }

   public function register()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $email    = $_POST['mail'] ?? '';
        $password = $_POST['password'] ?? '';
        $postal   = $_POST['postal'] ?? '';
        $birth    = $_POST['birth'] ?? '';

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        Users::create($username, $email, $passwordHash, $postal, $birth, 'user');

        
    }

    require  '/views/users/register.php';
}

}


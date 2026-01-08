<?php


class UserController {

   public function login()
{
    if (isset($_SESSION['user'])) {
            header('Location: index.php');
            exit;
        }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ;
        $password = $_POST['password'];

        // Usuarios simulados
        $users = [
            'admin' => 'admin123',
            'user'  => 'user123'
        ];

        if (isset($users[$username]) && $users[$username] === $password) {
            $_SESSION['user'] = [
                    'username' => $users[$username]
                ];
        } else {
            $error = "Usuario o contraseña incorrectos";
            echo $error;
        }
    }
    require 'views/users/login.php';
}
}
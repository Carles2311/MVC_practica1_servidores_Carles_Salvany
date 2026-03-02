<?php

require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Users.php';

class PostController
{
    public function index()
    {
    
        $posts = Post::getAll();
        require 'views/posts/index.php';
    }

    public function show()
    {
        if (!isset($_GET['id'])) {
            die('ID de post no especificado');
        }

        $id = $_GET['id'];
        $post = Post::getById($id);
        $usersModel = new Users();
        $creator = $usersModel->findByUsername($post['user_creator']);

        require 'views/posts/show.php';
    }
    public function admin()
    {
        $posts = Post::getAll();
        require 'views/posts/admin.php';
    }

    public function delete()
{
    if (!isset($_POST['id'])) {
        die('ID no especificado');
    }

    $id = $_POST['id'];

    Post::deleteById($id);

    header("Location: index.php?controller=post&action=admin");
    exit;
}
    public function create()
    {
        require 'views/posts/create.php';
    }
    public function store()
{
    if (!isset($_POST['title']) || !isset($_POST['content'])) {
        die('Datos incompletos');
    }

    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_creator = $_SESSION['user']['username']; 

    Post::create($title, $content, $user_creator);

    header("Location: index.php?controller=post&action=create");
    exit;
}

}

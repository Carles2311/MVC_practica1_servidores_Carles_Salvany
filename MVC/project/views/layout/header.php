<!doctype html><html>
    <head>
        <title>Blog MVC</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="assets/css/style.css?v=<?= time() ?>">
    </head>
    <body>
        <header>
            <div class="header-container">
                <div class="logo">
                    <a href="/"><img src="assets/img/logo.png" alt="Logo" width="150px"></a>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.php?controller=post&action=create">Crear Posts</a></li>
                        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                            <li><a href="index.php?controller=post&action=admin">Gestionar Posts</a></li>
                            
                            <li><a href="index.php?controller=user&action=admin">Gestionar Usuarios</a></li>
                        <?php endif; ?>
                    </ul>
                    <a class="logout" href="index.php?controller=user&action=logout">
                    Cerrar sesión
                    </a>

                </nav>
            </div>
        </header>


<style>
    a{ color:white;
    text-decoration:none;
    font-size:19px;
    
}
ul{
    margin-top:12px;
}
    .logout{
        position:absolute;
        left:90%;
        top:2%;
        padding: 8px 16px; 
        background-color: #f00; 
        color: white; 
        text-decoration: none; 
        border-radius: 4px;
    }
</style>
        
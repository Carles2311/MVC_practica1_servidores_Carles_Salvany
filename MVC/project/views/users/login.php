<!doctype html><html>
    <head>
        <title>Blog MVC</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="/assets/css/style.css?v=<?= time() ?>">
    </head>
    <body>
        <div class="bg-morado">
            <div class="login-container">
                <img src="/assets/img/logo.png" alt="Logo" width="250px">
                <form method="POST" action="index.php">

                    <div class="login-element">
                        <h3>Correo electrónico:</h3>
                        <input type="text" name="username" placeholder="Tu nombre"><br>   
                    </div>
                    <div class="login-element">
                        <h3>Contraseña:</h3>
                    <input type="text" name="password" placeholder="Contraseña"><br>  
                    </div>
                    
                    
                    <button type="submit"><strong>LOG IN</strong></button>
                </form>
                <br>
                <a href="index.php?controller=user&action=register"><strong>No tengo una cuenta registrada...</strong></a>
            </div>
        </div>
    

</div>
  

</body>
</html>
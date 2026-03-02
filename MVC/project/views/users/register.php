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
                <form method="POST">
                    <div class="login-element">
                        <h3>Username:</h3>
                        <input type="text" name="username" placeholder="Tu nombre" required>
                    </div>

                    <div class="login-element">
                        <h3>Email:</h3>
                        <input type="email" name="mail" placeholder="Tu correo" required>
                    </div>

                    <div class="login-element">
                        <h3>Password:</h3>
                        <input type="password" name="password" placeholder="Contraseña" required>
                    </div>

                    <div class="login-element">
                        <h3>Postal:</h3>
                        <input type="text" name="postal" placeholder="Código postal">
                    </div>

                    <div class="login-element">
                        <h3>Fecha de nacimiento:</h3>
                        <input type="date" name="birth">
                    </div>

                    
                    <a href="index.php?controller=user&action=login"><strong>Ya tengo una cuenta registrada</strong></a>
                    <button type="submit"><strong>REGISTER</strong></button>
                </form>
                <br>

            </div>
        </div>
    

</div>
  

</body>
</html>
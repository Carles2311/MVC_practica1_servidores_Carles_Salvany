<?php require 'views/layout/header.php'; ?>

<div class="centered-body">
    <div class="login-container">
        <h1>Iniciar sesión</h1>
        <form method="POST">
        <input type="text" name="username" placeholder="Tu nombre"><br>
        <input type="text" name="password" placeholder="Contraseña"><br>
        <button type="submit">Enviar</button>
    </form>
    </div>

</div>
  

<?php require 'views/layout/footer.php'; ?>
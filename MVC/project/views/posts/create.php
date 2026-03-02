<?php require 'views/layout/header.php'; ?>

<h2>Crear nuevo post</h2>

<form method="POST" action="index.php?controller=post&action=store">

<div>
    <h3>Título:</h3><br>
    <input type="text" name="title" required>
</div>

<br>

<div>
    <h3>Contenido:</h3><br>
    <textarea name="content" rows="10" cols="80" required></textarea>
</div>



<button type="submit">Crear Post</button>


</form>

<br>



<a href='index.php?controller=post&action=index'>Volver</a>
<?php require 'views/layout/footer.php'; ?>
<style>
    body{
        text-align: center;
    }
    a{color:blue;}
    button{
        height: 50px;
        width: 200px;
        font-size: 20px;
    }
</style>
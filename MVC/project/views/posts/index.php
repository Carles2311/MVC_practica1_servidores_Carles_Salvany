<?php require 'views/layout/header.php'; ?>

<div class="contenedor">
    <div class="imagen"></div>
<div class="post-container">
    <ul>
        <?php foreach ($posts as $post): ?>
            <li><div class="post-card caja">
                <h2><?= htmlspecialchars($post['title']) ?></h2> <p><?= htmlspecialchars($post['created_at']) ?></p>
                <p><?= htmlspecialchars($post['content']) ?></p>
                <a href="index.php?controller=post&action=show&id=<?= $post['id'] ?>">
                    Leer más...
                </a>
            </div>
        </li>
        <?php endforeach; ?>
    </ul>
</div>
<div class="user_space caja">
    <div class="userProfile">
        <div class="user-image"></div>
        <h2><?php echo $_SESSION['user']['username'];?></h2>
        <br>
        <h2><?php echo $_SESSION['user']['mail'];?></h2>
        <h2><?php echo $_SESSION['user']['birth'];?></h2>
        <h2><?php echo $_SESSION['user']['postal'];?></h2>
    </div>
</div>
</div>

<style>
 
.userProfile{
    width: 27vw;
    height: 75vh;
    background-color:rgba(146, 136, 180, 1);
    margin-top:5vh;
    margin-left: 2.4vw;
    border-radius: 20px;
    text-align:center;
}
.user-image{
    width: 10vw;
    height: 10vw;
    background-image:url(assets/img/fotoperfil.webp);
    background-size: cover;
    border-radius: 50%;
    margin-left: 8.5vw;
    margin-top: 5vh;
}
.contenedor {
  display: flex;
}
</style>

<?php require 'views/layout/footer.php'; ?>

<?php require 'views/layout/header.php'; ?>

<div class="contenedor">
        <div class="imagen"></div>
    <div class="post-view">
        <h1><?= htmlspecialchars($post['title']) ?></h1>
        <p><?= htmlspecialchars($post['created_at']) ?></p>

        <div>
            <?= nl2br(htmlspecialchars($post['content'])) ?>
        </div>

        <div class="backButton" onclick="window.location.href='index.php?controller=post&action=index'"><</div>
    </div>
    <div class="user-space">
        <div class="userIMG"></div>
        <br>
        <strong><?= htmlspecialchars($creator['username']) ?></strong>
    </div>
</div>

<?php require 'views/layout/footer.php'; ?>
<style>
       .imagen{
    position: absolute;
    top: 7%;
    left: 10.1%;
    width: 79.1vw;
    height: 30vh;
    background-color: blueviolet;
    z-index: -10;
}
body{
    background-color: rgba(205, 196, 234, 1);
}

    .post-view{
    background-color: white;
    border: 1px solid rgb(226, 226, 226);
    border-radius: 10px;
    padding: 25px;
    padding-left: 80px;
    margin-right: 40px;
    padding-bottom: 40px;
    margin-bottom: 10px;
    margin-top: 28vh;
    margin-left: 10vw;
    margin-right: 10vw;
    height: 80vh;
}

.post-view a{

    color:rgb(255, 32, 125);
}
h1{

    margin-right:300px;
}

.user-space{
    position:absolute;
    background-color: rgba(146, 136, 180, 1);
    width: 12vw;
    height: 17.5vh;
    top: 30vh;
    left: 75%;
    align-items: center;
    justify-content: center;
    text-align: center;
    border-radius: 10px;
}

.userIMG{
    background-image:url(assets/img/fotoperfil.webp);
    background-size: cover;
    width: 170px;
    height: 170px;
    border-radius: 50%;
    margin-top: -70px;
    margin-left: 28px;
}

.backButton{
    position: absolute;
    top: 41vh;
    left: 11.5vw;
    font-size: 24px;
    color: rgb(255, 32, 125);
    cursor: pointer;
}
</style>
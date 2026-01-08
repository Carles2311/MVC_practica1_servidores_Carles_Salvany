<?php require 'views/layout/header.php'; ?>

<h1 class="text-2xl font-bold">Listado de posts</h1>

<ul>
<?php foreach ($posts as $post): ?>
    <li><div class="post-card">
        <h2><?= htmlspecialchars($post['title']) ?></h2>
        <div class="deco1"></div>
        <p><?= htmlspecialchars($post['content']) ?></p>
    </div>
</li>
<?php endforeach; ?>
</ul>

<?php require 'views/layout/footer.php'; ?>

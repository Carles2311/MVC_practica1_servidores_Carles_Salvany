<?php require 'views/layout/header.php'; ?>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Título</th>
            <th>Contenido</th>
            <th>Autor</th>
            <th>Fecha</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>

        <?php foreach ($posts as $post): ?>
            <tr>
                <td><?= htmlspecialchars($post['id']) ?></td>
                <td><?= htmlspecialchars($post['title']) ?></td>
                <td><?= htmlspecialchars($post['content']) ?></td>
                <td><?= htmlspecialchars($post['user_creator']) ?></td>
                <td><?= htmlspecialchars($post['created_at']) ?></td>
                <td>
    <form method="POST" action="index.php?controller=post&action=delete">
        <input type="hidden" name="id" value="<?= $post['id'] ?>">
        <button type="submit" onclick="return confirm('¿Seguro que quieres borrar este post?');">
            Delete
        </button>
    </form>
</td>
            </tr>
        <?php endforeach; ?>

    </tbody>
</table>

<a href='index.php?controller=post&action=index'>Volver</a>
<?php require 'views/layout/footer.php'; ?>
<style>
    button{
        background-color: red;
        font-size:15px;
        height: 50px;
    }
    a{color:blue;}
</style>

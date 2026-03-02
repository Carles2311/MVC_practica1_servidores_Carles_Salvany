<?php require 'views/layout/header.php'; ?>

<h2>Gestión de Usuarios</h2>

<a href="index.php?controller=user&action=create">Crear usuario</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Role</th>
        <th>Creado</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($users as $user): ?> 
        <tr> 
            <td><?= htmlspecialchars($user['id']) ?></td> 
            <td><?= htmlspecialchars($user['username']) ?></td> 
            <td><?= htmlspecialchars($user['mail']) ?></td> 
            <td><?= htmlspecialchars($user['postal']) ?></td> 
            <td><?= htmlspecialchars($user['birth']) ?></td> 
            <td><?= htmlspecialchars($user['role']) ?></td> 
            <td> 
                <form method="POST" action="index.php?controller=user&action=delete" style="display:inline;"> <input type="hidden" name="id" value="<?= $user['id'] ?>"> 
                <button onclick="return confirm('¿Seguro que quieres borrar este usuario?');"> Delete </button> 
                <button type="button" onclick="window.location.href='index.php?controller=user&action=edit&id=<?= $user['id'] ?>'"> Edit </button>
            </form> 
        </td> 
    </tr> 
    <?php endforeach; ?>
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
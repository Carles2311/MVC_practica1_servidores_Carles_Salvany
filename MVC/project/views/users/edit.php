<?php require 'views/layout/header.php'; ?>
<h2>Editar Usuario</h2>

<form method="POST" action="index.php?controller=user&action=update&id=<?= $user['id'] ?>">

```
<div>
    <label>Username:</label><br>
    <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
</div>

<br>

<div>
    <label>Email:</label><br>
    <input type="email" name="mail" value="<?= htmlspecialchars($user['mail']) ?>" required>
</div>

<br>

<br>

<div>
    <label>Postal:</label><br>
    <input type="text" name="postal" value="<?= htmlspecialchars($user['postal']) ?>">
</div>

<br>

<div>
    <label>Fecha de nacimiento:</label><br>
    <input type="date" name="birth" value="<?= htmlspecialchars($user['birth']) ?>">
</div>

<br>

<div>
    <label>Role:</label><br>
    <select name="role">
        <option value="user">User</option>
        <option value="admin">Admin</option>
    </select>
</div>

<br>

<button type="submit">Editar Usuario</button>
```

</form>

<br>

<a href='index.php?controller=post&action=index'>Volver</a>
<?php require 'views/layout/footer.php'; ?>
<style></style>
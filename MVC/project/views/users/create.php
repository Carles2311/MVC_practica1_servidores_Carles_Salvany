<?php require 'views/layout/header.php'; ?>
<h2>Crear Usuario</h2>

<form method="POST" action="index.php?controller=user&action=store">

```
<div>
    <label>Username:</label><br>
    <input type="text" name="username" required>
</div>

<br>

<div>
    <label>Email:</label><br>
    <input type="email" name="mail" required>
</div>

<br>

<div>
    <label>Password:</label><br>
    <input type="password" name="password" required>
</div>

<br>

<div>
    <label>Postal:</label><br>
    <input type="text" name="postal">
</div>

<br>

<div>
    <label>Fecha de nacimiento:</label><br>
    <input type="date" name="birth">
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

<button type="submit">Crear Usuario</button>
```

</form>

<br>

<a href='index.php?controller=post&action=index'>Volver</a>
<?php require 'views/layout/footer.php'; ?>
<style></style>
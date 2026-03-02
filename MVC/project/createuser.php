<?php

$password = '123456'; // contraseña que quieras
$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;
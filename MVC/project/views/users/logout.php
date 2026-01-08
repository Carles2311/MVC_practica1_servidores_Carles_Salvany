<?php 

session_destroy();
header("Location: ./index.php?controller=user&action=login");
exit();
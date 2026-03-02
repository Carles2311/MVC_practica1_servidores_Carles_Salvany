<?php
class Database {
    public static function connect() {
        $db = new PDO(
            "mysql:host=db;dbname=blog_db;charset=utf8mb4",
            "blog_user",
            "blog_pass",
        );
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $db;
    }
}



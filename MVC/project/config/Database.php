<?php

class Database
{
    private static $instance = null;
    public $pdo;

    private function __construct()
    {
        $this->pdo = new PDO(
            "mysql:host=db;dbname=blog_db;charset=utf8mb4",
            "blog_user",
            "blog_pass",
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]
        );
    }

    public static function getInstance()
    {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
}

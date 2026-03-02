<?php

require_once __DIR__ . '/../config/Database.php';

class Post
{
    public static function getAll()
    {
        $db = Database::connect();

        $stmt = $db->query(
            "SELECT *
             FROM posts 
             ORDER BY created_at DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public static function getById($id)
{
    $db = Database::connect();

    $stmt = $db->prepare(
        "SELECT title, content, created_at, user_creator 
         FROM posts 
         WHERE id = :id"
    );

    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public static function deleteById($id)
{
    $db = Database::connect();

    $stmt = $db->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$id]);
}

public static function create($title, $content, $user_creator)
{
    $db = Database::connect();

    $stmt = $db->prepare("
        INSERT INTO posts (title, content, created_at, user_creator)
        VALUES (?, ?, NOW(), ?)
    ");

    $stmt->execute([$title, $content, $user_creator]);
}

}


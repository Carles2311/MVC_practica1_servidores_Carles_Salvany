<?php 

require_once __DIR__ . '/../config/Database.php';

class Users
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }


    public function findByUsername($username)
    {
        $stmt = $this->db->prepare(
            "SELECT id, username, password, mail, birth, postal, role FROM users WHERE username = ?"
        );

        $stmt->execute([$username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function findByID($id)
    {
        $stmt = $this->db->prepare(
            "SELECT id, username, password, mail, birth, postal, role FROM users WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function update($id, $username, $mail, $postal, $birth, $role)
    {

        $stmt = $this->db->prepare("
            UPDATE users
            SET username = ?, mail = ?, postal = ?, birth = ?, role = ?
            WHERE id = ?
        ");

        $stmt->execute([
             $username,
            $mail,
            $postal,
            $birth,
            $role,
            $id
        ]);
    }
  public function login($username, $password)
{
    $stmt = $this->db->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);


    if ($user && password_verify($password, $user['password'])) {
    return $user;
}


    return false;
}


     public static function getAll()
    {
        $db = Database::connect();
       return $db->query("
        SELECT id, username, mail, postal, birth, role
        FROM users
        ORDER BY id DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create($username, $mail, $password, $postal, $birth, $role)
    {
        $db = Database::connect();

        $stmt = $db->prepare("
            INSERT INTO users (username, mail, password, postal, birth, role)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
             $username,
            $mail,
            password_hash($password, PASSWORD_DEFAULT),
            $postal,
            $birth,
            $role
        ]);
    }

    public static function deleteById($id)
    {
        $db = Database::connect();
        $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
    }

}

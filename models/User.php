<?php

class User {
    public $id;
    public $name;
    public $email;
    public $created_at;

    public function __construct($data) {
        $this->id = (int)$data['id'];
        $this->name = htmlspecialchars($data['name'] ?? '');
        $this->email = htmlspecialchars($data['email'] ?? '');
        $this->created_at = $data['created_at'] ?? null;
    }

    public static function getAll($db) {
        $sql = "SELECT * FROM users ORDER BY name";
        $rows = $db->fetchAll($sql);
        
        $users = [];
        foreach ($rows as $row) {
            $users[] = new User($row);
        }
        return $users;
    }

    public static function findById($db, $id) {
        $sql = "SELECT * FROM users WHERE id = ?";
        $row = $db->fetchOne($sql, [$id]);
        
        if (!$row) return null;
        return new User($row);
    }
}
?>
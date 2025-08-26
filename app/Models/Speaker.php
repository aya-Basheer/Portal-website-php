<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Speaker {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM speakers ORDER BY name ASC");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM speakers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

public function getByName(string $name): ?array {
    $stmt = $this->db->prepare("SELECT * FROM speakers WHERE name = ?");
    $stmt->execute([$name]);
    return $stmt->fetch() ?: null;
}


    
    public function create(string $name): int {
        $stmt = $this->db->prepare("INSERT INTO speakers (name) VALUES (?)");
        $stmt->execute([$name]);
        return (int)$this->db->lastInsertId();
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM speakers WHERE id=?");
        return $stmt->execute([$id]);
    }
}

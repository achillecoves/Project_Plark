<?php
require_once __DIR__ . '/../config/database.php';

class Parking {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->query('SELECT * FROM parking')->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM parking WHERE id_parking = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
?>
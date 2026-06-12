<?php
require_once __DIR__ . '/../config/database.php';

class Place {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getDisponiblesByParking(int $idParking): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM place WHERE id_parking = ? AND disponible = 1 ORDER BY numero_place'
        );
        $stmt->execute([$idParking]);
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM place WHERE id_place = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function setDisponible(int $id, bool $disponible): void {
        $stmt = $this->db->prepare('UPDATE place SET disponible = ? WHERE id_place = ?');
        $stmt->execute([(int)$disponible, $id]);
    }
}
?>
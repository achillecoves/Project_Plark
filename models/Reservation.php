<?php
require_once __DIR__ . '/../config/database.php';

class Reservation {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function create(int $idUser, string $dateDebut, int $duree, float $prixTotal): int {
        $stmt = $this->db->prepare(
            'INSERT INTO reservation (id_user, date_debut, duree_heures, prix_total, statut)
             VALUES (?, ?, ?, ?, "confirmee")'
        );
        $stmt->execute([$idUser, $dateDebut, $duree, $prixTotal]);
        return (int)$this->db->lastInsertId();
    }

    public function attachPlace(int $idReservation, int $idPlace, float $prixUnitaire): void {
        $stmt = $this->db->prepare(
            'INSERT INTO reservation_place (id_reservation, id_place, prix_unitaire) VALUES (?, ?, ?)'
        );
        $stmt->execute([$idReservation, $idPlace, $prixUnitaire]);
    }

    public function getByUser(int $idUser): array {
        $stmt = $this->db->prepare(
            'SELECT r.*, p.numero_place, pk.nom AS nom_parking
             FROM reservation r
             JOIN reservation_place rp ON r.id_reservation = rp.id_reservation
             JOIN place p ON rp.id_place = p.id_place
             JOIN parking pk ON p.id_parking = pk.id_parking
             WHERE r.id_user = ?
             ORDER BY r.date_debut DESC'
        );
        $stmt->execute([$idUser]);
        return $stmt->fetchAll();
    }

    public function annuler(int $idReservation, int $idUser): bool {
        $stmt = $this->db->prepare(
            'UPDATE reservation SET statut = "annulee"
             WHERE id_reservation = ? AND id_user = ? AND statut = "confirmee"'
        );
        $stmt->execute([$idReservation, $idUser]);
        return $stmt->rowCount() > 0;
    }
}
?>
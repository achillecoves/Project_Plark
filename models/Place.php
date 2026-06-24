<?php
require_once __DIR__ . '/../config/database.php';

class Place {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getDisponiblesByParking(int $idParking, ?string $dateDebut = null, ?int $duree = null): array {
        if ($dateDebut && $duree) {
            $stmt = $this->db->prepare("
                SELECT p.* FROM place p
                WHERE p.id_parking = :id_parking
                AND p.disponible = 1
                AND p.id_place NOT IN (
                    SELECT rp.id_place
                    FROM reservation_place rp
                    JOIN reservation r ON r.id_reservation = rp.id_reservation
                    WHERE r.statut IN ('confirmee', 'en_attente')
                    AND (
                        :date_debut < DATE_ADD(r.date_debut, INTERVAL r.duree_heures HOUR)
                        AND DATE_ADD(:date_debut2, INTERVAL :duree HOUR) > r.date_debut
                    )
                )
                ORDER BY p.numero_place
            ");
            $stmt->execute([
                'id_parking'  => $idParking,
                'date_debut'  => $dateDebut,
                'date_debut2' => $dateDebut,
                'duree'       => $duree,
            ]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT * FROM place WHERE id_parking = ? AND disponible = 1 ORDER BY numero_place'
            );
            $stmt->execute([$idParking]);
        }
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM place WHERE id_place = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function isDisponible(int $idPlace, string $dateDebut, int $duree): bool {
        $place = $this->getById($idPlace);
        if (!$place || !$place['disponible']) return false;

        $stmt = $this->db->prepare("
            SELECT COUNT(*) FROM reservation_place rp
            JOIN reservation r ON r.id_reservation = rp.id_reservation
            WHERE rp.id_place = :id_place
            AND r.statut IN ('confirmee', 'en_attente')
            AND (
                :date_debut < DATE_ADD(r.date_debut, INTERVAL r.duree_heures HOUR)
                AND DATE_ADD(:date_debut2, INTERVAL :duree HOUR) > r.date_debut
            )
        ");
        $stmt->execute([
            'id_place'    => $idPlace,
            'date_debut'  => $dateDebut,
            'date_debut2' => $dateDebut,
            'duree'       => $duree,
        ]);
        return (int)$stmt->fetchColumn() === 0;
    }

    public function setDisponible(int $id, bool $disponible): void {
        $stmt = $this->db->prepare('UPDATE place SET disponible = ? WHERE id_place = ?');
        $stmt->execute([(int)$disponible, $id]);
    }
}
?>
<?php
require_once __DIR__ . '/../models/Parking.php';
require_once __DIR__ . '/../models/Place.php';
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../config/database.php';

class AdminController {

    private function adminGuard(): void {
        if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php');
            exit;
        }
    }


    public function listeParkings(): array {
        $this->adminGuard();
        return (new Parking())->getAll();
    }

    public function ajouterParking(): void {
        $this->adminGuard();
        $db = Database::getInstance();
        $stmt = $db->prepare('INSERT INTO parking (nom, adresse) VALUES (?, ?)');
        $stmt->execute([
            trim($_POST['nom']),
            trim($_POST['adresse'])
        ]);
    }

    public function modifierParking(): void {
        $this->adminGuard();
        $db = Database::getInstance();
        $stmt = $db->prepare('UPDATE parking SET nom = ?, adresse = ? WHERE id_parking = ?');
        $stmt->execute([
            trim($_POST['nom']),
            trim($_POST['adresse']),
            (int)$_POST['id_parking']
        ]);
    }

    public function supprimerParking(): void {
        $this->adminGuard();
        $db = Database::getInstance();
        $stmt = $db->prepare('DELETE FROM parking WHERE id_parking = ?');
        $stmt->execute([(int)$_POST['id_parking']]);
    }


    public function listePlaces(): array {
        $this->adminGuard();
        $db = Database::getInstance();
        return $db->query(
            'SELECT p.*, pk.nom AS nom_parking
             FROM place p
             JOIN parking pk ON p.id_parking = pk.id_parking
             ORDER BY pk.nom, p.numero_place'
        )->fetchAll();
    }

    public function ajouterPlace(): void {
        $this->adminGuard();
        $db = Database::getInstance();
        $stmt = $db->prepare(
            'INSERT INTO place (id_parking, numero_place, type_place, prix_heure, disponible)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            (int)$_POST['id_parking'],
            trim($_POST['numero_place']),
            $_POST['type_place'],
            (float)$_POST['prix_heure'],
            isset($_POST['disponible']) ? 1 : 0
        ]);
    }

    public function modifierPlace(): void {
        $this->adminGuard();
        $db = Database::getInstance();
        $stmt = $db->prepare(
            'UPDATE place SET id_parking = ?, numero_place = ?, type_place = ?, prix_heure = ?, disponible = ?
             WHERE id_place = ?'
        );
        $stmt->execute([
            (int)$_POST['id_parking'],
            trim($_POST['numero_place']),
            $_POST['type_place'],
            (float)$_POST['prix_heure'],
            isset($_POST['disponible']) ? 1 : 0,
            (int)$_POST['id_place']
        ]);
    }

    public function supprimerPlace(): void {
        $this->adminGuard();
        $db = Database::getInstance();
        $stmt = $db->prepare('DELETE FROM place WHERE id_place = ?');
        $stmt->execute([(int)$_POST['id_place']]);
    }


    public function listeReservations(): array {
        $this->adminGuard();
        $db = Database::getInstance();
        return $db->query(
            'SELECT r.*, u.username, u.email,
                    p.numero_place, pk.nom AS nom_parking,
                    rp.prix_unitaire
             FROM reservation r
             JOIN user u ON r.id_user = u.id_user
             JOIN reservation_place rp ON r.id_reservation = rp.id_reservation
             JOIN place p ON rp.id_place = p.id_place
             JOIN parking pk ON p.id_parking = pk.id_parking
             ORDER BY r.date_debut DESC'
        )->fetchAll();
    }

    public function modifierStatutReservation(): void {
        $this->adminGuard();
        $db = Database::getInstance();
        $stmt = $db->prepare('UPDATE reservation SET statut = ? WHERE id_reservation = ?');
        $stmt->execute([
            $_POST['statut'],
            (int)$_POST['id_reservation']
        ]);
    }

    public function supprimerReservation(): void {
        $this->adminGuard();
        $db = Database::getInstance();
        $stmt = $db->prepare(
            'SELECT id_place FROM reservation_place WHERE id_reservation = ?'
        );
        $stmt->execute([(int)$_POST['id_reservation']]);
        $place = $stmt->fetch();
        if ($place) {
            $db->prepare('UPDATE place SET disponible = 1 WHERE id_place = ?')
               ->execute([$place['id_place']]);
        }
        $db->prepare('DELETE FROM reservation WHERE id_reservation = ?')
           ->execute([(int)$_POST['id_reservation']]);
    }

    public function listeUsers(): array {
        $this->adminGuard();
        $db = Database::getInstance();
        return $db->query('SELECT id_user, username, email, role FROM user ORDER BY id_user')->fetchAll();
    }

    public function modifierUser(): void {
        $this->adminGuard();
        $db = Database::getInstance();
        $stmt = $db->prepare('UPDATE user SET username = ?, email = ?, role = ? WHERE id_user = ?');
        $stmt->execute([
            trim($_POST['username']),
            trim($_POST['email']),
            $_POST['role'],
            (int)$_POST['id_user']
        ]);
    }

    public function supprimerUser(): void {
        $this->adminGuard();
        if ((int)$_POST['id_user'] === (int)$_SESSION['id_user']) return;
        $db = Database::getInstance();
        $db->prepare('DELETE FROM user WHERE id_user = ?')->execute([(int)$_POST['id_user']]);
    }

}
?>
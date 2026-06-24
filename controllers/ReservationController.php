<?php
require_once __DIR__ . '/../models/Reservation.php';
require_once __DIR__ . '/../models/Place.php';
require_once __DIR__ . '/../config/database.php';

class ReservationController {

    private function authGuard(): void {
        if (empty($_SESSION['id_user'])) {
            header('Location: login.php');
            exit;
        }
    }

    private function calculerPrix(string $dateDebut, int $duree, float $prixHeure): float {
        $prix  = 0.0;
        $debut = new DateTime($dateDebut);

        for ($i = 0; $i < $duree; $i++) {
            $heure  = (int)$debut->format('H');
            $tarif  = ($heure >= 7 && $heure < 19) ? $prixHeure : $prixHeure - 1;
            $prix  += $tarif;
            $debut->modify('+1 hour');
        }

        return $prix;
    }

    public function formulaire(): void {
        $this->authGuard();
        $idPlace = (int)($_GET['id_place'] ?? 0);
        $place   = (new Place())->getById($idPlace);

        if (!$place) {
            header('Location: reservation.php?action=parkings');
            exit;
        }

        require __DIR__ . '/../views/reservation/formulaire.php';
    }

    public function confirmer(): void {
        $this->authGuard();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: reservation.php?action=parkings');
            exit;
        }

        $idPlace   = (int)$_POST['id_place'];
        $dateDebut = $_POST['date_debut'];
        $duree     = (int)$_POST['duree_heures'];
        $idUser    = (int)$_SESSION['id_user'];

        $placeModel = new Place();
        $place      = $placeModel->getById($idPlace);

        if (!$place) {
            die('Place introuvable.');
        }

        if (!$placeModel->isDisponible($idPlace, $dateDebut, $duree)) {
            die('Cette place n\'est pas disponible sur ce créneau.');
        }

        $prixTotal = $this->calculerPrix($dateDebut, $duree, (float)$place['prix_heure']);
        $db        = Database::getInstance();

        $db->beginTransaction();
        try {
            $resaModel = new Reservation();
            $idResa    = $resaModel->create($idUser, $dateDebut, $duree, $prixTotal);
            $resaModel->attachPlace($idResa, $idPlace, $place['prix_heure']);
            $db->commit();
        } catch (Exception $e) {
            $db->rollBack();
            die('Erreur lors de la réservation : ' . $e->getMessage());
        }

        header('Location: reservation.php?action=mes-reservations');
        exit;
    }

    public function mesReservations(): void {
        $this->authGuard();
        $reservations = (new Reservation())->getByUser((int)$_SESSION['id_user']);
        require __DIR__ . '/../views/profile.php';
    }

    public function annuler(): void {
        $this->authGuard();
        $idResa = (int)($_POST['id_reservation'] ?? 0);
        (new Reservation())->annuler($idResa, (int)$_SESSION['id_user']);
        header('Location: reservation.php?action=mes-reservations');
        exit;
    }
}
?>
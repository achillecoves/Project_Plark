<?php
require_once __DIR__ . '/../models/Place.php';
require_once __DIR__ . '/../models/Parking.php';

class PlaceController {
    public function liste(): void {
        $idParking = (int)($_GET['id_parking'] ?? 0);
        $dateDebut = $_GET['date_debut'] ?? null;
        $duree     = isset($_GET['duree_heures']) ? (int)$_GET['duree_heures'] : null;

        if (!$idParking) {
            header('Location: reservation.php?action=parkings');
            exit;
        }

        $parking = (new Parking())->getById($idParking);
        $places  = (new Place())->getDisponiblesByParking($idParking, $dateDebut, $duree);
        require __DIR__ . '/../views/reservation/liste-places.php';
    }
}
?>
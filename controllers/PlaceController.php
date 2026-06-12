<?php
require_once __DIR__ . '/../models/Place.php';
require_once __DIR__ . '/../models/Parking.php';

class PlaceController {
    public function liste(): void {
        $idParking = (int)($_GET['id_parking'] ?? 0);

        if (!$idParking) {
            header('Location: reservation.php?action=parkings');
            exit;
        }

        $parking = (new Parking())->getById($idParking);
        $places  = (new Place())->getDisponiblesByParking($idParking);
        require __DIR__ . '/../views/reservation/liste-places.php';
    }
}
?>
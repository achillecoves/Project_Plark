<?php
require_once __DIR__ . '/../models/Parking.php';

class ParkingController {
    public function liste(): void {
        $model    = new Parking();
        $parkings = $model->getAll();
        require __DIR__ . '/../views/reservation/liste-parkings.php';
    }
}
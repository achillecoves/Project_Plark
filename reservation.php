<?php
session_start();

// Redirige vers login si pas connecté
if (empty($_SESSION['id_user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/controllers/ParkingController.php';
require_once __DIR__ . '/controllers/PlaceController.php';
require_once __DIR__ . '/controllers/ReservationController.php';

$action = $_GET['action'] ?? 'parkings';

match ($action) {
    'parkings'         => (new ParkingController())->liste(),
    'places'           => (new PlaceController())->liste(),
    'reserver'         => (new ReservationController())->formulaire(),
    'confirmer'        => (new ReservationController())->confirmer(),
    'mes-reservations' => (new ReservationController())->mesReservations(),
    'annuler'          => (new ReservationController())->annuler(),
    default            => (new ParkingController())->liste(),
};
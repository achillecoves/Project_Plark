<?php
session_start();

if (empty($_SESSION['id_user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/controllers/UserController.php';

(new UserController())->profil();

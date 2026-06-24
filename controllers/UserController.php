<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Reservation.php';

class UserController {

    private function authGuard(): void {
        if (empty($_SESSION['id_user'])) {
            header('Location: login.php');
            exit;
        }
    }

    public function profil(): void {
        $this->authGuard();
        $idUser = (int)$_SESSION['id_user'];

        $userModel = new User();
        $user      = $userModel->getById($idUser);
        $reservations = (new Reservation())->getByUser($idUser);

        $success = null;
        $error   = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['form_action'] ?? '';

            if ($action === 'username') {
                $newUsername = trim($_POST['username'] ?? '');
                if (strlen($newUsername) < 3) {
                    $error = "Le nom d'utilisateur doit contenir au moins 3 caractères.";
                } elseif ($userModel->updateUsername($idUser, $newUsername)) {
                    $_SESSION['username'] = $newUsername;
                    $success = "Nom d'utilisateur mis à jour.";
                    $user['username'] = $newUsername;
                } else {
                    $error = "Ce nom d'utilisateur est déjà utilisé.";
                }

            } elseif ($action === 'email') {
                $newEmail = trim($_POST['email'] ?? '');
                if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
                    $error = "Adresse e-mail invalide.";
                } elseif ($userModel->updateEmail($idUser, $newEmail)) {
                    $success = "Adresse e-mail mise à jour.";
                    $user['email'] = $newEmail;
                } else {
                    $error = "Cet e-mail est déjà utilisé.";
                }

            } elseif ($action === 'password') {
                $current = $_POST['current_password'] ?? '';
                $new     = $_POST['new_password'] ?? '';
                $confirm = $_POST['confirm_password'] ?? '';

                if (strlen($new) < 8) {
                    $error = "Le nouveau mot de passe doit contenir au moins 8 caractères.";
                } elseif ($new !== $confirm) {
                    $error = "Les mots de passe ne correspondent pas.";
                } elseif ($userModel->updatePassword($idUser, $current, $new)) {
                    $success = "Mot de passe mis à jour.";
                } else {
                    $error = "Mot de passe actuel incorrect.";
                }
            }
        }

        require __DIR__ . '/../views/profile.php';
    }
}
?>

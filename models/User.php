<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT id_user, username, email, role FROM user WHERE id_user = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateUsername(int $id, string $username): bool {
        // Vérifie que le username n'est pas déjà pris
        $check = $this->db->prepare('SELECT id_user FROM user WHERE username = ? AND id_user != ?');
        $check->execute([$username, $id]);
        if ($check->fetch()) return false;

        $stmt = $this->db->prepare('UPDATE user SET username = ? WHERE id_user = ?');
        $stmt->execute([$username, $id]);
        return true;
    }

    public function updateEmail(int $id, string $email): bool {
        // Vérifie que l'email n'est pas déjà pris
        $check = $this->db->prepare('SELECT id_user FROM user WHERE email = ? AND id_user != ?');
        $check->execute([$email, $id]);
        if ($check->fetch()) return false;

        $stmt = $this->db->prepare('UPDATE user SET email = ? WHERE id_user = ?');
        $stmt->execute([$email, $id]);
        return true;
    }

    public function updatePassword(int $id, string $currentPassword, string $newPassword): bool {
        $stmt = $this->db->prepare('SELECT password FROM user WHERE id_user = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($currentPassword, $row['password'])) return false;

        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare('UPDATE user SET password = ? WHERE id_user = ?');
        $stmt->execute([$hash, $id]);
        return true;
    }
}
?>

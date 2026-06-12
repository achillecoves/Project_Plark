<?php

class Database {
    private string $host     = 'mysql';
    private string $dbname   = 'mon_projet';
    private string $user     = 'user';
    private string $password = 'password';
    private ?PDO $conn       = null;
    private static ?PDO $instance = null;

    public function getConnection(): PDO {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
                $this->conn = new PDO($dsn, $this->user, $this->password, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                error_log("Erreur BDD : " . $e->getMessage());
                die("Connexion à la base de données impossible.");
            }
        }
        return $this->conn;
    }

    public static function getInstance(): PDO {
    if (self::$instance === null) {
        self::$instance = new PDO(
            'mysql:host=mysql;dbname=mon_projet;charset=utf8mb4',
            'user',
            'password',
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }
    return self::$instance;
    }
}

?>
<?php

namespace iutnc\deefy\repository;

use PDO;
use PDOException;

class DeefyRepository {

    private static array $config;                   
    private static ?DeefyRepository $instance = null;
    private PDO $pdo;                               


    public static function setConfig(string $file): void {
        self::$config = parse_ini_file($file);
    }


    public static function getInstance(): DeefyRepository {
        if (self::$instance === null) {
            self::$instance = new DeefyRepository();
        }
        return self::$instance;
    }


    private function __construct() {
        $config = self::$config; 

        try {
            $dsn = sprintf(
                "mysql:host=%s;dbname=%s;charset=utf8mb4",
                $config['host'],
                $config['dbname']
            );

            $this->pdo = new PDO($dsn, $config['username'], $config['password']);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $e) {
            die("Erreur de connexion à la base : " . $e->getMessage());
        }
    }

    public function getAllPlaylists(): array {
        $stmt = $this->pdo->query('SELECT * FROM playlist');
        $playlists = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $_SESSION['playlists'] = [];
        foreach ($playlists as $playlist) {
            $tmp = new \iutnc\deefy\audio\lists\Audiolist($playlist['nom'], null);
            $_SESSION['playlists'][] = $tmp;
        }

        return $_SESSION['playlists'];
    }
}

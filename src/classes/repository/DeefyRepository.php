<?php

namespace iutnc\deefy\repository;
use iutnc\deefy\audio\lists\Audiolist;
use iutnc\deefy\audio\tracks\AudioTrack;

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


    public function ajoutPlaylist(Audiolist $playlist): void {
        $stmt = $this->pdo->prepare('INSERT INTO playlist (nom) VALUES (:nom)');
        $stmt->bindValue(':nom', $playlist->getNom(), PDO::PARAM_STR);
        $stmt->execute();
    }

        public function ajoutPiste($playlistName, $titre, $auteur_podcast, $filename, $duree){
        // Insertion de la piste dans la table `track`
        $stmt = $this->pdo->prepare(
            'INSERT INTO track (titre, auteur_podcast, filename, duree) VALUES (:titre, :auteur_podcast, :filename, :duree)'
        );
        $stmt->bindValue(':titre', $titre, PDO::PARAM_STR);
        $stmt->bindValue(':auteur_podcast', $auteur_podcast, PDO::PARAM_STR);
        $stmt->bindValue(':filename', $filename, PDO::PARAM_STR);
        $stmt->bindValue(':duree', $duree, PDO::PARAM_INT);
        $stmt->execute();

        // Récupération de l’ID de la piste nouvellement insérée
        $id_track = $this->pdo->lastInsertId();

        // Récupération de l’ID de la playlist par son nom
        $id_playlist = $this->getIdPlaylistByName($playlistName);
        if ($id_playlist === null) {
            throw new \Exception("Playlist introuvable : $playlistName");
        }

        // Calcul du prochain numéro de piste dans la playlist
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM playlist2track WHERE id_pl = :id_pl');
        $stmt->bindValue(':id_pl', $id_playlist, PDO::PARAM_INT);
        $stmt->execute();
        $nb_pistes = (int)$stmt->fetchColumn();
        $no_piste_dans_liste = $nb_pistes + 1;

        // Insertion dans la table de liaison `playlist2track`
        $stmt = $this->pdo->prepare(
            'INSERT INTO playlist2track (id_pl, id_track, no_piste_dans_liste) VALUES (:id_pl, :id_track, :no_piste_dans_liste)'
        );
        $stmt->bindValue(':id_pl', $id_playlist, PDO::PARAM_INT);
        $stmt->bindValue(':id_track', $id_track, PDO::PARAM_INT);
        $stmt->bindValue(':no_piste_dans_liste', $no_piste_dans_liste, PDO::PARAM_INT);
        $stmt->execute();
    }

    private function getIdPlaylistByName(string $nom): ?int {
        $stmt = $this->pdo->prepare('SELECT id FROM playlist WHERE nom = :nom');
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->execute();
        $id = $stmt->fetchColumn();
        return $id !== false ? (int)$id : null;
    }

    public function getHashPassword(string $email): ?string {
        $stmt = $this->pdo->prepare("SELECT passwd FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $res = $stmt->fetchColumn();
        return $res ?: null;
    }

    public function getUserRole(string $email): ?int {
        $stmt = $this->pdo->prepare("SELECT role FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $res = $stmt->fetchColumn();
        return $res ?: 1;
    }

    public function userExists(string $email): bool {
         $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM user WHERE email = ?");
         $stmt->execute([$email]);
         return $stmt->fetchColumn() > 0;
    }

    public function insertUser(string $email, string $hash, int $role = 1): void {
         $stmt = $this->pdo->prepare("INSERT INTO user (email, passwd, role) VALUES (?, ?, ?)");
         $stmt->execute([$email, $hash, $role]);
    }


   public function findPlaylistById(int $id): AudioList {
    // Récupération de la playlist
    $stmt = $this->pdo->prepare("SELECT * FROM playlist WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        throw new Exception("Playlist introuvable !");
    }

    // Récupération des pistes associées
    $sql = "SELECT t.* 
            FROM track t 
            INNER JOIN playlist2track p2t ON t.id = p2t.id_track 
            WHERE p2t.id_pl = ? 
            ORDER BY p2t.no_piste_dans_liste";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$id]);

    $listePistes = [];

    while ($track = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $t = new AudioTrack($track['titre'], $track['duree'], $track['filename']);
        $t->setGenre($track['genre']);
        $listePistes[] = $t;
    }

    // Création de la playlist (AudioList)
    $playlist = new AudioList($data['nom'], $listePistes);

    return $playlist;
}

    
public function getUserByEmail(string $email): ?array {
    $stmt = $this->pdo->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);
    $res = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $res ?: null;
}

}

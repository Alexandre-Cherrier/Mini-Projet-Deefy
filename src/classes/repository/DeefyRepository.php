<?php
namespace iutnc\deefy\repository;
use iutnc\deefy\audio\lists\AudioList;
use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\auth\Authz;
use iutnc\deefy\audio\tracks\AudioTrack;

use PDO;
use PDOException;

/**
 * Classe de gestion de la base de donnée Deefy
 */
class DeefyRepository {

    private static array $config;                   
    private static ?DeefyRepository $instance = null;
    private PDO $pdo;                               

    /**
     * Configure la connexion à la base de données
     */
    public static function setConfig(string $file): void {
        self::$config = parse_ini_file(__DIR__ .'/../../../../../'.$file);
    }

    /**
     * Retourne l'instance unique de DeefyRepository
     */
    public static function getInstance(): DeefyRepository {
        if (self::$instance === null) {
            self::$instance = new DeefyRepository();
        }
        return self::$instance;
    }

    /**
     * Constructeur privé pour le singleton
     */
    private function __construct() {
        $config = self::$config; 

        try {
            // Création de la connexion PDO
            $dsn = sprintf(
                "mysql:host=%s;dbname=%s;charset=utf8mb4",
                $config['host'],
                $config['dbname']
            );
            // Initialisation de l'objet PDO
            $this->pdo = new PDO($dsn, $config['username'], $config['password']);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Catch des erreurs de connexion
        } catch (PDOException $e) {
            die("Erreur de connexion à la base : " . $e->getMessage());
        }
    }

    /**
     * Récupère toutes les playlists de la base
     */
    public function getAllPlaylists(): array {
        $stmt = $this->pdo->query('SELECT * FROM playlist');
        $playlists = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Remplit la session avec les playlists
        $_SESSION['playlists'] = [];
        foreach ($playlists as $playlist) {
            // Vérifie les droits d'accès
            Authz::checkPlaylistOwner($playlist['id']);
            $tmp = new AudioList($playlist['nom'], null);
            $stmt = $this->pdo->prepare('SELECT t.* FROM track t, playlist2track p2t where p2t.id_pl = :id_pl and p2t.id_track = t.id ORDER BY p2t.no_piste_dans_liste ASC');
            $stmt->bindValue(':id_pl', $playlist['id'], PDO::PARAM_INT);
            $stmt->execute();
            $tracks = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($tracks as $track) {
                $trackObj = new AudioTrack($track['titre'], $track['filename']);
                $trackObj->setDuree($track['duree']);
                $tmp->addAudio($trackObj);
            }
            $_SESSION['playlists'][] = $tmp;
        }
        return $_SESSION['playlists'];
    }

    /**
     * Ajoute une nouvelle playlist à la base
     */
    public function ajoutPlaylist(AudioList $playlist): void {
        $stmt = $this->pdo->prepare('INSERT INTO playlist (nom) VALUES (:nom)');
        $stmt->bindValue(':nom', $playlist->getNom(), PDO::PARAM_STR);
        $stmt->execute();

        // Récupération de l’ID de la playlist insérée
        $id_playlist = $this->pdo->lastInsertId();
        // Récupération de l’utilisateur courant
        $user = AuthnProvider::getSignedInUser();

        // Insertion dans la table de liaison user2playlist
        $stmt = $this->pdo->prepare('INSERT INTO user2playlist (id_pl, id_user) VALUES (?, ?)');
        $stmt->execute([$id_playlist, $user['id']]);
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

        // Récupération de l’ID de la piste insérée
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

    /**
     * Récupère l'ID d'une playlist par son nom
     */
    private function getIdPlaylistByName(string $nom): ?int {
        $stmt = $this->pdo->prepare('SELECT id FROM playlist WHERE nom = :nom');
        $stmt->bindValue(':nom', $nom, PDO::PARAM_STR);
        $stmt->execute();
        $id = $stmt->fetchColumn();
        return $id !== false ? (int)$id : null;
    }

    /**
     * Récupère le hash du mot de passe pour un email donné
     */
    public function getHashPassword(string $email): ?string {
        $stmt = $this->pdo->prepare("SELECT passwd FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $res = $stmt->fetchColumn();
        return $res ?: null;
    }

    /**
     * Récupère le rôle de l'utilisateur pour un email donné
     */
    public function getUserRole(string $email): ?int {
        $stmt = $this->pdo->prepare("SELECT role FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $res = $stmt->fetchColumn();
        return $res ?: 1;
    }

    /**
     * Récupère l'ID de l'utilisateur pour un email donné
     */
    public function getUserId(string $email): ?int {
        $stmt = $this->pdo->prepare("SELECT id FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $res = $stmt->fetchColumn();
        return $res ?: null;
    }

    /**
     * Vérifie si un utilisateur existe pour un email donné
     */
    public function userExists(string $email): bool {
         $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM user WHERE email = ?");
         $stmt->execute([$email]);
         return $stmt->fetchColumn() > 0;
    }

    /**
     * Insère un nouvel utilisateur dans la base
     */
    public function insertUser(string $email, string $hash, int $role = 1): void {
         $stmt = $this->pdo->prepare("INSERT INTO user (email, passwd, role) VALUES (?, ?, ?)");
         $stmt->execute([$email, $hash, $role]);
    }

    /**
     * Récupère les playlists associées à un utilisateur par son ID
     */
    public function findPlaylistById(int $id): array {
        $stmt = $this->pdo->prepare("SELECT p.* FROM playlist p, user2playlist up WHERE p.id = up.id_pl and up.id_user = ?");
        $stmt->execute([$id]);
        $playlists = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Remplit la session avec les playlists
        $_SESSION['playlists'] = [];
        foreach ($playlists as $playlist) {
            Authz::checkPlaylistOwner($playlist['id']);
            $tmp = new AudioList($playlist['nom'], null);
            $stmt = $this->pdo->prepare('SELECT t.* FROM track t, playlist2track p2t where p2t.id_pl = :id_pl and p2t.id_track = t.id ORDER BY p2t.no_piste_dans_liste ASC');
            $stmt->bindValue(':id_pl', $playlist['id'], PDO::PARAM_INT);
            $stmt->execute();
            $tracks = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($tracks as $track) {
                $trackObj = new AudioTrack($track['titre'], $track['filename']);
                $trackObj->setDuree($track['duree']);
                $tmp->addAudio($trackObj);
            }
            $_SESSION['playlists'][] = $tmp;
        }
        return $_SESSION['playlists'];
    }

    /**
     * Retourne l'objet PDO
     */
    public function getPDO(): \PDO {
        return $this->pdo;
    }
}
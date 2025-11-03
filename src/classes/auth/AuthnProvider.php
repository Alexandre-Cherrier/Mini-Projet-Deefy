<?php
namespace iutnc\deefy\auth;

use iutnc\deefy\repository\DeefyRepository; 
use iutnc\deefy\exception\AuthnException;

class AuthnProvider {

    /**
     * Authentifie un utilisateur
     *
     * @param string $email Email de l'utilisateur
     * @param string $password Mot de passe en clair
     * @return bool true si authentification réussie
     * @throws AuthnException si email ou mot de passe invalide
     */
    public static function signin(string $email, string $password): bool {
        
        // Charger la config de la base
        DeefyRepository::setConfig('db.config.ini');
        $r = DeefyRepository::getInstance();

        // Récupérer le hash du mot de passe depuis la BDD
        $hash = $r->getHashPassword($email);

        if (!$hash) {
            throw new AuthnException("Email ou mot de passe incorrect.");
        }

        // Vérifier le mot de passe
        if (!password_verify($password, $hash)) {
            throw new AuthnException("Email ou mot de passe incorrect.");
        }

        // Authentification réussie : stocker l'utilisateur en session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['user'] = [
            'email' => $email,
            'role' => $r->getUserRole($email),
            'id' => $r->getUserId($email)
        ];

        return true;
    }


    /**
     * Inscrit un nouvel utilisateur dans la base
     *
     * @param string $email
     * @param string $password
     * @return bool
     * @throws AuthnException
     */
    public static function register(string $email, string $password): bool {
        DeefyRepository::setConfig('db.config.ini');
        $r = DeefyRepository::getInstance();

        // Vérifier la longueur minimale du mot de passe
        if (strlen($password) < 10) {
            throw new AuthnException("Le mot de passe doit contenir au moins 10 caractères.");
        }

        // Vérifier si l'utilisateur existe déjà
        if ($r->userExists($email)) {
            throw new AuthnException("Un compte existe déjà avec cet email.");
        }

        // Hasher le mot de passe avec bcrypt (comme dans la base fournie)
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        // Insérer dans la base
        try {
            $r->insertUser($email, $hash, 1);
        } catch (PDOException $e) {
            throw new AuthnException("Erreur lors de la création du compte : " . $e->getMessage());
        }

        return true;
    }
    
    // Récupère les informations de l'utilisateur connecté
    public static function getSignedInUser() {
        if(!isset($_SESSION['user'])){
            throw new AuthnException("Utilisateur non authentifié.");
        }
        return $_SESSION['user'];
    }

    //suppréssion de l'utilisateur et des playlists en session 
    public static function signout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        unset($_SESSION['user']);
        unset($_SESSION['playlists']);
    }
}
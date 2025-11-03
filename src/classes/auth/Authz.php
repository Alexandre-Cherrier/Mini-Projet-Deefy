<?php
namespace iutnc\deefy\auth;

use iutnc\deefy\exception\AuthzException;
use iutnc\deefy\repository\DeefyRepository;

class Authz {

    /**
     * Vérifie que l'utilisateur connecté possède le rôle attendu
     */
    public static function checkRole(int $requiredRole): bool {
        $user = AuthnProvider::getSignedInUser();

        if ($user['role'] !== $requiredRole) {
            return false;
        }

        return true ;
    }

    /**
     * Vérifie que la playlist appartient à l'utilisateur connecté
     * ou que l'utilisateur est administrateur (role = 100)
     */
    public static function checkPlaylistOwner(int $playlistId): void {
        $user = AuthnProvider::getSignedInUser();
        $userId = $user['id'];

        // Si admin -> OK
        if ($user['role'] === 100) return;

        $repo = DeefyRepository::getInstance();
        $stmt = $repo->getPDO()->prepare("SELECT id_user FROM user2playlist WHERE id_pl = ?");
        $stmt->execute([$playlistId]);
        $owner = $stmt->fetchColumn();

        // Si pas le propriétaire -> exception
        if ($owner != $userId) {
            throw new AuthzException("Accès refusé : cette playlist ne vous appartient pas.");
        }
    }
}
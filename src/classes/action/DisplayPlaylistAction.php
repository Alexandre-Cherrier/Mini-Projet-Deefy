<?php


namespace iutnc\deefy\action;

use iutnc\deefy\audio\lists\Audiolist;
use iutnc\deefy\render\AudioListRender;


class DisplayPlaylistAction extends Action {

    public function execute(): string {
        // Vérifie qu'on a au moins une playlist dans la session
        if (empty($_SESSION['playlists'])) {
            return "<p>Aucune playlist disponible. Créez-en une d'abord.</p>";
        }

        $res = "<h1>🎧 Vos playlists</h1>";

        // Parcours de chaque Audiolist
        foreach ($_SESSION['playlists'] as $playlist) {

            // On vérifie que c’est bien un objet Audiolist
            if ($playlist instanceof Audiolist) {
                $renderer = new AudioListRender($playlist);
                $res .= $renderer->render(); // Rendu HTML complet
            } else {
                // Sécurité : si jamais autre chose a été stockée
                $res .= "<p>Erreur : élément non valide dans la session.</p>";
            }
        }

        return $res;
    }
}
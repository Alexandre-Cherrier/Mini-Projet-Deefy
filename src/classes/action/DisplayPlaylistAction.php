<?php

namespace iutnc\deefy\action;

class DisplayPlaylistAction extends Action {

    public function execute(): string {
        if (!isset($_SESSION['playlist'])) {
            return "<p>❌ Aucune playlist disponible. Créez-en une d'abord.</p>";
        }

        $playlist = $_SESSION['playlist'];
        $res = "<h2>🎶 Playlist : {$playlist['nom']}</h2>";

        if (empty($playlist['tracks'])) {
            $res .= "<p>Aucune piste pour le moment.</p>";
        } else {
            $res .= "<ul>";
            foreach ($playlist['tracks'] as $track) {
                $res .= "<li>" . htmlspecialchars($track->__getTitre()) . " (" . htmlspecialchars($track->__getNomfaudio()) . ")</li>";
            }
            $res .= "</ul>";
        }

        return $res;
    }
}

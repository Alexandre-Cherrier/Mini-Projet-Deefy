<?php

namespace iutnc\deefy\action;
use iutnc\deefy\audio\lists\Audiolist;
use iutnc\deefy\render\AudioListRender;

class AddPlaylistAction extends Action {

    public function execute(): string {
        if ($this->http_method === 'POST') {
            $nom = $_POST['nom'] ?? 'Playlist sans titre';

         
            if (!isset($_SESSION['playlists'])) {
                $_SESSION['playlists'] = [];
            }

        
            $playlist = new Audiolist($nom, null);

            $_SESSION['playlists'][] = $playlist;

            return "<p>Playlist <strong>$nom</strong> créée et stockée en session.</p>";
        }

        // Formulaire de création
        return <<<HTML
        <form method="post" action="">
            <label for="nom">Nom de la playlist :</label>
            <input type="text" id="nom" name="nom" required>
            <button type="submit">Ajouter la piste</button>
        </form>
        HTML;
    }
}

<?php
namespace iutnc\deefy\action;

use iutnc\deefy\audio\lists\Audiolist;
use iutnc\deefy\render\AudioListRender;
use iutnc\deefy\repository\DeefyRepository;
/**
 * Classe représentant l'action d'ajout de playlist
 */
class AddPlaylistAction extends Action {

    public function execute(): string {
        if ($this->http_method === 'POST') {
            // Nettoyage du nom
            $nom = filter_var($_POST['nom'] ?? 'Playlist sans titre', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            if (!isset($_SESSION['playlists'])) {
                $_SESSION['playlists'] = [];
            }

            // Création de la playlist
            $playlist = new Audiolist($nom, null);
            $_SESSION['playlists'][] = $playlist;
            DeefyRepository::setConfig('db.config.ini');
            $r = DeefyRepository::getInstance();
            $r->ajoutPlaylist($playlist);

            // Affichage via le renderer
            $renderer = new AudioListRender($playlist);
            $html = $renderer->render();
            $html .= "<p><a href='?action=add-track&playlist=" . urlencode($playlist->getNom()) . "'>Ajouter une piste</a></p>";


            return $html;
        }

        // Formulaire (Heredoc)
        return <<<HTML
        <form method="post" action="?action=add-playlist">
            <label for="nom">Nom de la playlist :</label>
            <input type="text" id="nom" name="nom" required>
            <button type="submit">Créer la playlist</button>
        </form>
        HTML;
    }
}
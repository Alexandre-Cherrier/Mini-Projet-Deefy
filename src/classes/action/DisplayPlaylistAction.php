<?php

namespace iutnc\deefy\action;

use iutnc\deefy\audio\lists\Audiolist;
use iutnc\deefy\render\AudioListRender;
use iutnc\deefy\repository\DeefyRepository;

class DisplayPlaylistAction extends Action {

    public function execute(): string {
        // Vérifie qu'on a au moins une playlist dans la session

        if(isset($_GET['id'])){
            DeefyRepository::setConfig('db.config.ini');
            $r = DeefyRepository::getInstance();
            $r->findPlaylistById($_GET['id']);
        }

        if (empty($_SESSION['playlists'])) {
            return "<p>Aucune playlist disponible. Créez-en une d'abord.</p>";
        }

        $res = "<h1>Vos playlists</h1>";

        // Parcours de chaque Audiolist
        foreach ($_SESSION['playlists'] as $playlist) {

            if ($playlist instanceof Audiolist) {
                $renderer = new AudioListRender($playlist);
                $res .= "<div class='playlist-block'>";
                $res .= $renderer->render();

                // Ajoute le lien pour ajouter une piste dans CETTE playlist
                $nom = urlencode($playlist->getNom());
                $res .= "<p><a href='?action=add-track&playlist=$nom'>Ajouter une piste</a></p>";

              
            } else {
                $res .= "<p>Erreur : élément non valide dans la session.</p>";
            }
        }

        return $res;
    }
}

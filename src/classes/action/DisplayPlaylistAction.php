<?php
namespace iutnc\deefy\action;

use iutnc\deefy\audio\lists\AudioList;
use iutnc\deefy\render\AudioListRender;
use iutnc\deefy\repository\DeefyRepository;
use iutnc\deefy\auth\AuthnProvider;
use iutnc\deefy\auth\Authz;

/**
 * Classe représentant l'action d'affichage des playlists
 */
class DisplayPlaylistAction extends Action {

    public function execute(): string {
        // Vérifie qu'on a au moins une playlist dans la session

        if(isset($_SESSION['user'])){
            DeefyRepository::setConfig('db.config.ini');
            $r = DeefyRepository::getInstance();
            $user = AuthnProvider::getSignedInUser();
           
            //Vérifie si c'est un admin 
            if(Authz::checkRole(100)){
                $r->getAllPlaylists();
            } else {
                $r->findPlaylistById($user['id']);
            }
        }

        if (empty($_SESSION['playlists'])) {
            return "<p>Aucune playlist disponible. Créez-en une d'abord.</p>";
        }

        $res = "<h1>Vos playlists</h1>";

        // Parcours de chaque AudioList
        foreach ($_SESSION['playlists'] as $playlist) {

            if ($playlist instanceof AudioList) {
                $renderer = new AudioListRender($playlist);
                $res .= "<div class='playlist-block'>";
                $res .= $renderer->render();

                // Ajoute le lien pour ajouter une piste dans cette playlist
                $nom = urlencode($playlist->getNom());
                $res .= "<p><a href='?action=add-track&playlist=$nom'>Ajouter une piste</a></p>";

              
            } else {
                $res .= "<p>Erreur : élément non valide dans la session.</p>";
            }
        }

        return $res;
    }
}
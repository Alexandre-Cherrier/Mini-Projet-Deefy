<?php

namespace iutnc\deefy\action;

use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\render\AudioListRender;

class AddPodcastTrackAction extends Action {

    public function execute(): string {
        // Vérifie que des playlists existent
        if (!isset($_SESSION['playlists']) || empty($_SESSION['playlists'])) {
            return "<p>Aucune playlist en session. Créez-en une d’abord.</p>";
        }

        // Si le formulaire est soumis
        if ($this->http_method === 'POST') {
            // Récupération et nettoyage des données
            $titre = filter_var($_POST['titre'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $auteur = filter_var($_POST['auteur'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $fichier = filter_var($_POST['nomfaudio'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $duree = isset($_POST['duree']) ? (int)$_POST['duree'] : 0;
            $Nomplaylist = $_POST['playlist'] ?? '';

            if (empty($titre) || empty($fichier) || empty($Nomplaylist)) {
                return "<p>Titre, fichier audio et playlist sont requis.</p>";
            }

            // Création du PodcastTrack
            $track = new PodcastTrack($titre, $fichier);
            if (!empty($auteur)) $track->setAuteur($auteur);
            if ($duree > 0) $track->setDuree($duree);

            // Recherche de la playlist et ajout de la track
            foreach ($_SESSION['playlists'] as &$pl) {
                if ($pl->getNom() === $Nomplaylist) {
                    $pl->addAudio($track);
                    break;
                }
            }
            unset($pl); // bonne pratique pour éviter référence persistante

            // Réenregistrement dans la session
            // (inutile de réaffecter toute la session si tu modifies par référence, mais on le fait proprement)
            $_SESSION['playlists'] = array_values($_SESSION['playlists']);

            // Rendu de la playlist avec AudioListRender
            $playlistCourante = null;
            foreach ($_SESSION['playlists'] as $pl) {
                if ($pl->getNom() === $Nomplaylist) {
                    $playlistCourante = $pl;
                    break;
                }
            }

            if ($playlistCourante) {
                $renderer = new AudioListRender($playlistCourante);
                $html = "<h2>Piste ajoutée à la playlist $Nomplaylist</h2>";
                $html .= $renderer->render();
                $html .= "<p><a href='?action=add-track'>Ajouter encore une piste</a></p>";
                return $html;
            } else {
                return "<p>Erreur : impossible de retrouver la playlist après ajout.</p>";
            }
        }

        // Formulaire d’ajout de podcast
        $selectedPlaylist = $_GET['playlist'] ?? '';
        $options = '';

        foreach ($_SESSION['playlists'] as $pl) {
            $nom = $pl->getNom();
            $selected = ($nom === $selectedPlaylist) ? 'selected' : '';
            $options .= "<option value=\"$nom\" $selected>$nom</option>";
        }

        return <<<HTML
        <h2>🎙️ Ajouter un podcast à une playlist</h2>
        <form method="post" action="?action=add-track">
            <label for="playlist">Choisir une playlist :</label>
            <select id="playlist" name="playlist" required>
                $options
            </select><br><br>

            <label for="titre">Titre :</label>
            <input type="text" id="titre" name="titre" required><br><br>

            <label for="auteur">Auteur :</label>
            <input type="text" id="auteur" name="auteur"><br><br>

            <label for="nomfaudio">Fichier audio :</label>
            <input type="text" id="nomfaudio" name="nomfaudio" required><br><br>

            <label for="duree">Durée (secondes) :</label>
            <input type="number" id="duree" name="duree" min="0"><br><br>

            <button type="submit">Ajouter le podcast</button>
        </form>
        HTML;
    }
}

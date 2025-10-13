<?php

namespace iutnc\deefy\action;

use iutnc\deefy\audio\tracks\audioTrack;

class AddPodcastTrackAction extends Action {

    public function execute(): string {
        if (!isset($_SESSION['playlists'])) {
            return "<p>Aucune playlist en session. Créez-en une d’abord.</p>";
        }

        if ($this->http_method === 'POST') {
            $titre = $_POST['titre'] ?? null;
            $fichier = $_POST['nomfaudio'] ?? null;
            $duree = isset($_POST['duree']) ? (int)$_POST['duree'] : 0;

            if (!$titre || !$fichier) {
                return "<p>Titre et fichier audio requis.</p>";
            }

            $track = new audioTrack($titre, $fichier);
            if ($duree > 0) $track->setDuree($duree);

            foreach ($_SESSION['playlists'] as $pl) {
                if ($pl->getNom() === $_POST['playlist']) {
                    $pl->addAudio($track);
                    break;
                }
            }
            return "<p>Track <strong>$titre</strong> ajoutée à la playlist <strong>" . $_SESSION['playlist']['nom'] . "</strong>.</p>";
        }

        // Formulaire d’ajout
        $options = '';
        if (isset($_SESSION['playlists'])) {
            foreach ($_SESSION['playlists'] as $pl) {
                $options .= "<option value=\"{$pl->getNom()}\">{$pl->getNom()}</option>";
            }
        }
        return <<<HTML
        <form method="post" action="">
            <label for="playlist">Choisir une playlist :</label>
            <select id="playlist" name="playlist">
                $options
            </select><br>

            <label for="titre">Titre :</label>
            <input type="text" id="titre" name="titre" required><br>

            <label for="nomfaudio">Fichier audio :</label>
            <input type="text" id="nomfaudio" name="nomfaudio" required><br>

            <label for="duree">Durée (secondes) :</label>
            <input type="number" id="duree" name="duree" min="0"><br>

            <button type="submit">Créer</button>
        </form>
        HTML;
    }
}

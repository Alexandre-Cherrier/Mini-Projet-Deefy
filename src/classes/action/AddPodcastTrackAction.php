<?php
namespace iutnc\deefy\action;

use iutnc\deefy\audio\tracks\PodcastTrack;
use iutnc\deefy\render\AudioListRender;
use iutnc\deefy\repository\DeefyRepository;

/**
 * Classe représentant l'action d'ajout de piste podcast
 */
class AddPodcastTrackAction extends Action {

    public function execute(): string {
        if (!isset($_SESSION['playlists']) || empty($_SESSION['playlists'])) {
            return "<p>Aucune playlist en session. Créez-en une d’abord.</p>";
        }

        // Si le formulaire est soumis
        if ($this->http_method === 'POST') {
            $titre = filter_var($_POST['titre'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $auteur = filter_var($_POST['auteur'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $duree = isset($_POST['duree']) ? (int)$_POST['duree'] : 0;
            $playlistName = $_POST['playlist'] ?? '';

            // Vérification des champs obligatoires
            if (empty($titre) || empty($playlistName) || !isset($_FILES['userfile'])) {
                return "<p>Titre, fichier audio et playlist sont requis.</p>";
            }

            $file = $_FILES['userfile'];
            $extension = strtolower(substr($file['name'], -4));

            // Vérification du type et de l’extension
            if ($extension !== '.mp3' || $file['type'] !== 'audio/mpeg') {
                return "<p>Erreur : le fichier doit être un fichier audio MP3 valide.</p>";
            }

            // Vérification d’erreur d’upload
            if ($file['error'] !== UPLOAD_ERR_OK) {
                return "<p>Erreur lors de l'upload du fichier.</p>";
            }

            // Empêche le nom de fichier .php ou similaire
            if (preg_match('/\.php$/i', $file['name'])) {
                return "<p>Fichier non autorisé.</p>";
            }


            // Dossier de destination
            $targetDir = __DIR__ . '/../../audio/';
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }

            // Génération d’un nom unique pour le fichier
            $randomName = uniqid('audio_', true) . '.mp3';
            $targetFile = $targetDir . $randomName;

            // Déplacement du fichier temporaire
            if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
                return "<p>Erreur lors du déplacement du fichier uploadé.</p>";
            }

            // Création de la piste podcast
            $randomNametmp = "audio/" . $randomName;
            $track = new PodcastTrack($titre, $randomNametmp);
            if (!empty($auteur)) $track->setAuteur($auteur);
            if ($duree > 0) $track->setDuree($duree);


            // Ajout à la playlist correspondante
            foreach ($_SESSION['playlists'] as &$pl) {
                if ($pl->getNom() === $playlistName) {
                    $pl->addAudio($track);

                    // Enregistrement en base de données
                    DeefyRepository::setConfig('db.config.ini');
                    $r = DeefyRepository::getInstance();
                    $r->ajoutPiste($playlistName, $titre, $auteur, $randomNametmp, $duree);
                    break;
                }
            }
            unset($pl);
            $_SESSION['playlists'] = array_values($_SESSION['playlists']);

            // Rendu de la playlist après ajout
            foreach ($_SESSION['playlists'] as $pl) {
                if ($pl->getNom() === $playlistName) {
                    $renderer = new AudioListRender($pl);
                    $html = "<h2>Piste ajoutée à la playlist <em>$playlistName</em></h2>";
                    $html .= $renderer->render();
                   
                    $html .= "<p><a href='?action=add-track&playlist=" . urlencode($playlistName) . "'>Ajouter encore une piste</a></p>";

                    return $html;
                }
            }

            return "<p>Erreur : impossible de retrouver la playlist.</p>";
        }

        // Formulaire d’ajout
        $selectedPlaylist = $_GET['playlist'] ?? '';
        $options = '';

        foreach ($_SESSION['playlists'] as $pl) {
            $nom = $pl->getNom();
            $selected = ($nom === $selectedPlaylist) ? 'selected' : '';
            $options .= "<option value=\"$nom\" $selected>$nom</option>";
        }

        return <<<HTML
        <h2>Ajouter un podcast à une playlist</h2>
        <form method="post" action="?action=add-track" enctype="multipart/form-data">
            <label for="playlist">Playlist choisie :</label>
            <select id="playlist" name="playlist" required>
                $options
            </select><br><br>

            <label for="titre">Titre :</label>
            <input type="text" id="titre" name="titre" required><br><br>

            <label for="auteur">Auteur :</label>
            <input type="text" id="auteur" name="auteur"><br><br>

            <label for="userfile">Fichier audio (.mp3) :</label>
            <input type="file" id="userfile" name="userfile"><br><br>

            <label for="duree">Durée (secondes) :</label>
            <input type="number" id="duree" name="duree" min="0"><br><br>

            <button type="submit">Uploader et ajouter</button>
        </form>
        HTML;
    }
}
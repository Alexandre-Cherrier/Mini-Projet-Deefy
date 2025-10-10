```php
<?php
namespace iutnc\deefy\dispatch;

use iutnc\deefy\action\DefaultAction;
use iutnc\deefy\action\PlaylistAction;
use iutnc\deefy\action\AddPlaylistAction;
use iutnc\deefy\action\AddTrackAction;

class Dispatcher
{
    private string $action;

    public function __construct()
    {
        // On récupère la valeur du paramètre 'action' dans l’URL, sinon 'default'
        $this->action = $_GET['action'] ?? 'default';
    }

    public function run(): void
    {
        $actionInstance = null;

        // Sélection de la bonne classe d’action en fonction du paramètre
        switch ($this->action) {
            case 'playlist':
                $actionInstance = new PlaylistAction();
                break;
            case 'add-playlist':
                $actionInstance = new AddPlaylistAction();
                break;
            case 'add-track':
                $actionInstance = new AddTrackAction();
                break;
            default:
                $actionInstance = new DefaultAction();
                break;
        }

        // Exécution de l’action et rendu de la page
        $html = $actionInstance->execute();
        $this->renderPage($html);
    }

    private function renderPage(string $html): void
    {
        echo <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Deefy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Deefy - Lecteur de playlists</h1>
        <nav>
            <a href="?action=default">Accueil</a> |
            <a href="?action=playlist">Voir les playlists</a> |
            <a href="?action=add-playlist">Ajouter une playlist</a> |
            <a href="?action=add-track">Ajouter un morceau</a>
        </nav>
    </header>
    <main>
        $html
    </main>
    <footer>
        <p>&copy; IUT Nancy-Charlemagne - Deefy</p>
    </footer>
</body>
</html>
HTML;
    }
}


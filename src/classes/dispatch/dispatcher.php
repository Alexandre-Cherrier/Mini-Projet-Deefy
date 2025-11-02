<?php
namespace iutnc\deefy\dispatch;


use iutnc\deefy\action\DefaultAction;
use iutnc\deefy\action\DisplayPlaylistAction;
use iutnc\deefy\action\AddPlaylistAction;
use iutnc\deefy\action\AddPodcastTrackAction;
use iutnc\deefy\action\AddUser;
use iutnc\deefy\action\Signin;

class Dispatcher
{
    private string $action;

    public function __construct($act)
    {
        $this->action = $act;
    }

    public function run(): void
    {
        $actionInstance = null;

        switch ($this->action) {
            case 'playlist':
                $actionInstance = new DisplayPlaylistAction();
                break;
            case 'add-playlist':
                $actionInstance = new AddPlaylistAction();
                break;
            case 'add-track':
                $actionInstance = new AddPodcastTrackAction();
                break;
            case 'add-user':
                $actionInstance = new addUser();
                break;
            case 'signin':
                $actionInstance = new Signin();
                break;
            case 'display-playlist':
                $actionInstance = new \iutnc\deefy\action\DisplayPlaylist();
                break;
            default:
                $actionInstance = new DefaultAction();
                break;
        }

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
            <a href="?action=add-playlist">Ajouter une playlist</a>|
            <a href="?action=add-user">Inscription</a>
            <a href="?action=signin">Authentifier</a>
        </nav>
    </header>
    <main>
        $html
    </main>
    <footer>
    
    </footer>
</body>
</html>
HTML;
    }
}

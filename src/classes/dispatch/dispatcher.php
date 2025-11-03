<?php
namespace iutnc\deefy\dispatch;

use iutnc\deefy\action\DefaultAction;
use iutnc\deefy\action\DisplayPlaylistAction;
use iutnc\deefy\action\AddPlaylistAction;
use iutnc\deefy\action\AddPodcastTrackAction;
use iutnc\deefy\action\AddUser;
use iutnc\deefy\action\Signin;

/**
 * Classe Dispatcher pour gérer les actions
 */
class Dispatcher
{
    private string $action;

    public function __construct($act)
    {
        $this->action = $act;
    }

    /**
     * Exécute l'action demandée
     */
    public function run(): void
    {
        $actionInstance = null;
        /**
         * Sélection de l'action à exécuter en fonction du paramètre 'action'
         */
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
            default:
                $actionInstance = new DefaultAction();
                break;
        }

        $html = $actionInstance->execute();
        $this->renderPage($html);
    }

    /**
     * Rend la page HTML complète avec le contenu fourni
     */
    private function renderPage(string $html): void
    {
        echo <<<HTML
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Deefy</title>
    <link rel="stylesheet" href="style.css">
        <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #1b2735, #090a0f);
            color: #f4f4f4ff;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background-color: #111227ff;
            padding: 20px;
            text-align: center;
            border-bottom: 3px solid #3b82f6;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        header h1 {
            color: #3b82f6;
            font-size: 2em;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        nav {
            margin-top: 10px;
        }

        nav a {
            text-decoration: none;
            color: #f4f4f4;
            background-color: #2563eb;
            padding: 8px 14px;
            border-radius: 6px;
            margin: 0 5px;
            transition: background-color 0.3s, transform 0.2s;
            font-weight: 500;
        }

        nav a:hover {
            background-color: #3b82f6;
            transform: scale(1.05);
        }

        main {
            flex-grow: 1;
            padding: 30px;
            max-width: 800px;
            margin: 40px auto;
            background-color: rgba(17, 24, 39, 0.85);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        main h2 {
            color: #60a5fa;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: bold;
            color: #d1d5db;
        }

        input, select, textarea {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #3b82f6;
            background-color: #111827;
            color: white;
        }

        button {
            padding: 10px 15px;
            background-color: #2563eb;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
            align-self: flex-start;
            transition: background-color 0.3s, transform 0.2s;
        }

        button:hover {
            background-color: #3b82f6;
            transform: scale(1.05);
        }

        footer {
            background-color: #111827;
            color: #9ca3af;
            text-align: center;
            padding: 15px 0;
            font-size: 0.9em;
            margin-top: auto;
            border-top: 2px solid #3b82f6;
        }

        p {
            margin-top: 15px;
            line-height: 1.6;
        }

        /* Liens du contenu */
        main a {
            color: #60a5fa;
            text-decoration: none;
        }

        main a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <h1>Deefy - Lecteur de playlists</h1>
        <nav>
            <a href="?action=default">Accueil</a> |
            <a href="?action=playlist">Voir les playlists</a> |
            <a href="?action=add-playlist">Ajouter une playlist</a>|
            <a href="?action=signin">Connexion</a>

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
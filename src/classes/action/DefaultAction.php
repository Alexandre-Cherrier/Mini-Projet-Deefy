<?php

namespace iutnc\deefy\action;

class DefaultAction extends Action {

    public function execute(): string {
        $res = "<h2>Bienvenue sur DeeFy 🎵</h2>";

        if (isset($_SESSION['playlist'])) {
            $res .= "<p>Une playlist est actuellement en session : <strong>" . $_SESSION['playlist']['nom'] . "</strong></p>";
        } else {
            $res .= "<p>Aucune playlist en session.</p>";
        }

        return $res;
    }
}

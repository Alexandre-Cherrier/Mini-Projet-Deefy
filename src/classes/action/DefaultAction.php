<?php

namespace iutnc\deefy\action;

class DefaultAction extends Action {

    // affichage par défaut 
    public function execute(): string {
        $res = "<h2>Bienvenue sur DeeFy</h2>";

        return $res;
    }
}

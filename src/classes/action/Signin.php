<?php

namespace iutnc\deefy\action;

use iutnc\deefy\auth\AuthnProvider;

class Signin extends Action {

    public function execute(): string {
        
         if ($this->http_method === 'POST') {

        
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Vérification minimale
            if (empty($nom) || empty($password)) {
                return "<p>Veuillez remplir tous les champs.</p>";
            }

        

            // Affichage du message formaté
            return "<p>Nom : <strong>$nom</strong>, Email : <strong>$email</strong>, Âge : <strong>$age ans</strong></p>";
        }


    }



}

<?php

namespace iutnc\deefy\action;

use iutnc\deefy\auth\AuthnProvider;

class Signin extends Action {

    public function execute(): string {
        
         if ($this->http_method === 'POST') {

        
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Vérification des champs
            if (empty($nom) || empty($password)) {
                return "<p>Veuillez remplir tous les champs.</p>";
            }

            // Vérification de la validité de l'email et du password
        

            // Affichage du message formaté
            return "<p>Nom : <strong>$nom</strong>, Email : <strong>$email</strong>, Âge : <strong>$age ans</strong></p>";
        }


    }



}

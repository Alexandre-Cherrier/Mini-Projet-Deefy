<?php

namespace iutnc\deefy\action;

use iutnc\deefy\auth\AuthnProvider;

class Signin extends Action {

    public function execute(): string {
        
        if ($this->http_method === 'POST') {

            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            // Vérification des champs
            if (empty($email) || empty($password)) {
                return "<p>Veuillez remplir tous les champs.</p>";
            }

            // Vérification de la validité de l'email et du password
            
            if (AuthnProvider::signin($email, $password)) {
                return "<p>Connexion réussie</p>";
            }


                return "<p>Connexion refusé</p>";
        }

      
        return <<<HTML
        <h2>Connexion utilisateur</h2>
        <form method="post" action="?action=signin">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br><br>
            
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
            <button type="button" id="togglePassword">Afficher</button>
            <br><br>

            <button type="submit">Connexion</button>
        </form>

        <script>
        document.getElementById("togglePassword").addEventListener("click", function() {
            const passwordField = document.getElementById("password");
            const type = passwordField.getAttribute("type") === "password" ? "text" : "password";
            passwordField.setAttribute("type", type);
            
            // Change le texte du bouton selon l'état
            this.textContent = type === "password" ? "Afficher" : "Masquer";
        });
        </script>
        HTML;
    }

   
}

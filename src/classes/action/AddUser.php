<?php

namespace iutnc\deefy\action;

class AddUser extends Action {

    public function execute(): string {

        // Si la requête HTTP est de type POST 
        if ($this->http_method === 'POST') {

            // Récupération et filtrage des valeurs
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $password = $_POST['Password'] ?? '';

            // Vérification minimale
            if (empty($email) || empty($password)) {
                return "<p>Veuillez remplir tous les champs.</p>";
            }

            // Affichage du message formaté
            return "<p>Email : <strong>$email</strong></p>";
        }

        // Si la requête est de type GET 
        return <<<HTML
        <h2>Création utilisateur</h2>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br><br>

            <label for="age">Password :</label>
            <input type="password" id="Password" name="Password" required><br><br>

            <button type="submit">Création</button>
        </form>
        HTML;
    }
}

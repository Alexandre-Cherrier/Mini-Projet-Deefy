<?php

namespace iutnc\deefy\action;

class AddUser extends Action {

    public function execute(): string {

        // Si la requête HTTP est de type POST 
        if ($this->http_method === 'POST') {

            // Récupération et filtrage des valeurs
            $nom = filter_var($_POST['nom'] ?? '', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
            $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
            $age = filter_var($_POST['age'] ?? '', FILTER_SANITIZE_NUMBER_INT);

            // Vérification minimale
            if (empty($nom) || empty($email) || empty($age)) {
                return "<p>Veuillez remplir tous les champs.</p>";
            }

            // Affichage du message formaté
            return "<p>Nom : <strong>$nom</strong>, Email : <strong>$email</strong>, Âge : <strong>$age ans</strong></p>";
        }

        // Si la requête est de type GET 
        return <<<HTML
        <h2>Inscription utilisateur</h2>
        <form method="post" action="?action=add-user">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required><br><br>

            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required><br><br>

            <label for="age">Âge :</label>
            <input type="number" id="age" name="age" min="0" required><br><br>

            <button type="submit">S'inscrire</button>
        </form>
        HTML;
    }
}

<?php

// Tout ce qui touche à la session est ici.
// Ce fichier est à inclure tout en haut des pages, avant le HTML.

// httponly : le JavaScript ne peut pas lire le cookie de session
// samesite : un autre site ne peut pas envoyer de formulaire avec notre cookie
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Lax"
]);
session_start();

// Vrai si l'utilisateur est connecté
function estConnecte() {
    return isset($_SESSION["utilisateur"]);
}

// Enregistre l'utilisateur dans la session après une connexion réussie
function connecter($utilisateur) {
    // Nouvel identifiant de session, pour ne pas garder celui d'avant la connexion
    session_regenerate_id(true);

    // On ne met jamais le mot de passe dans la session
    $_SESSION["utilisateur"] = [
        "id" => $utilisateur["id_utilisateur"],
        "nom" => $utilisateur["nom"],
        "prenom" => $utilisateur["prenom"],
        "email" => $utilisateur["email"]
    ];
}

// Protège du HTML ou du JavaScript tapé dans un formulaire (faille XSS)
function afficher($texte) {
    return htmlspecialchars($texte, ENT_QUOTES, "UTF-8");
}

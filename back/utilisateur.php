<?php

// Les requêtes SQL sur la table utilisateur.
// On utilise prepare() et execute() : les valeurs sont envoyées à part,
// donc personne ne peut injecter du SQL dans un formulaire.

// Renvoie l'utilisateur qui a cet e-mail, ou false s'il n'existe pas
function trouverUtilisateur($bdd, $email) {
    $requete = $bdd->prepare("SELECT * FROM utilisateur WHERE email = :email");
    $requete->execute(["email" => $email]);

    return $requete->fetch();
}

// Ajoute un utilisateur. Le rôle et la date sont remplis tout seuls par la base.
function creerUtilisateur($bdd, $nom, $prenom, $email, $motDePasse) {
    // On enregistre le mot de passe haché, jamais en clair
    $motDePasseHache = password_hash($motDePasse, PASSWORD_DEFAULT);

    $requete = $bdd->prepare(
        "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe)
         VALUES (:nom, :prenom, :email, :mot_de_passe)"
    );
    $requete->execute([
        "nom" => $nom,
        "prenom" => $prenom,
        "email" => $email,
        "mot_de_passe" => $motDePasseHache
    ]);
}

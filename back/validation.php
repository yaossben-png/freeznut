<?php

// Vérifie les champs côté serveur.
// Le "required" du HTML ne suffit pas : on peut l'enlever avec F12.
// Chaque fonction renvoie un tableau d'erreurs. S'il est vide, tout est bon.

function validerInscription($nom, $prenom, $email, $motDePasse, $confirmation) {
    $erreurs = [];

    // 50 et 100 : ce sont les tailles des colonnes dans la table utilisateur
    if ($nom === "" || mb_strlen($nom) > 50) {
        $erreurs[] = "Le nom est obligatoire (50 caractères maximum).";
    }

    if ($prenom === "" || mb_strlen($prenom) > 50) {
        $erreurs[] = "Le prénom est obligatoire (50 caractères maximum).";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    if (mb_strlen($motDePasse) < 8) {
        $erreurs[] = "Le mot de passe doit faire au moins 8 caractères.";
    } elseif (strlen($motDePasse) > 72) {
        // password_hash ne lit que les 72 premiers octets
        $erreurs[] = "Le mot de passe est trop long (72 caractères maximum).";
    }

    if ($motDePasse !== $confirmation) {
        $erreurs[] = "Les deux mots de passe sont différents.";
    }

    return $erreurs;
}

function validerConnexion($email, $motDePasse) {
    $erreurs = [];

    if ($email === "" || $motDePasse === "") {
        $erreurs[] = "Remplis l'adresse e-mail et le mot de passe.";
    }

    return $erreurs;
}

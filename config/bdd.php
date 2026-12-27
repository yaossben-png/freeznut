<?php

// Connexion à la base de données avec PDO.
// Ces valeurs marchent avec XAMPP en local (root sans mot de passe).
// Le jour où le site est chez un hébergeur, il faudra les changer
// et ne surtout pas mettre le vrai mot de passe sur GitHub.
$host = "localhost";
$dbname = "freezenut";
$user = "root";
$password = "";

try {
    $bdd = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );

    // Si une requête SQL plante, PHP lance une exception au lieu de ne rien dire
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // fetch() renvoie un tableau avec le nom des colonnes : $ligne["email"]
    $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // On n'affiche pas $e : le message peut contenir des infos sur la base
    die("Erreur de connexion à la base de données.");
}

<?php
require __DIR__ . "/../back/session.php";

// Page réservée aux utilisateurs connectés
if (!estConnecte()) {
    header("Location: ../connexion/connexion.php");
    exit;
}

$utilisateur = $_SESSION["utilisateur"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Mon compte - Freeznut</title>
    <link rel="stylesheet" href="../style.css" type="text/css">
</head>
<body>
    <h1>Freeznut</h1>
    <div class="formulaire">
        <h2>Bonjour <?= afficher($utilisateur["prenom"]) ?></h2>
        <div>Nom : <?= afficher($utilisateur["nom"]) ?></div>
        <div>E-mail : <?= afficher($utilisateur["email"]) ?></div>

        <a href="../index.html">Retour à l'accueil</a>
        <a href="../connexion/deconnexion.php">Se déconnecter</a>
    </div>
</body>
</html>

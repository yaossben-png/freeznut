<?php
require __DIR__ . "/../back/session.php";
require __DIR__ . "/../back/validation.php";
require __DIR__ . "/../back/utilisateur.php";

// Déjà connecté : pas besoin de s'inscrire
if (estConnecte()) {
    header("Location: ../compte/compte.php");
    exit;
}

$erreurs = [];
$nom = "";
$prenom = "";
$email = "";

// On passe ici seulement quand le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. On récupère les champs (trim enlève les espaces au début et à la fin)
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $motDePasse = $_POST["mot_de_passe"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";

    // 2. On vérifie les champs
    $erreurs = validerInscription($nom, $prenom, $email, $motDePasse, $confirmation);

    // 3. Si tout est bon, on regarde si l'e-mail est libre puis on crée le compte
    if (empty($erreurs)) {
        require __DIR__ . "/../config/bdd.php";

        if (trouverUtilisateur($bdd, $email)) {
            $erreurs[] = "Un compte existe déjà avec cette adresse e-mail.";
        } else {
            creerUtilisateur($bdd, $nom, $prenom, $email, $motDePasse);
            header("Location: ../connexion/connexion.php?inscription=ok");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription - Freeznut</title>
    <link rel="stylesheet" href="../style.css" type="text/css">
</head>
<body>
    <h1>Freeznut</h1>
    <div class="formulaire">
        <h2>Créer un compte</h2>

        <?php foreach ($erreurs as $erreur) { ?>
            <div class="erreur"><?= afficher($erreur) ?></div>
        <?php } ?>

        <form method="post">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= afficher($nom) ?>" maxlength="50" required>

            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="<?= afficher($prenom) ?>" maxlength="50" required>

            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= afficher($email) ?>" maxlength="100" required>

            <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required>

            <label for="confirmation">Confirme le mot de passe</label>
            <input type="password" id="confirmation" name="confirmation" minlength="8" required>

            <button type="submit">S'inscrire</button>
        </form>

        <a href="../connexion/connexion.php">J'ai déjà un compte</a>
        <a href="../index.html">Retour à l'accueil</a>
    </div>
</body>
</html>

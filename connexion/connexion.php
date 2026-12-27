<?php
require __DIR__ . "/../back/session.php";
require __DIR__ . "/../back/validation.php";
require __DIR__ . "/../back/utilisateur.php";

// Déjà connecté : on va directement sur le compte
if (estConnecte()) {
    header("Location: ../compte/compte.php");
    exit;
}

$erreurs = [];
$email = "";

// On passe ici seulement quand le formulaire est envoyé
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. On récupère les champs
    $email = trim($_POST["email"] ?? "");
    $motDePasse = $_POST["mot_de_passe"] ?? "";

    // 2. On vérifie qu'ils sont remplis
    $erreurs = validerConnexion($email, $motDePasse);

    // 3. On cherche l'utilisateur et on compare le mot de passe avec celui de la base
    if (empty($erreurs)) {
        require __DIR__ . "/../config/bdd.php";
        $utilisateur = trouverUtilisateur($bdd, $email);

        if ($utilisateur && password_verify($motDePasse, $utilisateur["mot_de_passe"])) {
            connecter($utilisateur);
            header("Location: ../compte/compte.php");
            exit;
        }

        // Même message dans les deux cas, pour ne pas dire si l'e-mail existe
        $erreurs[] = "Adresse e-mail ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Freeznut</title>
    <link rel="stylesheet" href="../style.css" type="text/css">
</head>
<body>
    <h1>Freeznut</h1>
    <div class="formulaire">
        <h2>Se connecter</h2>

        <?php if (isset($_GET["inscription"])) { ?>
            <div class="succes">Ton compte est créé, tu peux te connecter.</div>
        <?php } ?>

        <?php foreach ($erreurs as $erreur) { ?>
            <div class="erreur"><?= afficher($erreur) ?></div>
        <?php } ?>

        <form method="post">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="<?= afficher($email) ?>" required>

            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>

            <button type="submit">Se connecter</button>
        </form>

        <a href="../inscription/inscription.php">Créer un compte</a>
        <a href="../index.html">Retour à l'accueil</a>
    </div>
</body>
</html>

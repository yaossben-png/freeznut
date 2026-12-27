<?php
require __DIR__ . "/../back/session.php";

// On vide la session, on la supprime, puis on revient à la page de connexion
$_SESSION = [];
session_destroy();

header("Location: connexion.php");
exit;

<?php
require __DIR__ . "/session.php";

// index.html est une page HTML : elle ne peut pas lire la session PHP toute seule.
// index.js appelle donc ce fichier, qui répond en JSON si on est connecté ou non.
header("Content-Type: application/json; charset=utf-8");
header("Cache-Control: no-store");

echo json_encode([
    "connecte" => estConnecte(),
    "prenom" => estConnecte() ? $_SESSION["utilisateur"]["prenom"] : null
]);

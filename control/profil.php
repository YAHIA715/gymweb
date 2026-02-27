<?php
// CONTROLLER : Profil
// TP1 : données en dur, pas de DB, pas de session

$email = $_POST["email"] ?? "test@mail.com";

$utilisateur = [
  "nom" => "hafsi yahia",
  "email" => $email,
  "abonnement" => "Premium",
];

// Traitements futurs :
// - authentification réelle
// - mise à jour du profil
// - abonnement depuis DB

require __DIR__ . "/../view/profil.php";
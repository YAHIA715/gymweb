<?php
// CONTROLLER : Gestion des utilisateurs (Admin)
// TP1 : données en dur, pas de DB

$utilisateurs = [
  ["id"=>1, "nom"=>"Ali Ahmed",   "email"=>"ali@mail.com",   "role"=>"Utilisateur", "abonnement"=>"Premium"],
  ["id"=>2, "nom"=>"Sara Lopez",  "email"=>"sara@mail.com",  "role"=>"Utilisateur", "abonnement"=>"Basic"],
  ["id"=>3, "nom"=>"Yahia Hafsi", "email"=>"yahia@mail.com", "role"=>"Utilisateur", "abonnement"=>"VIP"],
  ["id"=>4, "nom"=>"Admin Test",  "email"=>"admin@site.fr",  "role"=>"Admin",       "abonnement"=>"—"],
];

// Traitements futurs :
// - CRUD utilisateurs via PostgreSQL
// - rôles et permissions
// - liaison abonnements

require __DIR__ . "/../view/utilisateurs.php";
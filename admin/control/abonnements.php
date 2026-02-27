<?php
// CONTROLLER : Gestion des abonnements (Admin)
// TP1 : données en dur, pas de DB

$abonnements = [
  ["id"=>1, "nom"=>"Basic",   "prix"=>"25€ / mois", "duree"=>"Mensuel", "services"=>"Salle"],
  ["id"=>2, "nom"=>"Premium", "prix"=>"40€ / mois", "duree"=>"Mensuel", "services"=>"Salle + Cours collectifs"],
  ["id"=>3, "nom"=>"VIP",     "prix"=>"60€ / mois", "duree"=>"Mensuel", "services"=>"Illimité + Coach perso"],
];

// Traitements futurs :
// - CRUD abonnements via PostgreSQL
// - validation formulaire
// - liaison avec utilisateurs (abonnement actif)

require __DIR__ . "/../view/abonnements.php";
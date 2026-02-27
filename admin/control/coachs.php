<?php
// CONTROLLER : Gestion des coachs (Admin)
// TP1 : données en dur, pas de DB

$coachs = [
  ["id"=>1, "nom"=>"Sarah Benali", "spec"=>"Musculation", "email"=>"sarah@powergym.fr"],
  ["id"=>2, "nom"=>"Yanis Dupont", "spec"=>"HIIT / Cardio", "email"=>"yanis@powergym.fr"],
  ["id"=>3, "nom"=>"Lina Haddad", "spec"=>"Yoga / Mobilité", "email"=>"lina@powergym.fr"],
  ["id"=>4, "nom"=>"Karim Ali", "spec"=>"Cross Training", "email"=>"karim@powergym.fr"],
  ["id"=>5, "nom"=>"Nora Mezni", "spec"=>"Pilates", "email"=>"nora@powergym.fr"],
];

// Traitements futurs :
// - CRUD coachs via PostgreSQL (add/edit/delete)
// - upload photo
// - validation formulaire

require __DIR__ . "/../view/coachs.php";
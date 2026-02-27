<?php
// CONTROLLER : Gestion des activités (Admin)
// TP1 : données en dur, pas de DB

$activites = [
  ["id"=>1, "nom"=>"Musculation",     "jour"=>"Lundi",    "heure"=>"18:00", "coach"=>"Sarah Benali"],
  ["id"=>2, "nom"=>"HIIT / Cardio",   "jour"=>"Mercredi", "heure"=>"19:00", "coach"=>"Yanis Dupont"],
  ["id"=>3, "nom"=>"Yoga",           "jour"=>"Vendredi",  "heure"=>"18:30", "coach"=>"Lina Haddad"],
  ["id"=>4, "nom"=>"Cross Training", "jour"=>"Mardi",     "heure"=>"20:00", "coach"=>"Karim Ali"],
  ["id"=>5, "nom"=>"Pilates",        "jour"=>"Jeudi",     "heure"=>"17:30", "coach"=>"Nora Mezni"],
];

// Traitements futurs :
// - CRUD activités via PostgreSQL
// - association activité <-> coach
// - calendrier et filtrage

require __DIR__ . "/../view/activites.php";
<?php
// TP1 : données en dur

$activites = [
  ["nom" => "Musculation", "desc" => "Développement de la force et du muscle"],
  ["nom" => "HIIT", "desc" => "Entraînement intensif cardio"],
  ["nom" => "Yoga", "desc" => "Souplesse et relaxation"],
];

// Traitements futurs : récupération DB, filtres
require __DIR__ . "/../view/activites.php";
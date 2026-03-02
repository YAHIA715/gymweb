<?php
// TP1 : données en dur

$activites = [
  [
    "nom" => "Musculation",
    "icon" => "🏋️",
    "desc" => "Développez votre force et sculptez votre corps avec des équipements professionnels et un espace 100% performance.",
  ],
  [
    "nom" => "Fitness",
    "icon" => "🤸",
    "desc" => "Bougez en musique, améliorez votre condition physique et retrouvez l’énergie avec des séances dynamiques et accessibles.",
  ],
  [
    "nom" => "Cardio Training",
    "icon" => "❤️",
    "desc" => "Boostez votre endurance, brûlez un maximum de calories et renforcez votre cœur grâce à des entraînements progressifs.",
  ],
  [
    "nom" => "Cross Training",
    "icon" => "🔥",
    "desc" => "Alternez intensité, force et agilité dans des circuits complets pour repousser vos limites à chaque séance.",
  ],
  [
    "nom" => "Coaching personnel",
    "icon" => "💪",
    "desc" => "Profitez d’un suivi sur mesure avec un coach dédié pour atteindre vos objectifs plus vite et en toute sécurité.",
  ],
];

// Traitements futurs : récupération DB, filtres
require __DIR__ . "/../view/activites.php";

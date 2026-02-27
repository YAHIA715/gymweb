<?php
$abonnements = [
  [
    "nom" => "Basique",
    "prix" => "19€ / mois",
    "desc" => "Accès libre à la salle de musculation."
  ],
  [
    "nom" => "Premium",
    "prix" => "29€ / mois",
    "desc" => "Salle + cours collectifs + coaching de base."
  ],
  [
    "nom" => "VIP",
    "prix" => "49€ / mois",
    "desc" => "Accès illimité + coaching personnalisé."
  ],
];



require __DIR__ . "/../view/abonnements.php";
<?php
// CONTROLLER : Gestion de la FAQ (Admin)
// TP1 : données en dur, pas de base de données

$faqs = [
  [
    "id" => 1,
    "question" => "Quels sont les horaires d’ouverture ?",
    "reponse" => "La salle est ouverte tous les jours de 6h à 23h."
  ],
  [
    "id" => 2,
    "question" => "Puis-je résilier mon abonnement ?",
    "reponse" => "Oui, la résiliation est possible selon les conditions de l’abonnement."
  ],
  [
    "id" => 3,
    "question" => "Proposez-vous des cours collectifs ?",
    "reponse" => "Oui, nous proposons plusieurs cours collectifs chaque semaine."
  ],
  [
    "id" => 4,
    "question" => "Y a-t-il un coach personnel ?",
    "reponse" => "Oui, un coach personnel est disponible avec l’abonnement Premium et VIP."
  ],
];

// Traitements futurs :
// - CRUD FAQ (ajout / modification / suppression)
// - stockage en base PostgreSQL

require __DIR__ . "/../view/faq.php";
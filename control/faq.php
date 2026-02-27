<?php
// CONTROLLER : FAQ
// TP1 : données en dur (pas de DB)

$faqs = [
  ["q" => "Quels sont les horaires d’ouverture ?", "a" => "Nous sommes ouverts 7j/7 de 06h à 23h."],
  ["q" => "Puis-je résilier mon abonnement ?", "a" => "Oui, la résiliation est possible selon les conditions de l’abonnement."],
  ["q" => "Proposez-vous des cours collectifs ?", "a" => "Oui : HIIT, Yoga, Cardio, Renforcement, etc."],
  ["q" => "Y a-t-il un coaching personnalisé ?", "a" => "Oui, un coach peut vous accompagner selon l’offre choisie."],
];

require __DIR__ . "/../view/faq.php";
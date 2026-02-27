<?php
// CONTROLLER : Contact
// TP1 : pas d'envoi mail réel, simple formulaire

$message_ok = ($_SERVER["REQUEST_METHOD"] === "POST");

require __DIR__ . "/../view/contact.php";

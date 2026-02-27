<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>PowerGym</title>
  <link rel="stylesheet" href="../view/style.css">
</head>
<body>

<nav class="fixed top-0 left-0 right-0 z-50 bg-black/80 backdrop-blur">
  <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
  
  <div class="font-extrabold tracking-wide text-white">PowerGym</div>

   <div class="flex gap-6 text-sm uppercase tracking-wider items-center">

  <a href="../control/accueil.php" class="text-white/80 hover:text-lime-500">
    Accueil
  </a>
  <a href="../control/activites.php" class="text-white/80 hover:text-lime-500">
    Activités
  </a>
  <a href="../control/abonnements.php" class="text-white/80 hover:text-lime-500">
    Abonnements
  </a>
  <a href="../control/faq.php" class="text-white/80 hover:text-lime-500">FAQ</a>
<a href="../control/contact.php" class="text-white/80 hover:text-lime-500">Contact</a>

  <?php if (isset($utilisateur)): ?>
    <!-- UTILISATEUR CONNECTÉ -->
    <a href="../control/profil.php"
       class="px-4 py-2  text-white/80 hover:text-lime-500">
      <?= htmlspecialchars($utilisateur["nom"]) ?>
    </a>
  <?php else: ?>
    <!-- UTILISATEUR NON CONNECTÉ -->
    <a href="../control/login.php"
       class="px-4 py-2 bg-lime-500 rounded-full hover:bg-lime-300 hover:text-black transition font-bold">
      Se connecter
    </a>
  <?php endif; ?>

</div>
</nav>

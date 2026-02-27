<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Admin - PowerGym</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white min-h-screen flex items-center justify-center px-6">

  <div class="w-full max-w-md bg-gray-900 border border-white/10 rounded-xl p-6">
    <h1 class="text-2xl font-extrabold uppercase mb-6 text-center">Admin - Connexion</h1>

    <form action="../control/dashboard.php" method="post" class="space-y-4">
      <div>
        <label class="block text-sm text-white/70 mb-1">Email</label>
        <input type="email" required
               class="w-full px-4 py-3 rounded-lg bg-black/40 border border-white/10 outline-none focus:border-lime-500">
      </div>
      <div>
        <label class="block text-sm text-white/70 mb-1">Mot de passe</label>
        <input type="password" required
               class="w-full px-4 py-3 rounded-lg bg-black/40 border border-white/10 outline-none focus:border-lime-500">
      </div>

      <button type="submit"
              class="w-full px-6 py-3 bg-lime-500 text-black font-bold uppercase rounded-full hover:bg-lime-300 transition">
        Connexion
      </button>
    </form>

    <p class="text-xs text-white/60 mt-4">
      TP1 : aucune vérification n’est effectuée, redirection directe vers le tableau de bord.
    </p>

    <div class="mt-6 text-center">
      <a href="../index.php" class="text-white/70 hover:text-lime-400 text-sm">Retour au site</a>
    </div>
  </div>

</body>
</html>
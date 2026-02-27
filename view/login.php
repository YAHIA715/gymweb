<?php require __DIR__ . "/header.php"; ?>

<main class="pt-24 bg-black text-white min-h-screen">
  <div class="max-w-md mx-auto px-6">

    <h1 class="text-3xl font-extrabold uppercase mb-8 text-center">Se connecter</h1>

    <div class="bg-gray-900 border border-white/10 rounded-xl p-6">
      <form action="../control/profil.php" method="post" class="space-y-4">
        <div>
          <label class="block text-sm text-white/70 mb-1">Email</label>
          <input type="email" name="email"
                 class="w-full px-4 py-3 rounded-lg bg-black/40 border border-white/10 outline-none
                        focus:border-lime-500"
                 placeholder="ex: test@mail.com" required>
        </div>

        <div>
          <label class="block text-sm text-white/70 mb-1">Mot de passe</label>
          <input type="password" name="password"
                 class="w-full px-4 py-3 rounded-lg bg-black/40 border border-white/10 outline-none
                        focus:border-lime-500"
                 placeholder="••••••••" required>
        </div>

        <!-- TP1 : connexion non vérifiée -->
        <button type="submit"
                class="w-full px-6 py-3 bg-lime-500 text-black font-bold uppercase rounded-full
                       hover:bg-lime-300 transition">
          Connexion
        </button>
      </form>

      <p class="text-xs text-white/60 mt-4">
        TP1 : aucun mot de passe n’est vérifié. Le bouton redirige directement vers le profil.
      </p>
    </div>

  </div>
</main>

<?php require __DIR__ . "/footer.php"; ?>
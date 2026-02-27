<?php require __DIR__ . "/header.php"; ?>

<main class="pt-24 bg-black text-white min-h-screen">
  <div class="max-w-6xl mx-auto px-6">

    <h1 class="text-3xl font-extrabold uppercase mb-10">Profil</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

      <!-- Infos -->
      <div class="bg-gray-900 border border-white/10 rounded-xl p-6">
        <h2 class="font-bold uppercase mb-4">Mes informations</h2>

        <p class="text-white/80 mb-2"><span class="text-white/60">Nom :</span> <?= htmlspecialchars($utilisateur["nom"]) ?></p>
        <p class="text-white/80 mb-2"><span class="text-white/60">Email :</span> <?= htmlspecialchars($utilisateur["email"]) ?></p>

        <div class="mt-6 flex gap-3 flex-wrap">
          <a href="#"
             class="px-5 py-2 rounded-full border border-white/20 hover:border-lime-500 transition uppercase text-sm">
            Modifier
          </a>
          <a href="#"
             class="px-5 py-2 rounded-full border border-red-400/40 hover:border-red-400 transition uppercase text-sm">
            Supprimer mon compte
          </a>
        </div>

        <p class="text-xs text-white/60 mt-4">
          TP1 : boutons non fonctionnels (traitements futurs).
        </p>
      </div>

      <!-- Abonnement -->
      <div class="bg-gray-900 border border-white/10 rounded-xl p-6">
        <h2 class="font-bold uppercase mb-4">Mon abonnement</h2>

        <p class="text-white/80 mb-2">
          <span class="text-white/60">Offre :</span>
          <span class="text-lime-400 font-bold"><?= htmlspecialchars($utilisateur["abonnement"]) ?></span>
        </p>

        <p class="text-white/70">
          Accès salle + cours collectifs (exemple TP1).
        </p>

        <div class="mt-6">
          <a href="../control/abonnements.php"
             class="inline-block px-6 py-3 bg-lime-500 text-black font-bold uppercase rounded-full
                    hover:bg-lime-300 transition">
            Voir les abonnements
          </a>
        </div>
      </div>

    </div>
  </div>
</main>

<?php require __DIR__ . "/footer.php"; ?>

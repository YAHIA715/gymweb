<?php require __DIR__ . "/header.php"; ?>

<main class="pt-24 bg-black text-white min-h-screen">
  <section class="max-w-6xl mx-auto px-6 py-10">
    <div class="text-center max-w-3xl mx-auto">
      <p class="uppercase tracking-[0.25em] text-lime-400 text-xs md:text-sm mb-3">PowerGym</p>
      <h1 class="text-3xl md:text-5xl font-extrabold uppercase mb-4">Nos activités</h1>
      <p class="text-white/70 md:text-lg">
        Découvrez des entraînements pensés pour tous les niveaux. Choisissez l’activité qui vous motive,
        progressez à votre rythme et transformez vos résultats.
      </p>
    </div>

    <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
      <?php foreach ($activites as $a): ?>
        <article class="group rounded-2xl border border-white/10 bg-gradient-to-b from-gray-900 to-black p-6 md:p-7
                        hover:border-lime-400/60 hover:-translate-y-1 transition duration-300">
          <div class="h-14 w-14 rounded-full bg-lime-500/20 border border-lime-400/30
                      flex items-center justify-center text-2xl mb-5">
            <?= htmlspecialchars($a["icon"]) ?>
          </div>

          <h2 class="text-xl md:text-2xl font-bold mb-3 group-hover:text-lime-400 transition">
            <?= htmlspecialchars($a["nom"]) ?>
          </h2>

          <p class="text-white/75 leading-relaxed">
            <?= htmlspecialchars($a["desc"]) ?>
          </p>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="mt-12 text-center">
      <a href="../control/abonnements.php"
         class="inline-block px-8 py-3 rounded-full bg-lime-500 text-black font-bold uppercase tracking-wide
                hover:bg-lime-300 transition">
        Je commence maintenant
      </a>
    </div>
  </section>
</main>

<?php require __DIR__ . "/footer.php"; ?>

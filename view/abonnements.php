<?php require __DIR__ . "/header.php"; ?>

<main class="pt-24 bg-black text-white min-h-screen">
  <div class="max-w-6xl mx-auto px-6">

    <h1 class="text-3xl md:text-4xl font-extrabold uppercase text-center mb-12">
      Nos abonnements
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

      <?php foreach ($abonnements as $a): ?>
        <div class="bg-gray-900 border border-white/10 rounded-xl p-8 text-center">

          <h2 class="text-xl font-bold uppercase mb-4">
            <?= $a["nom"] ?>
          </h2>

          <div class="text-4xl font-extrabold text-lime-400 mb-4">
            <?= $a["prix"] ?>
          </div>

          <p class="text-white/70 mb-6">
            <?= $a["desc"] ?>
          </p>

          <a href="../control/login.php"
             class="inline-block px-6 py-3 rounded-full bg-lime-500 text-black font-bold uppercase
                    hover:bg-lime-300 transition">
            Choisir
          </a>

        </div>
      <?php endforeach; ?>

    </div>

  </div>
</main>

<?php require __DIR__ . "/footer.php"; ?>
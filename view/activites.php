<?php require __DIR__ . "/header.php"; ?>

<main class="pt-24 bg-black text-white min-h-screen">
  <div class="max-w-6xl mx-auto px-6">

    <h1 class="text-3xl font-extrabold uppercase mb-10">Nos activités</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <?php foreach ($activites as $a): ?>
        <div class="bg-gray-900 p-6 rounded-xl border border-white/10">
          <h2 class="font-bold mb-2"><?= $a["nom"] ?></h2>
          <p class="text-white/70"><?= $a["desc"] ?></p>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</main>

<?php require __DIR__ . "/footer.php"; ?>
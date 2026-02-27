<?php require __DIR__ . "/header.php"; ?>

<main class="pt-24 bg-black text-white min-h-screen">
  <div class="max-w-6xl mx-auto px-6">
    <h1 class="text-3xl md:text-4xl font-extrabold uppercase mb-4">Contact</h1>
    <p class="text-white/70 mb-10">Une question ? Envoie-nous un message.</p>

    <?php if (!empty($message_ok)): ?>
      <div class="mb-6 rounded-lg border border-lime-400/40 bg-lime-400/10 px-4 py-3 text-sm text-lime-300">
        Message envoye (mode TP1, sans envoi reel).
      </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Formulaire -->
      <form action="../control/contact.php" method="post"
            class="bg-gray-900 border border-white/10 rounded-xl p-6 space-y-4">

        <div>
          <label class="block text-sm text-white/70 mb-1">Nom</label>
          <input name="nom" required
                 class="w-full px-4 py-3 rounded-lg bg-black/40 border border-white/10 outline-none focus:border-lime-500"
                 placeholder="Votre nom">
        </div>

        <div>
          <label class="block text-sm text-white/70 mb-1">Email</label>
          <input type="email" name="email" required
                 class="w-full px-4 py-3 rounded-lg bg-black/40 border border-white/10 outline-none focus:border-lime-500"
                 placeholder="ex: contact@mail.com">
        </div>

        <div>
          <label class="block text-sm text-white/70 mb-1">Message</label>
          <textarea name="message" rows="5" required
                    class="w-full px-4 py-3 rounded-lg bg-black/40 border border-white/10 outline-none focus:border-lime-500"
                    placeholder="Écrivez votre message..."></textarea>
        </div>

        <button type="submit"
                class="w-full px-6 py-3 bg-lime-500 text-black font-bold uppercase rounded-full hover:bg-lime-300 transition">
          Envoyer
        </button>

        
      </form>

      <!-- Infos -->
      <div class="bg-gray-900 border border-white/10 rounded-xl p-6">
        <h2 class="font-bold uppercase mb-4">Nos coordonnées</h2>
        <ul class="space-y-3 text-white/70 text-sm">
          <li><span class="text-lime-400">📍</span> Avignon, France</li>
          <li><span class="text-lime-400">📞</span> +33 6 12 34 56 78</li>
          <li><span class="text-lime-400">✉️</span> contact@powergym.fr</li>
        </ul>
        <div class="mt-6">
          <p class="text-white/60 text-sm">Horaires :</p>
          <p class="text-white/70 text-sm">Lun–Dim : 06h — 23h</p>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . "/footer.php"; ?>

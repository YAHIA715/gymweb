<footer class="bg-black border-t border-white/10">
  <div class="max-w-6xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">

    <!-- COLONNE 1 : LOGO / DESCRIPTION -->
    <div>
      <h3 class="text-xl font-extrabold uppercase mb-3 text-lime-500">PowerGym</h3>
      <p class="text-white/70 text-sm">
        Salle de sport dédiée à la musculation, au fitness et au bien-être.
        Entraînez-vous avec des professionnels.
      </p>
    </div>

    <!-- COLONNE 2 : LIENS -->
    <div>
      <h4 class="font-bold uppercase mb-3">Navigation</h4>
      <ul class="space-y-2 text-sm text-white/70">
        <li><a href="../control/accueil.php" class="hover:text-lime-400">Accueil</a></li>
        <li><a href="../control/activites.php" class="hover:text-lime-400">Activités</a></li>
        <li><a href="../control/abonnements.php" class="hover:text-lime-400">Abonnements</a></li>
        <li><a href="../control/login.php" class="hover:text-lime-400">Se connecter</a></li>
      </ul>
    </div>

    <!-- COLONNE 3 : CONTACT -->
    <div>
      <h4 class="font-bold uppercase mb-3">Contact</h4>
      <ul class="space-y-2 text-sm text-white/70">
        <li>📍 Avignon, France</li>
        <li>📞 +33 6 12 34 56 78</li>
        <li>✉️ contact@powergym.fr</li>
      </ul>
    </div>

  </div>

  <!-- BARRE DU BAS -->
  <div class="border-t border-white/10 py-4 text-center text-sm text-white/60">
    © <?= date("Y") ?> PowerGym — Tous droits réservés
  </div>
</footer>

</body>
</html>
<?php
session_start();
$activePage = basename($_SERVER['PHP_SELF']);
?>
<nav class="fixed top-0 left-0 w-full z-50 bg-indigo-800 text-white shadow-lg">
  <div class="container mx-auto flex justify-between items-center px-4 py-3">
    <!-- Logo -->
    <a href="accueil.php" class="text-xl font-bold">Salle du Royaume</a>

    <!-- Liens -->
    <ul class="flex space-x-6">
      <li><a href="accueil.php" class="<?= ($activePage == 'accueil.php') ? 'text-yellow-400 font-semibold' : '' ?>">Accueil</a></li>
      <li><a href="calendrier-litturgique.php" class="<?= ($activePage == 'calendrier-litturgique.php') ? 'text-yellow-400 font-semibold' : '' ?>" title="Programme des activités">Calendrier</a></li>
      
      <?php if (!isset($_SESSION['email'])) { ?>
        <li><a href="se-connecter.php" class="<?= ($activePage == 'se-connecter.php') ? 'text-yellow-400 font-semibold' : '' ?>">Se connecter</a></li>
      <?php } else { ?>
        <li>
          <a href="logout-user.php" onclick="return confirm('Voulez-vous vous déconnecter ?')">
            Bienvenue [ <?= $_SESSION['nom']; ?> ]
          </a>
        </li>
      <?php } ?>
    </ul>
  </div>
</nav>

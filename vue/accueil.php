<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualités - Salle du Royaume</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <!-- MENU GLOBAL FIXE -->
  <?php $activePage = "accueil"; ?>
  <nav class="fixed top-0 left-0 w-full z-50 bg-indigo-800 text-white shadow-lg">
    <div class="container mx-auto flex justify-between items-center px-4 py-3">
      <a href="accueil.php" class="text-xl font-bold">Salle du Royaume</a>
      <ul class="flex space-x-6">
        <li><a href="accueil.php" class="<?= ($activePage=='accueil')?'underline':'' ?>">Accueil</a></li>
        <li><a href="calendrier-litturgique.php" class="<?= ($activePage=='calendrier-litturgique')?'underline':'' ?>">Calendrier</a></li>
        <li class="nav-item"><a class="nav-link <?= ($activePage=='inscription.php')?'active':'' ?>" href="inscription.php">S'inscrire</a></li>
        
      </ul>
    </div>
  </nav>

  <!-- HEADER FILTRE FIXE SOUS MENU -->
  <header class="fixed top-16 left-0 w-full z-40 bg-gradient-to-r from-indigo-700 to-blue-600 text-white shadow-md">
    <div class="container mx-auto px-4 py-4">
      <h1 class="text-2xl font-bold mb-2 text-center">Salle du Royaume - Actualités</h1>
      <p class="text-center mb-4 opacity-90">📢 Annonces, nouvelles et évènements locaux</p>

      <!-- Formulaire de filtrage -->
      <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="text" name="titre" placeholder="Rechercher par titre..."
               value="<?= isset($_GET['titre']) ? htmlspecialchars($_GET['titre']) : '' ?>"
               class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 focus:ring-2 focus:ring-yellow-400 w-full" />

        <input type="date" name="date"
               value="<?= isset($_GET['date']) ? htmlspecialchars($_GET['date']) : '' ?>"
               class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 focus:ring-2 focus:ring-yellow-400 w-full" />

        <input type="text" name="categorie" placeholder="Catégorie..."
               value="<?= isset($_GET['categorie']) ? htmlspecialchars($_GET['categorie']) : '' ?>"
               class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 focus:ring-2 focus:ring-yellow-400 w-full" />

        <button type="submit"
                class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold py-2 px-4 rounded-lg shadow w-full">
          Filtrer
        </button>
      </form>
    </div>
  </header>

  <!-- CONTENU PRINCIPAL -->
  <main class="pt-[280px] container mx-auto px-4"> <!-- 64px menu + 140px header ≈ 280px -->
    <h2 class="text-2xl font-bold mb-6">📋 Actualités récentes</h2>

    <?php
      include '../model/connexion.php';
      $conditions = [];
      $params = [];

      if (!empty($_GET['titre'])) {
          $conditions[] = "titre LIKE :titre";
          $params[':titre'] = '%' . $_GET['titre'] . '%';
      }
      if (!empty($_GET['date'])) {
          $conditions[] = "DATE(created_at) = :date";
          $params[':date'] = $_GET['date'];
      }
      if (!empty($_GET['categorie'])) {
          $conditions[] = "categorie LIKE :categorie";
          $params[':categorie'] = '%' . $_GET['categorie'] . '%';
      }

      $sql = "SELECT * FROM actualites";
      if (!empty($conditions)) {
          $sql .= " WHERE " . implode(" AND ", $conditions);
      }
      $sql .= " ORDER BY created_at DESC";

      $stmt = $pdo->prepare($sql);
      $stmt->execute($params);

      if ($stmt->rowCount() > 0) {
          echo '<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">';
          while($info = $stmt->fetch()) {
              $images = array_filter(array_map('trim', explode(',', $info['image'])));
              $img_principale = !empty($images) ? "./admin/" . htmlspecialchars($images[0]) : "../ressources/img/placeholder.jpg";
    ?>
      <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition">
        <img src="<?= $img_principale ?>" alt="Image annonce" class="h-48 w-full object-cover" />
        <div class="p-5">
          <h3 class="text-lg font-bold text-indigo-700 mb-2"><?= htmlspecialchars($info['titre']) ?></h3>
          <p class="text-gray-600 mb-3 line-clamp-3"><?= $info['description']; ?></p>
          <ul class="text-sm text-gray-500 space-y-1">
            <li>📅 <?= $info['created_at'] ?></li>
            <li>📌 <?= htmlspecialchars($info['type_actualites']) ?></li>
            <li>
              💬 <a class="text-indigo-600 font-semibold hover:underline"
                     target="_blank"
                     href="https://wa.me/243829738514?text=Bonjour,%20je%20souhaite%20plus%20d'informations%20concernant%20<?= urlencode($info['titre']) ?>.">
                Contacter via WhatsApp
              </a>
            </li>
          </ul>
        </div>
      </div>
    <?php 
          }
          echo '</div>';
      } else {
          echo '<div class="bg-yellow-100 border border-yellow-300 text-yellow-800 p-4 rounded-lg text-center">⚠️ Aucune annonce trouvée.</div>';
      }
    ?>
  </main>

  <!-- FOOTER -->
  <footer class="bg-indigo-800 text-white text-center py-6 mt-12">
    <p>&copy; 2025 Salle du Royaume - Toutes les annonces locales</p>
  </footer>

</body>
</html>

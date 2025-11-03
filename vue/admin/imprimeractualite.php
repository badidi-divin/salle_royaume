<?php
session_start();
require_once '../../model/connexion.php'; // ta connexion PDO ici
$cod=$_SESSION['role'];
if ($_SESSION['role']=='admin') {
      // Recherche
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sql = "SELECT * FROM actualites WHERE titre LIKE :search ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['search' => '%' . $search . '%']);
    $actualites = $stmt->fetchAll();
}else{
   // Recherche
   $search = isset($_GET['search']) ? $_GET['search'] : '';
   $sql = "SELECT * FROM actualites WHERE titre LIKE :search AND microfinance_id='$cod' ORDER BY id DESC";
   $stmt = $pdo->prepare($sql);
   $stmt->execute(['search' => '%' . $search . '%']);
   $actualites = $stmt->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Impression </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { background-color: #fff; font-family: 'Arial', sans-serif; }
    .table th, .table td { font-size: 14px; vertical-align: middle; }
    .table th { background-color: #343a40; color: white; }
    img { object-fit: cover; }
    @media print {
      a, button, form { display: none !important; }
      .no-print { display: none; }
    }
  </style>
  <script>
    window.onload = function() {
      window.print();
    }
  </script>
</head>
<body>

<div class="container mt-4">
  <h2 class="mb-4 text-center">📰 Liste des Actualités de la Paroisse</h2>

  <div class="table-responsive">
  <table class="table table-bordered table-hover bg-white">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Titre</th>
          <th>Contenu</th>
          <th>Type_Pannes</th>
          <th>Images</th>
          <th>Catégorie</th>
          <th>Date de publication</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($actualites) > 0): ?>
          <?php foreach ($actualites as $i => $actu): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= htmlspecialchars($actu['titre']) ?></td>
              <td><?= htmlspecialchars(substr($actu['description'], 0, 100)) ?>...</td>
              <td><?= htmlspecialchars($actu['type_actualites']) ?></td>
              <td><a href="<?= htmlspecialchars($actu['image']) ?>" target="_blank"><img src="<?= htmlspecialchars($actu['image']) ?>" alt="" width="50px" height="80px"></a></td>
              <td><?= htmlspecialchars($actu['microfinance_id']) ?></td>
              <td><?= htmlspecialchars($actu['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center">Aucune Panne trouvée.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>

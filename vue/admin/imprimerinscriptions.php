<?php
session_start();
require_once '../../model/connexion.php'; // ta connexion PDO ici
$cod=$_SESSION['role'];

if ($_SESSION['role']=='admin') {
    // Recherche
  $search = isset($_GET['search']) ? $_GET['search'] : '';
  $sql = "SELECT im.*, mf.nom AS microfinance_nom 
          FROM inscriptions_microfinance im
          LEFT JOIN micro_finances mf ON im.microfinance_id = mf.id
          WHERE im.nom LIKE :search OR im.prenom LIKE :search ORDER BY im.id DESC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute(['search' => '%' . $search . '%']);
  $inscriptions = $stmt->fetchAll();
}else{
  // Recherche
$search = isset($_GET['search']) ? $_GET['search'] : '';
$cod = $_SESSION['role']; // On suppose que l'ID de la microfinance est stocké dans la session 'role'

// Préparation de la requête avec paramètre pour éviter toute injection
$sql = "SELECT im.*, mf.nom AS microfinance_nom 
        FROM inscriptions_microfinance im
        LEFT JOIN micro_finances mf ON im.microfinance_id = mf.id
        WHERE (im.nom LIKE :search OR im.prenom LIKE :search)
        AND im.microfinance_id = :cod
        ORDER BY im.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'search' => '%' . $search . '%',
    'cod' => $cod
]);
$inscriptions = $stmt->fetchAll();

}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Impression - Liste des Inscriptions</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body { margin: 0; padding: 20px; font-family: 'Arial', sans-serif; background: white; }
    h2 { text-align: center; margin-bottom: 30px; }
    .table-container { width: 95%; margin: auto; }
    .table th, .table td { font-size: 13px; vertical-align: middle; }
  </style>
</head>
<body onload="window.print()">

  <?php
        if ($_SESSION['role']=='admin') { ?>
  <h2 class="mb-4">📋 Liste des Inscriptions aux Micro- finances</h2>
  <?php }else{ ?>
      <h2 class="mb-4">📋 Enregistrement de <?php echo $_SESSION['role']; ?></h2>
  <?php } ?>

  <div class="table-container">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Sexe</th>
          <th>Téléphone</th>
          <th>Email</th>
          <th>Adresse</th>
          <th>Profession</th>
          <th>Micro-Finance</th>
          <th>Date</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($inscriptions) > 0): ?>
          <?php foreach ($inscriptions as $i => $ins): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= htmlspecialchars($ins['nom']) ?></td>
              <td><?= htmlspecialchars($ins['prenom']) ?></td>
              <td><?= htmlspecialchars($ins['sexe']) ?></td>
              <td><?= htmlspecialchars($ins['telephone']) ?></td>
              <td><?= htmlspecialchars($ins['email']) ?></td>
              <td><?= htmlspecialchars($ins['adresse']) ?></td>
              <td><?= htmlspecialchars($ins['profession']) ?></td>
              <td><?= htmlspecialchars($ins['microfinance_id']) ?></td>
              <td><?= htmlspecialchars($ins['date_inscription']) ?></td>
              <td>
                <span class="badge bg-<?= $ins['statut_validation'] == 'Validée' ? 'success' : ($ins['statut_validation'] == 'Rejetée' ? 'danger' : 'secondary') ?>">
                  <?= ucfirst($ins['statut_validation']) ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="11" class="text-center">Aucune inscription trouvée.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

</body>
</html>

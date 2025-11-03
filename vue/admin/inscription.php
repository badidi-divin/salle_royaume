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
  <title>Liste des Inscriptions</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { background-color: #f4f6f9; font-family: 'Arial', sans-serif; }
    .sidebar { height: 100vh; background-color: #343a40; position: fixed; width: 250px; top: 0; left: 0; color: white; }
    .sidebar a { color: white; display: block; padding: 12px 20px; text-decoration: none; }
    .sidebar a:hover { background-color: #495057; }
    .content { margin-left: 250px; padding: 20px; }
    .search-bar { max-width: 300px; }
    .table th, .table td { font-size: 14px; vertical-align: middle; }
  </style>
</head>
<body>

<?php include 'menu.php'; ?>

<div class="content">
  
<?php
        if ($_SESSION['role']=='admin') { ?>
  <h2 class="mb-4">📋 Liste des Inscriptions aux Micro- finances</h2>
  <?php }else{ ?>
      <h2 class="mb-4">📋 Enregistrement de <?php echo $_SESSION['role']; ?></h2>
  <?php } ?>

  <form method="GET" class="d-flex mb-3">
    <input type="text" name="search" class="form-control me-2 search-bar" placeholder="🔎 Nom ou Prénom..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary">Rechercher</button>
    <a href="enregistrer_inscription.php" class="btn btn-success ms-2"><i class="bi bi-plus-circle"></i> Ajouter</a>
    <a class="btn btn-secondary ms-2" href="imprimerinscriptions.php"><i class="bi bi-printer"></i> Imprimer</a>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Nom</th>
          <th>Post-Nom</th>
          <th>Prénom</th>
          <th>Sexe</th>
          <th>Etat_Civil</th>
          <th>Nationalité</th>
          <th>Type_Identité</th>
          <th>Numero_identité</th>
          <th>Adresse</th>
          <th>Téléphone</th>
          <th>Email</th>
          <th>Profession</th>
          <th>Revenus_Mensuel</th>
          <th>Date d'inscription</th>
          <th>Statut</th>
          <th>Micro-Finance</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($inscriptions) > 0): ?>
          <?php foreach ($inscriptions as $i => $ins): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= htmlspecialchars($ins['nom']) ?></td>
              <td><?= htmlspecialchars($ins['postnom']) ?></td>
              <td><?= htmlspecialchars($ins['prenom']) ?></td>
              <td><?= htmlspecialchars($ins['sexe']) ?></td>
              <td><?= htmlspecialchars($ins['etat_civil']) ?></td>
              <td><?= htmlspecialchars($ins['nationalite']) ?></td>
              <td><?= htmlspecialchars($ins['type_identite']) ?></td>
              <td><?= htmlspecialchars($ins['numero_identite']) ?></td>
              <td><?= htmlspecialchars($ins['adresse']) ?></td>
              <td><?= htmlspecialchars($ins['telephone']) ?></td>
              <td><?= htmlspecialchars($ins['email']) ?></td>
              <td><?= htmlspecialchars($ins['profession']) ?></td>
              <td><?= htmlspecialchars($ins['revenu_mensuel']) ?></td>
              <td><?= htmlspecialchars($ins['date_inscription']) ?></td>
              <td><span class="badge bg-<?= $ins['statut_validation'] == 'Validée' ? 'success' : ($ins['statut_validation'] == 'Rejetée' ? 'danger' : 'secondary') ?>">
                <?= ucfirst($ins['statut_validation']) ?>
              </span></td>
              <td><?= htmlspecialchars($ins['microfinance_id']) ?></td>
              <td>
                <a href="enregistrer_inscription.php?id2=<?= htmlspecialchars($ins['id']) ?>" class="btn btn-success"><i class="bi bi-pencil"></i></a>
                <a onclick="return confirm('Supprimer cette inscription ?')" class="btn btn-danger" href="../../controllers/supprimerinscription.php?id=<?= htmlspecialchars($ins['id']); ?>"><i class="bi bi-trash"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="12" class="text-center">Aucune inscription trouvée.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>

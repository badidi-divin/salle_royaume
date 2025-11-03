<?php
session_start();
require_once '../../model/connexion.php'; // ta connexion PDO ici
$cod=$_SESSION['role'];

// Recherche
if ($_SESSION['role']=='admin') {
  $search = isset($_GET['search']) ? $_GET['search'] : '';
  $sql = "SELECT * FROM micro_finances WHERE nom LIKE :search  ORDER BY id DESC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute(['search' => '%' . $search . '%']);
  $microFinances = $stmt->fetchAll();
}else{
  $search = isset($_GET['search']) ? $_GET['search'] : '';
  $sql = "SELECT * FROM micro_finances WHERE nom LIKE :search AND nom='$cod' ORDER BY id DESC";
  $stmt = $pdo->prepare($sql);
  $stmt->execute(['search' => '%' . $search . '%']);
  $microFinances = $stmt->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Liste des Micro-Finances</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { background-color: #f4f6f9; }
    .content { margin-left: 250px; padding: 20px; }
    .search-bar { max-width: 300px; }
    .table th, .table td { font-size: 14px; vertical-align: middle; }
    body {
      font-family: 'Arial', sans-serif;
      background-color: #f4f6f9;
    }
    .sidebar {
      height: 100vh;
      background-color: #343a40;
      padding-top: 20px;
      position: fixed;
      width: 250px;
      top: 0;
      left: 0;
      color: white;
    }
    .sidebar a {
      color: white;
      display: block;
      padding: 12px 20px;
      text-decoration: none;
    }
    .sidebar a:hover {
      background-color: #495057;
    }
    .content {
      margin-left: 250px;
      padding: 20px;
    }
    .card {
      border-radius: 10px;
    }
    .navbar {
      margin-left: 250px;
    }
  </style>
</head>
<body>

 <?php include 'menu.php'; ?>

      <hr class="my-4" />
<div class="content">
<?php
        if ($_SESSION['role']=='admin') { ?>
  <h2 class="mb-4">📋 Liste des Micro-Finances</h2>
  <?php }else{ ?>
      <h2 class="mb-4">📋 Enregistrement de <?php echo $_SESSION['role']; ?></h2>
  <?php } ?>

  <form method="GET" class="d-flex mb-3">
    <?php
        if ($_SESSION['role']=='admin') { ?>
          <input type="text" name="search" class="form-control me-2 search-bar" placeholder="🔎 Rechercher par nom..." value="<?= htmlspecialchars($search) ?>">
          <button type="submit" class="btn btn-primary">Rechercher</button>
          <a href="ajouter_microfinance.php" class="btn btn-success ms-2"><i class="bi bi-plus-circle"></i> Ajouter</a>
          <a class="btn btn-secondary ms-2" href="imprimermicrofinance.php"><i class="bi bi-printer"></i> Imprimer</a>
       <?php }
    ?>
    
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Nom</th>
          <th>Responsable</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Adresse</th>
          <th>Province</th>
          <th>Secteur</th>
          <th>Statut</th>
          <th>Date création</th>
          <?php
        if ($_SESSION['role']=='admin') { ?>
          <th>Actions</th>
         <?php } ?>
        </tr>
      </thead>
      <tbody>
        <?php if (count($microFinances) > 0): ?>
          <?php foreach ($microFinances as $i => $mf): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= htmlspecialchars($mf['nom']) ?></td>
              <td><?= htmlspecialchars($mf['responsable']) ?></td>
              <td><?= htmlspecialchars($mf['email']) ?></td>
              <td><?= htmlspecialchars($mf['telephone']) ?></td>
              <td><?= htmlspecialchars($mf['adresse']) ?></td>
              <td><?= htmlspecialchars($mf['province']) ?></td>
              <td><?= htmlspecialchars($mf['secteur']) ?></td>
              <td><span class="badge bg-<?= $mf['statut'] == 'active' ? 'success' : ($mf['statut'] == 'inactif' ? 'secondary' : 'danger') ?>">
                <?= ucfirst($mf['statut']) ?>
              </span></td>
              <td><?= htmlspecialchars($mf['date_creation']) ?></td>
              <?php
                  if($_SESSION['role']=='admin') { ?>
              
              <td><a href="ajouter_microfinance.php?id=<?= htmlspecialchars($mf['id']) ?>" class="btn btn-success"  ><i class="bi bi-pencil"></i></a><a onclick="return confirm('Etes-vous sûr????')" class="btn btn-danger" href="../../controllers/supprimermicrofinance.php?id=<?php echo htmlspecialchars($mf['id']);  ?>"><i class="bi bi-trash"></i></a></td>
              <?php } ?>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="10" class="text-center">Aucune micro-finance trouvée.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

</body>
</html>

<?php
session_start();
require_once '../../model/connexion.php'; // ta connexion PDO ici


      // Recherche
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sql = "SELECT * FROM mariage WHERE email_user LIKE :search ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['search' => '%' . $search . '%']);
    $membres = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Liste des Actualités</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body { background-color: #f4f6f9; font-family: 'Arial', sans-serif; }
    .content { margin-left: 250px; padding: 20px; }
    .search-bar { max-width: 300px; }
    .table th, .table td { font-size: 14px; vertical-align: middle; }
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
    .navbar {
      margin-left: 250px;
    }
    .card {
      border-radius: 10px;
    }
  </style>
</head>
<body>

<?php include 'menu.php'; ?>

<hr class="my-4" />

<div class="content">
  <h2 class="mb-4">📰 Liste des Demande de Mariage</h2>

  <form method="GET" class="d-flex mb-3">
    <input type="text" name="search" class="form-control me-2 search-bar" placeholder="🔎 Rechercher par email..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary">Rechercher</button>
  </form>
  <div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Nom Complet de la Marié</th>
          <th>Nom complet du Mari</th>
          <th>Detail</th>
          <th>Email</th>
          <th>Adresse de la Mariée</th>
          <th>Adresse du Mari</th>
          <th>Date de Création</th>
          <th>Actions</th>
        </tr>
      </thead>
   <tbody>
  <?php if (count($membres) > 0): ?>
    <?php foreach ($membres as $i => $actu): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($actu['nommarie']) ?></td>
        <td><?= htmlspecialchars($actu['nommari'])?></td>
        <td><?= htmlspecialchars($actu['resume'])?></td>
        <td><a target="_blank" href="mailto:<?= $actu['email_user']; ?>"><?= $actu['email_user']; ?></a></td>
        <td><?= htmlspecialchars($actu['adresse_marie']) ?></td>
        <td><?= htmlspecialchars($actu['adresse_mari']) ?></td>
        <td><?= htmlspecialchars($actu['dates']) ?></td>
        <td>
          <a onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce mariage ?')" 
             href="../../controllers/supprimermariage-vous.php?id=<?= htmlspecialchars($actu['id']) ?>" 
             class="btn btn-danger">
            <i class="bi bi-trash"></i>
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  <?php else: ?>
    <tr>
      <td colspan="8" class="text-center">Aucun Membre trouvé.</td>
    </tr>
  <?php endif; ?>
</tbody>


    </table>
  </div>
</div>

</body>
</html>

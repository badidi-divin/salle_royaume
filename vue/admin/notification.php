<?php

require_once '../../model/connexion.php'; // ta connexion PDO ici


      // Recherche
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $sql = "SELECT * FROM actualites WHERE titre LIKE :search ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['search' => '%' . $search . '%']);
    $actualites = $stmt->fetchAll();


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
  <h2 class="mb-4">📰 Liste des actualités</h2>

  <form method="GET" class="d-flex mb-3">
    <input type="text" name="search" class="form-control me-2 search-bar" placeholder="🔎 Rechercher par titre..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn btn-primary">Rechercher</button>
    <a href="ajouter_actualite.php" class="btn btn-success ms-2">
      <i class="bi bi-plus-circle"></i> Ajouter
    </a>
    <a class="btn btn-secondary ms-2" href="imprimeractualite.php">
      <i class="bi bi-printer"></i> Imprimer
    </a>
  </form>

  <div class="table-responsive">
    <table class="table table-bordered table-hover bg-white">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Titre</th>
          <th>Contenu</th>
          <th>Type_d_actualités</th>
          <th>Images</th>
          <th>Date de publication</th>
          <th>Actions</th>
        </tr>
      </thead>
   <tbody>
  <?php if (count($actualites) > 0): ?>
    <?php foreach ($actualites as $i => $actu): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($actu['titre']) ?></td>
        <td><?= substr($actu['description'], 0, 100) ?>...</td>
        <td><?= htmlspecialchars($actu['type_actualites']) ?></td>
        <td>
          <?php 
            // Supposons que les images sont stockées séparées par des virgules
            $images = explode(',', $actu['image']); 
            foreach ($images as $img): 
              $img = trim($img); // nettoyer les espaces
              if ($img): ?>
                <a href="<?= htmlspecialchars($img) ?>" target="_blank" style="margin-right:5px;">
                  <img src="<?= htmlspecialchars($img) ?>" alt="Image" width="50" height="80" style="object-fit:cover; border:1px solid #ccc;"/>
                </a>
          <?php 
              endif;
            endforeach; 
          ?>
        </td>
      
        <td><?= htmlspecialchars($actu['created_at']) ?></td>
        <td>
          <a href="ajouter_actualite.php?id=<?= htmlspecialchars($actu['id']) ?>" class="btn btn-success">
            <i class="bi bi-pencil"></i>
          </a>
          <a onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette actualité ?')" 
             href="../../controllers/supprimeractualite.php?id=<?= htmlspecialchars($actu['id']) ?>" 
             class="btn btn-danger">
            <i class="bi bi-trash"></i>
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  <?php else: ?>
    <tr>
      <td colspan="8" class="text-center">Aucune actualité trouvée.</td>
    </tr>
  <?php endif; ?>
</tbody>


    </table>
  </div>
</div>

</body>
</html>

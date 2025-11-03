<?php

require_once '../../model/connexion.php';



    $sql = "SELECT * FROM admin ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $utilisateurs = $stmt->fetchAll();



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
  <h2 class="mb-4">📰 Liste des Utilisateurs</h2>

  <form method="GET" class="d-flex mb-3">
    <?php 
        if ($_SESSION['role']=='admin') { ?>
           <a href="ajouter_inscription.php" class="btn btn-success ms-2">
      <i class="bi bi-plus-circle"></i> Ajouter
    </a>
    <a class="btn btn-secondary ms-2" href="imprimerutilisateur.php">
      <i class="bi bi-printer"></i> Imprimer
    </a>
        <?php }
    ?>
   
  </form>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Email</th>
                <th>Nom Complet</th>
                <th>Rôle</th>
                <th>Date d'Inscription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($utilisateurs as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['id']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['nomcomplet']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
                <td><?= htmlspecialchars($u['dates']) ?></td>
                <td>
                    <a href="modifier_utilisateur.php?id=<?= $u['id'] ?>" class="btn btn-primary btn-sm">Modifier</a>
                    
                    <?php 

                        if ($_SESSION['role']=='admin') { ?>
                          <a onclick="return confirm('Supprimer cet utilisateur ?')" href="../../controllers/supprimer_utilisateur.php?id=<?= $u['id'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
                       <?php  }
                    ?>
                    
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

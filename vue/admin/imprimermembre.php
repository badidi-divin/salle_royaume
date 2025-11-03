<?php
session_start();
require_once '../../model/connexion.php';

$sql = "SELECT * FROM utilisateurs ORDER BY id DESC";
$stmt = $pdo->query($sql);
$membres = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Liste des Utilisateurs</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background-color: #f4f6f9;
      font-family: 'Arial', sans-serif;
    }
    .content {
      margin: 0 auto;
      padding: 20px;
      max-width: 900px;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    .table {
      background-color: white;
    }
    @media print {
      body {
        background: white;
      }
      .content {
        margin: 0 auto;
      }
      .no-print {
        display: none;
      }
    }
  </style>
  <script>
    window.onload = function() {
      window.print();
    };
  </script>
</head>
<body>
<div class="content">
  <h2>📰 Liste des Membres</h2>
  <table class="table table-bordered table-hover bg-white">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Nom</th>
          <th>Email</th>
          <th>Mot_de_passe</th>
          <th>Date de Création</th>
         
        </tr>
      </thead>
   <tbody>
  <?php if (count($membres) > 0): ?>
    <?php foreach ($membres as $i => $actu): ?>
      <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($actu['nom']) ?></td>
        <td><?= htmlspecialchars($actu['email'])?></td>
        <td><?= htmlspecialchars($actu['mot_de_passe']) ?></td>
        <td><?= htmlspecialchars($actu['date_creation']) ?></td>
      
      
         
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
</body>
</html>

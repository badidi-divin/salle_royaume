<?php
session_start();
require_once '../../model/connexion.php';

$sql = "SELECT * FROM admin ORDER BY id DESC";
$stmt = $pdo->query($sql);
$utilisateurs = $stmt->fetchAll();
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
  <h2>📰 Liste des Utilisateurs</h2>
  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Email</th>
        <th>Nom Complet</th>
        <th>Rôle</th>
        <th>Date d'Inscription</th>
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
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>

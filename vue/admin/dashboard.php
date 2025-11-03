<?php

require_once '../../model/connexion.php';
  $aujourdhui = date('Y-m-d');

    $total_utilisateurs = $pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn();
    $total_inscriptions = $pdo->query("SELECT COUNT(*) FROM inscriptions_microfinance")->fetchColumn();
    $total_actualites = $pdo->query("SELECT COUNT(*) FROM actualites")->fetchColumn();
    $total_microfinances = $pdo->query("SELECT COUNT(*) FROM micro_finances")->fetchColumn();

    $inscriptions_aujourdhui = $pdo->query("SELECT COUNT(*) FROM inscriptions_microfinance WHERE DATE(date_inscription) = '$aujourdhui'")->fetchColumn();
    $actualites_aujourdhui = $pdo->query("SELECT COUNT(*) FROM actualites WHERE DATE(created_at) = '$aujourdhui'")->fetchColumn();

    $dernières_inscriptions = $pdo->query("
        SELECT i.nom, m.nom AS micro 
        FROM inscriptions_microfinance i 
        JOIN micro_finances m ON i.microfinance_id = m.nom 
        ORDER BY i.date_inscription DESC 
        LIMIT 3
    ")->fetchAll();

    $dernières_actualites = $pdo->query("SELECT titre FROM actualites ORDER BY created_at DESC LIMIT 3")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Administrateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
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
  <!-- Barre supérieure -->
  <!-- Navbar simplifiée et moderne -->
<nav class="navbar navbar-expand-lg navbar-dark bg-gradient shadow-sm px-4" style="background: linear-gradient(90deg, #0d6efd, #6f42c1);">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1" style="color:black">Bienvenue 👋 <?= $_SESSION['nomcomplet']; ?> (<?= $_SESSION['role']; ?>)</span>
  </div>
</nav>

<!-- Contenu principal -->
<div class="content mt-4" style="margin-left: 240px;"> <!-- décalage pour sidebar si utilisée -->
  <div class="container-fluid">

    <h2 class="mb-4 text-primary fw-bold">Tableau de bord</h2>

    <!-- 🔹 Cartes statistiques -->
    <div class="row g-4 mb-4">
      <div class="col-md-4">
        <div class="card text-white shadow-sm border-0" style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <h5 class="card-title"><i class="bi bi-people-fill"></i> Utilisateurs</h5>
              <p class="fs-3 fw-bold"><?= $total_utilisateurs ?></p>
            </div>
            <i class="bi bi-people fs-1 opacity-25"></i>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card text-white shadow-sm border-0" style="background: linear-gradient(135deg, #fd7e14, #ffc107);">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <h5 class="card-title"><i class="bi bi-bell-fill"></i> Actualités</h5>
              <p class="fs-3 fw-bold"><?= $total_actualites ?> <small class="fs-6">(<?= $actualites_aujourdhui ?> aujourd'hui)</small></p>
            </div>
            <i class="bi bi-bell fs-1 opacity-25"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- 🔹 Actualités récentes -->
    <h4 class="mb-3 text-secondary">Actualités récentes</h4>
    <div class="row g-3">
      <?php foreach ($dernières_actualites as $a): ?>
        <div class="col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <h5 class="card-title fw-bold"><?= htmlspecialchars($a['titre']) ?></h5>
              <p class="card-text text-truncate" style="max-height: 3.5em; overflow:hidden;"><?= htmlspecialchars($a['description'] ?? '') ?></p>
              <small class="text-muted"><i class="bi bi-calendar-event"></i> <?= date('d/m/Y', strtotime($a['date_pub'])) ?></small>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</div>

<!-- JS Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<style>
/* Effets et transitions */
.card:hover {
  transform: translateY(-5px);
  transition: all 0.3s ease-in-out;
}
</style>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

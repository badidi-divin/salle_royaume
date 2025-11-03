<?php
// Connexion à la base
$host = 'localhost';
$db = 'odie';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connexion échouée : " . $conn->connect_error);

// Récupérer les événements
$sql = "SELECT * FROM calendrier ORDER BY dates ASC";
$res = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Programme - Salle du Royaume</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background-color: #f9f9f9;
        padding-top: 70px;
    }
    nav.navbar { z-index: 1050; }
    .event-list {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }
    .event-item {
        background: #fff;
        border-left: 5px solid #0d6efd;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .event-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .event-title { font-weight: 700; font-size: 1.2rem; }
    .event-date { color: #0d6efd; font-weight: 600; margin-bottom: 10px; }
    .event-desc { color: #555; }
    header.page-header {
        background: #0d6efd;
        color: #fff;
        padding: 50px 20px;
        text-align: center;
        border-radius: 12px;
        margin-bottom: 40px;
    }
</style>
</head>
<body>
<?php
session_start();
$activePage = basename($_SERVER['PHP_SELF']);
?>

<!-- MENU -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow">
  <div class="container">
    <a class="navbar-brand" href="accueil.php">Salle du Royaume</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link <?= ($activePage=='accueil.php')?'active':'' ?>" href="accueil.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link <?= ($activePage=='calendrier-litturgique.php')?'active':'' ?>" href="calendrier-litturgique.php">Programme</a></li>
        <li class="nav-item"><a class="nav-link <?= ($activePage=='inscription.php')?'active':'' ?>" href="inscription.php">S'inscrire</a></li>
       
      </ul>
    </div>
  </div>
</nav>

<!-- HEADER -->
<header class="page-header">
    <h1><i class="fa-solid fa-calendar-days"></i> Programme de la Salle du Royaume</h1>
    <p>Consultez tous les événements et célébrations à venir.</p>
</header>

<!-- LISTE DES ÉVÉNEMENTS -->
<div class="event-list">
    <?php if ($res && $res->num_rows > 0): ?>
        <?php while ($row = $res->fetch_assoc()): ?>
            <div class="event-item">
                <div class="event-title"><i class="fa-solid fa-church text-danger"></i> <?= $row['titre']; ?></div>
                <div class="event-date"><i class="fa fa-calendar"></i> <?= date("d F Y à H:i", strtotime($row['dates'])) ?></div>
                <div class="event-desc"><?= nl2br($row['detail']) ?></div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info text-center">
            <i class="fa fa-info-circle"></i> Aucun programme trouvé.
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - Salle du Royaume</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f4f6f9;
      font-family: Arial, sans-serif;
    }
    nav.fixed-top {
      z-index: 1050;
    }
    .register-card {
      max-width: 450px;
      margin: 120px auto 50px auto; /* Compense le menu fixed */
      padding: 30px;
      border-radius: 15px;
      background: #fff;
      box-shadow: 0 8px 16px rgba(0,0,0,0.2);
      transition: transform 0.3s;
    }
    .register-card:hover {
      transform: translateY(-5px);
    }
    .register-card h3 {
      text-align: center;
      margin-bottom: 20px;
    }
    .btn-register {
      width: 100%;
    }
    footer {
      background: #343a40;
      color: #fff;
      text-align: center;
      padding: 20px 0;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<?php
session_start();
$activePage = basename($_SERVER['PHP_SELF']);
?>

<!-- MENU FIXE -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow">
  <div class="container">
    <a class="navbar-brand" href="accueil.php">Salle du Royaume</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link <?= ($activePage=='accueil.php')?'active':'' ?>" href="accueil.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link <?= ($activePage=='calendrier-litturgique.php')?'active':'' ?>" href="calendrier-litturgique.php">Calendrier</a></li>
        <?php if (!isset($_SESSION['email'])) { ?>
          <li class="nav-item"><a class="nav-link <?= ($activePage=='se-connecter.php')?'active':'' ?>" href="se-connecter.php">Se connecter</a></li>
        <?php } else { ?>
          <li class="nav-item"><a class="nav-link" href="rendez-vous.php">Rendez-vous</a></li>
          <li class="nav-item"><a class="nav-link" href="creation-bon-mariage.php">Mariage</a></li>
          <li class="nav-item"><a class="nav-link" href="logout-user.php" onclick="return confirm('Voulez-vous vous déconnecter ?')">Bienvenue [ <?= $_SESSION['nom']; ?> ]</a></li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>

<!-- FORMULAIRE D'INSCRIPTION -->
<div class="register-card">
  <h3>Créer un compte</h3>

  <form id="registerForm" action="../controllers/register.php" method="POST">
    <div class="mb-3">
      <label for="nom" class="form-label">Nom complet</label>
      <input type="text" name="nom" id="nom" class="form-control" placeholder="Votre nom" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Adresse email</label>
      <input type="email" name="email" id="email" class="form-control" placeholder="exemple@mail.com" required>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Mot de passe</label>
      <input type="password" name="password" id="password" class="form-control" placeholder="********" required>
    </div>
    <div class="mb-3">
      <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
      <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="********" required>
    </div>

    <button type="submit" class="btn btn-success btn-register">S'inscrire</button>
    <p class="text-center mt-3">
      Déjà inscrit ? <a href="se-connecter.php">Se connecter</a>
    </p>
    <div id="errorMsg" class="text-danger mt-2 text-center"></div>
  </form>
</div>

<!-- FOOTER -->
<footer>
  &copy; 2025 Salle du Royaume - Tous droits réservés
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Vérification côté client
  document.getElementById("registerForm").addEventListener("submit", function(e) {
    let password = document.getElementById("password").value.trim();
    let confirm = document.getElementById("confirm_password").value.trim();
    let errorMsg = document.getElementById("errorMsg");

    if (password !== confirm) {
      e.preventDefault();
      errorMsg.textContent = "Les mots de passe ne correspondent pas.";
    }
  });
</script>

</body>
</html>

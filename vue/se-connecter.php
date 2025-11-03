<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - Salle du Royaume</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
      font-family: Arial, sans-serif;
    }
    nav.fixed-top {
      z-index: 1050;
    }
    .card-login {
      max-width: 400px;
      margin: 120px auto 50px auto; /* Compense le menu fixed */
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      background-color: #fff;
    }
    .btn-login {
      width: 100%;
    }
  </style>
</head>
<body>

<?php 
  session_start();
  $activePage = basename($_SERVER['PHP_SELF']); 
?>

<!-- MENU FIXE -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <a class="navbar-brand" href="accueil.php">Salle du Royaume</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?= ($activePage=='accueil.php')?'active':'' ?>" href="accueil.php">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($activePage=='calendrier-litturgique.php')?'active':'' ?>" href="calendrier-litturgique.php">Calendrier</a>
        </li>
        <?php if (!isset($_SESSION['email'])) { ?>
          <li class="nav-item">
            <a class="nav-link <?= ($activePage=='se-connecter.php')?'active':'' ?>" href="se-connecter.php">Se connecter</a>
          </li>
        <?php } else { ?>
          <li class="nav-item">
            <a class="nav-link" href="rendez-vous.php">Rendez-vous</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="creation-bon-mariage.php">Mariage</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout-user.php" onclick="return confirm('Voulez-vous vous déconnecter ?')">
              Bienvenue [ <?= $_SESSION['nom']; ?> ]
            </a>
          </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>

<!-- FORMULAIRE DE CONNEXION -->
<div class="card card-login">
  <h3 class="text-center mb-4">Se Connecter</h3>
  <form method="post" action="../controllers/login.php">
    <div class="mb-3">
      <label for="email" class="form-label">Adresse e-mail</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" class="form-control" id="email" name="email" required placeholder="Entrez votre e-mail">
      </div>
    </div>

    <div class="mb-3">
      <label for="motdepasse" class="form-label">Mot de passe</label>
      <div class="input-group">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" class="form-control" id="motdepasse" name="motdepasse" required placeholder="Entrez votre mot de passe">
      </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="form-check">
        <input class="form-check-input" type="checkbox" id="souvenir" name="souvenir">
        <label class="form-check-label" for="souvenir">Se souvenir de moi</label>
      </div>
      <a href="inscription.php">Créer un compte ?</a>
    </div>

    <button type="submit" class="btn btn-primary btn-login">Se Connecter</button>
  </form>
</div>

<!-- FOOTER -->
<footer class="text-center py-4 mt-5 bg-dark text-white">
  &copy; 2025 Salle du Royaume - Tous droits réservés
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

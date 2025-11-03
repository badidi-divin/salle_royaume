<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Micro-Finances RDC</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Ajout des icônes Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      padding-top: 70px;
      font-family: 'Arial', sans-serif;
    }
    .hero-section {
      background: url('../ressources/img/a.jpg') center/cover no-repeat;
      padding: 80px 0;
      color: white;
      text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
    }
    .hero-section h1 {
      font-size: 2.5rem;
      margin-bottom: 20px;
    }
    .hero-section p {
      font-size: 1.25rem;
    }
    .container {
      max-width: 900px;
    }
    .form-label {
      font-weight: 600;
    }
    .form-control {
      border-radius: 5px;
      margin-bottom: 15px;
    }
    .tab-content .tab-pane {
      padding: 20px;
      border: 1px solid #ddd;
      border-radius: 5px;
      background-color: #f9f9f9;
    }
    .btn-primary, .btn-secondary, .btn-success {
      border-radius: 5px;
    }
    .btn-primary {
      background-color: #007bff;
      border-color: #007bff;
    }
    .btn-secondary {
      background-color: #6c757d;
      border-color: #6c757d;
    }
    .btn-success {
      background-color: #28a745;
      border-color: #28a745;
    }
    footer {
      background: #343a40;
      color: white;
      padding: 20px 0;
      text-align: center;
      margin-top: 50px;
    }
    footer p {
      margin: 0;
    }
    .btn-group {
      width: 100%;
      display: flex;
      justify-content: space-between;
    }
  </style>
</head>
<body>
  <?php
    $activePage = "login"; // Pour accueil.php
  ?>

  <!-- MENU DE NAVIGATION -->
  <?php include 'menu.php'; ?>

  <!-- SECTION D'ACCUEIL -->


  <div class="container my-5">
  <h2 class="mb-4 text-center">SE CONNECTER</h2>
  <form id="formConnexion" method="post" action="../controllers/login.php">
    <div class="card p-4 shadow-lg">
      <div class="tab-content">
        <!-- Étape 1 -->
        <div class="tab-pane fade show active" id="etape1">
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

          <div class="d-flex justify-content-between mb-3">
            <!-- Se souvenir de moi -->
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="souvenir" name="souvenir">
              <label class="form-check-label" for="souvenir">Se souvenir de moi</label>
            </div>

            <!-- Mot de passe oublié -->
            <a href="mot_de_passe_oublie.php" class="text-decoration-none">Mot de passe oublié ?</a>
          </div>

          <div class="mb-3 text-center">
            <button type="submit" class="btn btn-success">Se Connecter</button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<!-- Ajout des icônes Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <!-- PIED DE PAGE -->
  <footer class="mt-5">
    <div class="container">
      <p>&copy; 2025 Micro-Finances RDC - Tous droits réservés</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

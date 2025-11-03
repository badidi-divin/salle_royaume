<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title></title>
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
  <h2 class="mb-4 text-center">SOUMETTRES UNE DEMANDE DE MARIAGE</h2>
  <p align="center" style="color:red;">Après avoir soumis votre demande patientez dans le 24h dans votre boite mail, nous allons vous donner la suite.</p>
  <form id="formConnexion" method="post" action="../controllers/mariage.php">
    <div class="card p-4 shadow-lg">
      <div class="tab-content">
        <!-- Étape 1 -->
        <div class="tab-pane fade show active" id="etape1">
          <div class="mb-3">
            <label for="email" class="form-label">Nom Complet de la marié</label>
            <div class="input-group">
             
              <input type="text" class="form-control"  name="nomfemme" required placeholder="Entrez le Nom complet de la mariée">
            </div>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Nom Complet du mari</label>
            <div class="input-group">
             
              <input type="text" class="form-control"  name="nomhomme" required placeholder="Entrez le nom complet du mari">
            </div>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Adresse Complète de la mariée</label>
            <div class="input-group">
              <input type="text" class="form-control"  name="adresse_marie" required placeholder="Entrez l'adresse complète de la mariée">
            </div>
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Adresse Complète du mari</label>
            <div class="input-group">
              <input type="text" class="form-control"  name="adresse_mari" required placeholder="Entrez l'adresse complète du mari">
            </div>
          </div>
          <div class="mb-3">
            <label for="motdepasse" class="form-label">Resumé votre demande</label>
            <div class="input-group">
              <textarea  class="form-control"  name="detail" cols="30" required></textarea>
            </div>
          </div>
          <div class="mb-3 text-center">
            <button type="submit" class="btn btn-success">Soumettre la demande</button>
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
     
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

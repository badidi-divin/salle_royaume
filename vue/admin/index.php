<?php

  session_start();
  require_once '../../model/connexion.php'; // fichier contenant la connexion PDO
  
  if (isset($_POST['save'])) {
      $email=htmlspecialchars($_POST['email']);
      $mdp=md5($_POST['mdp']);
  
      $requete="SELECT * FROM admin WHERE email='$email' AND mdp='$mdp'";
      $req=$pdo->query($requete);
  
      $userexist=$req->rowcount();
  
      if ($userexist==1) {
          $usersession=$req->fetch();
          $_SESSION['email']=$usersession['email'];
          $_SESSION['nomcomplet']=$usersession['nomcomplet'];
          $_SESSION['role']=$usersession['role'];
          header("Location:dashboard.php");
      }else{
          ?>
          <script>
              alert("Identifiants incorrects!!!!!!")
             
          </script>
  <?php
      }
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - Salle du Royaume</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<style>
  body, html {
      height: 100%;
      font-family: 'Segoe UI', sans-serif;
      background: #f5f6fa;
  }
  .login-wrapper {
      display: flex;
      height: 100%;
  }
  .login-left {
      flex: 1;
      background: url('../../ressources/img/a.jpeg') center/cover no-repeat;
      display: none;
  }
  @media(min-width: 768px) {
      .login-left { display: block; }
  }
  .login-right {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
  }
  .login-card {
      width: 100%;
      max-width: 400px;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.15);
  }
  .login-card h3 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: 700;
      color: #0d6efd;
  }
  .form-control {
      border-radius: 6px;
      border: 1px solid #ced4da;
  }
  .input-group-text {
      background-color: #eaf1f8;
      border: none;
  }
  .btn-login {
      background-color: #0d6efd;
      border: none;
      width: 100%;
      border-radius: 6px;
      font-weight: 600;
  }
  .btn-login:hover {
      background-color: #0b5ed7;
  }
  .forgot-link {
      font-size: 0.85rem;
      float: right;
  }
  .footer {
      text-align: center;
      font-size: 0.85rem;
      color: #666;
      margin-top: 20px;
  }
  .alert {
      font-size: 0.85rem;
  }
</style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-left"></div>
    <div class="login-right">
        <div class="login-card">
            <h3>Salle du Royaume</h3>
            <p class="text-center text-muted mb-4">Connexion Utilisateur</p>

            <!-- Message d'erreur -->
            <?php
              if (isset($_GET['error'])) {
                  $error_msg = htmlspecialchars($_GET['error']);
                  echo "<div class='alert alert-danger'>$error_msg</div>";
              }
            ?>

            <form method="post" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" placeholder="ex: user@domaine.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="motdepasse" class="form-label">Mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="motdepasse" name="mdp" placeholder="********" required>
                    </div>
                </div>

                <div class="mb-3">
                    <a href="https://wa.me/243833934247" class="forgot-link" target="_blank">Mot de passe oublié ?</a>
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-login" name="save">Se connecter</button>
                </div>

              
            </form>

            <div class="footer">
                &copy; 2025 Salle du Royaume - Tous droits réservés
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

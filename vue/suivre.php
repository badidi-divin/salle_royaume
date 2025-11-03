<?php
session_start();
include '../model/connexion.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et sécurisation des données
    $nom = trim($_POST['nom'] ?? '');
    $postnom = trim($_POST['postnom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $date_inscription = $_POST['date_inscription'] ?? '';

    // Requête de recherche
    $stmt = $pdo->prepare("SELECT statut_validation, id FROM inscriptions_microfinance 
                           WHERE nom = ? AND postnom = ? AND prenom = ? AND DATE(date_inscription) = ?");
    $stmt->execute([$nom, $postnom, $prenom, $date_inscription]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result) {
        if ($result['statut_validation'] === 'Validé') {
            $message = "✅ Votre demande a été validée. Passer confirmer votre inscription dans votre micro-finance. <strong>{$result['code_utilisateur']}</strong>";
        } elseif ($result['statut_validation'] === 'En attente') {
            $message = "⏳ Votre demande est encore en cours de traitement.";
        } else {
            $message = "ℹ️ Statut inconnu : {$result['statut_validation']}";
        }
    } else {
        $message = "❌ Aucune demande trouvée pour ces informations.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Suivre la demande</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php $activePage = "suivre"; ?>
<?php include 'menu.php'; ?>

<div class="container mt-5">
  <h2 class="text-center">Suivre votre demande d'inscription</h2>
  <p class="text-center">Veuillez remplir les informations suivantes pour vérifier l'état de votre inscription :</p>

  <?php if (!empty($message)): ?>
    <div class="alert alert-info text-center">
      <?= $message ?>
    </div>
  <?php endif; ?>

  <form method="POST" class="row g-3">
    <div class="col-md-4">
      <label for="nom" class="form-label">Nom</label>
      <input type="text" class="form-control" name="nom" required>
    </div>
    <div class="col-md-4">
      <label for="postnom" class="form-label">Postnom</label>
      <input type="text" class="form-control" name="postnom" required>
    </div>
    <div class="col-md-4">
      <label for="prenom" class="form-label">Prénom</label>
      <input type="text" class="form-control" name="prenom" required>
    </div>
    <div class="col-md-4">
      <label for="date_inscription" class="form-label">Date d'inscription</label>
      <input type="date" class="form-control" name="date_inscription" required>
    </div>
    <div class="col-12 text-end">
      <button type="submit" class="btn btn-primary">Vérifier</button>
    </div>
  </form>
</div>
</body>
</html>

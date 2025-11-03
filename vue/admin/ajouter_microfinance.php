<?php
session_start();
require_once '../../model/connexion.php';

$message = "";

// Vérification de la présence de l'id pour l'édition
$microfinance = null;
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM micro_finances WHERE id = ?");
    $stmt->execute([$id]);
    $microfinance = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$microfinance) {
        $message = "❌ Micro-finance introuvable.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $responsable = $_POST['responsable'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $adresse = $_POST['adresse'];
    $province = $_POST['province'];
    $secteur = $_POST['secteur'];
    $statut = $_POST['statut'];
    $date_creation = date('Y-m-d');
    $logo = null;

    // Traitement du logo
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['logo']['tmp_name'];
        $fileName = basename($_FILES['logo']['name']);
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png'];

        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = uniqid('logo_', true) . '.' . $fileExtension;
            $uploadDir = '../../uploads/logos/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $logo = $newFileName;
            } else {
                $message = "❌ Erreur lors de l'envoi du logo.";
            }
        } else {
            $message = "❌ Type de fichier non autorisé (jpg, jpeg, png).";
        }
    }

    if (!$message) {
        // Si on a un ID, c'est une mise à jour
        if ($microfinance) {
            // Mise à jour
            $sql = "UPDATE micro_finances SET nom = ?, responsable = ?, email = ?, telephone = ?, adresse = ?, province = ?, secteur = ?, statut = ?, logo = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $responsable, $email, $telephone, $adresse, $province, $secteur, $statut, $logo, $id]);
            $message = "✅ Micro-finance mise à jour avec succès.";
        } else {
            // Ajout
            $sql = "INSERT INTO micro_finances (nom, responsable, email, telephone, adresse, province, secteur, statut, date_creation, logo)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            if ($stmt->execute([$nom, $responsable, $email, $telephone, $adresse, $province, $secteur, $statut, $date_creation, $logo])) {
                header("Location: microfinance.php?success=1");
                exit();
            } else {
                $message = "❌ Une erreur est survenue lors de l'enregistrement.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?= isset($microfinance) ? "Modifier" : "Ajouter" ?> une Micro-Finance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f6f9;
    }
    .card {
      max-width: 900px;
      margin: 40px auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .card-header {
      background-color: #007bff;
      color: #fff;
      font-size: 18px;
    }
  </style>
</head>
<body>

<div class="card">
  <div class="card-header">
    <?= isset($microfinance) ? "✏ Modifier" : "➕ Ajouter" ?> une Micro-Finance
  </div>
  <div class="card-body">
    <?php if ($message): ?>
      <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Nom *</label>
        <input type="text" name="nom" class="form-control" value="<?= $microfinance['nom'] ?? '' ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Responsable *</label>
        <input type="text" name="responsable" class="form-control" value="<?= $microfinance['responsable'] ?? '' ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= $microfinance['email'] ?? '' ?>">
      </div>

      <div class="col-md-6">
        <label class="form-label">Téléphone *</label>
        <input type="text" name="telephone" class="form-control" value="<?= $microfinance['telephone'] ?? '' ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Adresse *</label>
        <input type="text" name="adresse" class="form-control" value="<?= $microfinance['adresse'] ?? '' ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Province *</label>
        <input type="text" name="province" class="form-control" value="<?= $microfinance['province'] ?? '' ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Secteur d’activité *</label>
        <input type="text" name="secteur" class="form-control" value="<?= $microfinance['secteur'] ?? '' ?>" required>
      </div>

      <div class="col-md-6">
        <label class="form-label">Statut *</label>
        <select name="statut" class="form-select" required>
          <option value="active" <?= isset($microfinance) && $microfinance['statut'] == 'active' ? 'selected' : '' ?>>Active</option>
          <option value="inactif" <?= isset($microfinance) && $microfinance['statut'] == 'inactif' ? 'selected' : '' ?>>Inactif</option>
          <option value="suspendu" <?= isset($microfinance) && $microfinance['statut'] == 'suspendu' ? 'selected' : '' ?>>Suspendu</option>
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Logo</label>
        <input type="file" name="logo" class="form-control" accept="image/*">
        <?php if (isset($microfinance['logo'])): ?>
          <div class="mt-2">
            <img src="../../uploads/logos/<?= $microfinance['logo'] ?>" alt="Logo" width="100" height="100">
          </div>
        <?php endif; ?>
      </div>

      <div class="col-12">
        <button type="submit" class="btn btn-success"><?= isset($microfinance) ? "✅ Mettre à jour" : "✅ Ajouter" ?></button>
        <a href="microfinance.php" class="btn btn-secondary">⬅ Retour</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>

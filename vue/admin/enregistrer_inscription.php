<?php
include '../../model/connexion.php';
session_start();

$modif = false;
$donnees = [];

// Si on est en mode modification
if (isset($_GET['id2'])) {
    $modif = true;
    $id = $_GET['id2'];
    $stmt = $pdo->prepare("SELECT * FROM inscriptions_microfinance WHERE id = ?");
    $stmt->execute([$id]);
    $donnees = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (isset($_POST['envoie'])) {
    // Récupération des données du formulaire
    $nom = $_POST['nom'];
    $postnom = $_POST['postnom'];
    $prenom = $_POST['prenom'];
    $sexe = $_POST['sexe'];
    $etat_civil = $_POST['etat_civil'];
    $nationalite = $_POST['nationalite'];
    $type_identite = $_POST['type_identite'];
    $numero_identite = $_POST['numero_identite'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $profession = $_POST['profession'];
    $revenu_mensuel = $_POST['revenu_mensuel'];
    $statut_validation = $_POST['statut_validation'];
    if ($_SESSION['role']=="admin") {
      $microfinance = $_POST['microfinance'];
    }else{
      $microfinance = $_SESSION['role'];
    }
    

    if ($modif) {
        // Mise à jour
        $update = $pdo->prepare("UPDATE inscriptions_microfinance SET nom=?, postnom=?, prenom=?, sexe=?, etat_civil=?, nationalite=?, type_identite=?, numero_identite=?, adresse=?, telephone=?, email=?, profession=?, revenu_mensuel=?, statut_validation=?, microfinance_id=? WHERE id=?");
        $success = $update->execute([
            $nom, $postnom, $prenom, $sexe, $etat_civil, $nationalite, $type_identite,
            $numero_identite, $adresse, $telephone, $email, $profession,
            $revenu_mensuel, $statut_validation, $microfinance, $id
        ]);
        echo "<script>alert('Mise à jour effectuée avec succès !');</script>";
    } else {
        // Vérification redondance
        $verif = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_microfinance WHERE nom=? AND postnom=? AND prenom=?");
        $verif->execute([$nom, $postnom, $prenom]);
        if ($verif->fetchColumn() > 0) {
            echo "<script>alert('Cette personne est déjà enregistrée !');</script>";
        } else {
            // Insertion
            $insert = $pdo->prepare("INSERT INTO inscriptions_microfinance 
                (nom, postnom, prenom, sexe, etat_civil, nationalite, type_identite, numero_identite, adresse, telephone, email, profession, revenu_mensuel, statut_validation, microfinance_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $insert->execute([
                $nom, $postnom, $prenom, $sexe, $etat_civil, $nationalite, $type_identite,
                $numero_identite, $adresse, $telephone, $email, $profession,
                $revenu_mensuel, $statut_validation, $microfinance
            ]);
            echo "<script>alert('Enregistrement effectué avec succès !');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Formulaire d'enregistrement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-lg">
      <div class="card-header bg-primary text-white text-center">
        <h3 class="mb-0"><?php echo isset($_GET['id2']) ? "Modification de l'inscription" : "Formulaire d'enregistrement"; ?></h3>
      </div>
      <div class="card-body">
        <form action="" method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nom</label>
              <input type="text" name="nom" required class="form-control" value="<?= $donnees['nom'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Post-Nom</label>
              <input type="text" name="postnom" required class="form-control" value="<?= $donnees['postnom'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Prénom</label>
              <input type="text" name="prenom" required class="form-control" value="<?= $donnees['prenom'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Sexe</label>
              <select name="sexe" class="form-select">
                <option value="Masculin" <?= ($donnees['sexe'] ?? '') == 'Masculin' ? 'selected' : '' ?>>Masculin</option>
                <option value="Féminin" <?= ($donnees['sexe'] ?? '') == 'Féminin' ? 'selected' : '' ?>>Féminin</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">État Civil</label>
              <select name="etat_civil" class="form-select">
                <option value="Célibataire" <?= ($donnees['etat_civil'] ?? '') == 'Célibataire' ? 'selected' : '' ?>>Célibataire</option>
                <option value="Marié" <?= ($donnees['etat_civil'] ?? '') == 'Marié' ? 'selected' : '' ?>>Marié</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Nationalité</label>
              <input type="text" name="nationalite" required class="form-control" value="<?= $donnees['nationalite'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Type d'identité</label>
              <input type="text" name="type_identite" required class="form-control" value="<?= $donnees['type_identite'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Numéro d'identité</label>
              <input type="text" name="numero_identite" required class="form-control" value="<?= $donnees['numero_identite'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Adresse complète</label>
              <input type="text" name="adresse" required class="form-control" value="<?= $donnees['adresse'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Téléphone</label>
              <input type="tel" name="telephone" required class="form-control" value="<?= $donnees['telephone'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input type="email" name="email" required class="form-control" value="<?= $donnees['email'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Profession</label>
              <input type="text" name="profession" required class="form-control" value="<?= $donnees['profession'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Revenus Mensuel ($)</label>
              <input type="number" name="revenu_mensuel" required class="form-control" value="<?= $donnees['revenu_mensuel'] ?? '' ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Statut de validation</label>
              <select name="statut_validation" class="form-select">
                <option value="Validé" <?= ($donnees['statut_validation'] ?? '') == 'Validé' ? 'selected' : '' ?>>Validé</option>
                <option value="Rejetté" <?= ($donnees['statut_validation'] ?? '') == 'Rejetté' ? 'selected' : '' ?>>Rejetté</option>
                <option value="En attente" <?= ($donnees['statut_validation'] ?? '') == 'En attente' ? 'selected' : '' ?>>En attente</option>
              </select>
            </div>
            <?php if ($_SESSION['role']=='admin') { ?>
             
            <div class="col-md-12">
              <label class="form-label">Micro-finance</label>
              <select name="microfinance" class="form-select">
                <?php
                $req_micro = $pdo->query("SELECT * FROM micro_finances");
                while ($m = $req_micro->fetch()) {
                  $selected = ($donnees['microfinance_id'] ?? '') == $m['nom'] ? 'selected' : '';
                  echo "<option value='{$m['nom']}' $selected>{$m['nom']}</option>";
                }
                ?>
              </select>
            </div>
            <?php } ?>
            <div class="col-12 text-end mt-4">
              <button type="submit" class="btn btn-success" name="envoie">
                <?= isset($_GET['id2']) ? '<i class="bi bi-pencil"></i> Modifier' : '<i class="bi bi-save"></i> Enregistrer' ?>
              </button>
              <a href="inscription.php" class="btn btn-danger">Retour</a>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Optionnel : Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>

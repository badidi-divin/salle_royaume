<?php
session_start();
include '../model/connexion.php';

if (isset($_POST['save'])){
    // Sécurisation des données reçues
    $data = [
        'nom' => trim($_POST['nom'] ?? ''),
        'postnom' => trim($_POST['postnom'] ?? ''),
        'prenom' => trim($_POST['prenom'] ?? ''),
        'sexe' => $_POST['sexe'] ?? '',
        'etat_civil' => $_POST['etat_civil'] ?? '',
        'nationalite' => trim($_POST['nationalite'] ?? ''),
        'type_identite' => trim($_POST['type_identite'] ?? ''),
        'numero_identite' => trim($_POST['numero_identite'] ?? ''),
        'adresse' => trim($_POST['adresse'] ?? ''),
        'telephone' => trim($_POST['telephone'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'profession' => trim($_POST['profession'] ?? ''),
        'revenu_mensuel' => $_POST['revenu_mensuel'] ?? 0,
        'statut_validation' => $_POST['statut_validation'] ?? 'En attente',
        'microfinance_id' => $_POST['microfinance_id'] ?? null,
    ];

    // Vérification des champs obligatoires (vous pouvez étendre cette logique)
    if (
        empty($data['nom']) || empty($data['postnom']) || empty($data['prenom']) || 
        empty($data['sexe']) || empty($data['etat_civil']) || empty($data['microfinance_id'])
    ) {
        echo "<script>alert('Veuillez remplir tous les champs obligatoires.'); window.location='ajout_utilisateur.php';</script>";
        exit;
    }

    // Vérifier s’il existe déjà
    $check = $pdo->prepare("SELECT COUNT(*) FROM inscriptions_microfinance WHERE nom = ? AND postnom = ? AND prenom = ?");
    $check->execute([$data['nom'], $data['postnom'], $data['prenom']]);

    if ($check->fetchColumn() > 0) {
        $message = "Cette personne est déjà enregistrée.";
    } else {
        // Insertion
        $stmt = $pdo->prepare("INSERT INTO inscriptions_microfinance (
            nom, postnom, prenom, sexe, etat_civil, nationalite, type_identite, numero_identite,
            adresse, telephone, email, profession, revenu_mensuel, statut_validation, microfinance_id
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute(array_values($data));
        $message = "Votre demande a bien été envoyés, nous vous donnons la suite dans un bref délai.";
    }

    // Redirection avec message
    echo "<script>alert('$message'); window.location='adherer.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un utilisateur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php
$activePage = "adherer";
?>

<!-- MENU DE NAVIGATION -->
<?php include 'menu.php'; ?>

<!-- SECTION D'ACCUEIL -->
<div class="hero-section">
  <div class="container text-center">
    <h1 class="mb-4">Bienvenue sur le portail des Micro-Finances</h1>
    <p>Inscrivez-vous à la micro-finance de votre choix et confirmer votre inscription par une descente physique.</p>
  </div>
</div>

<!-- CONTENU PRINCIPAL -->
<div class="container mt-4">
  <h2 class="text-center mb-4">Formulaire d'ajout d'un utilisateur</h2>
  <form method="POST" action="">
    <div class="row">
      <div class="col-md-4 mb-3">
        <label>Nom</label>
        <input type="text" name="nom" required class="form-control">
      </div>
      <div class="col-md-4 mb-3">
        <label>Postnom</label>
        <input type="text" name="postnom" required class="form-control">
      </div>
      <div class="col-md-4 mb-3">
        <label>Prénom</label>
        <input type="text" name="prenom" required class="form-control">
      </div>
      <div class="col-md-4 mb-3">
        <label>Sexe</label>
        <select name="sexe" class="form-select">
          <option value="Masculin">Masculin</option>
          <option value="Féminin">Féminin</option>
        </select>
      </div>
      <div class="col-md-4 mb-3">
        <label>État civil</label>
        <select name="etat_civil" class="form-select">
          <option value="Célibataire">Célibataire</option>
          <option value="Marié">Marié</option>
        </select>
      </div>
      <div class="col-md-4 mb-3">
        <label>Nationalité</label>
        <input type="text" name="nationalite" required class="form-control">
      </div>
      <div class="col-md-6 mb-3">
        <label>Type d'identité</label>
        <input type="text" name="type_identite" required class="form-control">
      </div>
      <div class="col-md-6 mb-3">
        <label>Numéro d'identité</label>
        <input type="text" name="numero_identite" required class="form-control">
      </div>
      <div class="col-md-12 mb-3">
        <label>Adresse</label>
        <input type="text" name="adresse" required class="form-control">
      </div>
      <div class="col-md-6 mb-3">
        <label>Téléphone</label>
        <input type="text" name="telephone" required class="form-control">
      </div>
      <div class="col-md-6 mb-3">
        <label>Email</label>
        <input type="email" name="email" required class="form-control">
      </div>
      <div class="col-md-6 mb-3">
        <label>Profession</label>
        <input type="text" name="profession" required class="form-control">
      </div>
      <div class="col-md-6 mb-3">
        <label>Revenu Mensuel ($)</label>
        <input type="number" name="revenu_mensuel" required class="form-control">
      </div>
      <div class="col-md-6 mb-3">
       <input type="text" name="statut_validation" value="En attente" hidden>
      </div>

      <!-- Si Admin, sélectionner la microfinance -->

      <div class="col-md-6 mb-3">
        <label>Micro-Finance</label>
        <select name="microfinance_id" class="form-select">
          <?php
          $req = $pdo->query("SELECT id, nom FROM micro_finances");
          while ($mf = $req->fetch(PDO::FETCH_ASSOC)) {
              echo "<option value='{$mf['nom']}'>{$mf['nom']}</option>";
          }
          ?>
        </select>
      </div>

      <div class="col-12 text-end">
        <button type="submit" class="btn btn-success" name="save">Enregistrer</button>
      </div>
    </div>
  </form>
</div>
</body>
</html>

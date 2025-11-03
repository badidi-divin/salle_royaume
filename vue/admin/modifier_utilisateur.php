<?php
session_start();
require_once '../../model/connexion.php';

if (!isset($_GET['id'])) {
    header('Location: liste_utilisateurs.php');
    exit;
}

$id = $_GET['id'];

// Traitement formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $nomcomplet = $_POST['nomcomplet'];
    $role = $_POST['role'];

    if (!empty($_POST['mdp'])) {
        $mdp = md5($_POST['mdp']);
        $sql = "UPDATE admin SET email = ?, nomcomplet = ?, mdp = ?, role = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $nomcomplet, $mdp, $role, $id]);
    } else {
        $sql = "UPDATE admin SET email = ?, nomcomplet = ?, role = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email, $nomcomplet, $role, $id]);
    }

    header('Location: utilisateur.php');
    exit;
}

// Récupération des données de l'utilisateur
$sql = "SELECT * FROM admin WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$utilisateur = $stmt->fetch();

if (!$utilisateur) {
    header('Location: liste_utilisateurs.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container">
        <h2 class="mb-4 text-center">Modifier un Utilisateur</h2>
        <form method="POST" class="border rounded p-4 bg-white shadow">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" required class="form-control" value="<?= htmlspecialchars($utilisateur['email']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nom Complet</label>
                <input type="text" name="nomcomplet" required class="form-control" value="<?= htmlspecialchars($utilisateur['nomcomplet']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                <input type="password" name="mdp" class="form-control">
            </div>
            <?php
                  if ($_SESSION['role']=='admin') { ?>
                    <div class="mb-3">
                    <label class="form-label">Rôle</label>
                    <select name="role" class="form-select" required>
                        <option value="" disabled>-- Sélectionner un rôle --</option>
                        <option value="admin" <?= $utilisateur['role'] == 'admin' ? 'selected' : '' ?>>Administrateur</option>
                    </select>
                </div>
               <?php   }  
            ?>
           
            <div class="d-flex justify-content-between">
                <button class="btn btn-primary" type="submit">Mettre à jour</button>
                <a href="utilisateur.php" class="btn btn-secondary">Retour</a>
            </div>
        </form>
    </div>
</body>
</html>

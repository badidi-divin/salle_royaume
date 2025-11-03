<?php
session_start();
require_once '../../model/connexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $nomcomplet = $_POST['nomcomplet'];
    $mdp = md5($_POST['mdp']); // Attention : privilégier password_hash() en prod
    $role = $_POST['role'];

    $sql = "INSERT INTO admin (email, nomcomplet, mdp, role) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email, $nomcomplet, $mdp, $role]);

    header('Location: utilisateur.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container">
        <h2 class="mb-4 text-center">Ajouter un Utilisateur</h2>
        <form method="POST" class="border rounded p-4 bg-white shadow">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" required class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Nom Complet</label>
                <input type="text" name="nomcomplet" required class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="mdp" required class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Rôle</label>
                <select name="role" class="form-select" required>
                    <option value="" disabled selected>-- Sélectionner un rôle --</option>
                    <option value="admin">Administrateur</option>
                    <option value="utilisateur">Utilisateur</option>
                </select>
            </div>
            <div class="d-flex justify-content-between">
                <button class="btn btn-primary" type="submit">Enregistrer</button>
                <a href="utilisateur.php" class="btn btn-secondary">Retour</a>
            </div>
        </form>
    </div>
</body>
</html>

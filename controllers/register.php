<?php
// Connexion à la base
$pdo = new PDO("mysql:host=localhost;dbname=odie", "root", "");

// Récupérer les données
$nom = trim($_POST["nom"]);
$email = trim($_POST["email"]);
$password = trim($_POST["password"]);
$confirm_password = trim($_POST["confirm_password"]);

if ($password !== $confirm_password) {
    echo "<script>alert('Les mots de passe ne correspondent pas.'); window.location.href='../views/inscription.php';</script>";
    exit();
}

// Hash du mot de passe


// Vérifier si l’email existe déjà
$sql = "SELECT * FROM utilisateurs WHERE email = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    echo "<script>alert('Cet email est déjà utilisé.'); window.location.href='../vue/inscription.php';</script>";
    exit();
}

// Insertion dans la base
$sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)";
$stmt = $pdo->prepare($sql);

if ($stmt->execute([$nom, $email, $password])) {
    echo "<script>alert('Inscription réussie ! Vous pouvez maintenant vous connecter.'); window.location.href='../vue/se-connecter.php';</script>";
} else {
    echo "<script>alert('Erreur lors de l\'inscription.'); window.location.href='../vue/inscription.php';</script>";
}
?>

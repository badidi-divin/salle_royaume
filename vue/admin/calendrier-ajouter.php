<?php
session_start();

// Connexion à la base
$host = 'localhost';
$db = 'odie';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Connexion échouée : " . $conn->connect_error);

// Inclusion de HTMLPurifier
require_once 'includes/library/HTMLPurifier.auto.php';
$config = HTMLPurifier_Config::createDefault();
$config->set('HTML.Allowed', 'p,b,strong,i,em,u,a[href],ul,ol,li,br'); // Autoriser les balises de base CKEditor
$purifier = new HTMLPurifier($config);

// Initialisation
$donnees = [
    'titre' => '',
    'detail' => '',
];

$modif = false;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $modif = true;
    $res = $conn->query("SELECT * FROM calendrier WHERE id = $id");
    if ($res && $res->num_rows > 0) $donnees = $res->fetch_assoc();
}

// Soumission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = $_POST['titre'] ?? '';
    $detail = $_POST['detail'] ?? '';
    $detail = $purifier->purify($detail); // Nettoyer le HTML
 
    if ($modif) {
        $stmt = $conn->prepare("UPDATE calendrier SET titre=?, detail=? WHERE id=?");
        $stmt->bind_param("ssi", $titre, $detail, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO calendrier(titre, detail) VALUES (?, ?)");
        $stmt->bind_param("ss", $titre, $detail);
    }

    if ($stmt->execute()) {
        header("Location: calendrier.php");
        exit();
    } else {
        echo "Erreur : " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $modif ? "Modifier une actualité" : "Nouvelle actualité" ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4 text-center"><?= $modif ? "Modifier" : "Créer" ?></h2>
    <form action="" method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" name="titre" id="titre" class="form-control" required value="<?= htmlspecialchars($donnees['titre']) ?>">
            </div>
            <div class="col-md-12">
                <label for="detail" class="form-label">Description</label>
                <textarea name="detail" id="detail" class="form-control" rows="5" required><?= htmlspecialchars_decode($donnees['detail']) ?></textarea>
                <script>CKEDITOR.replace('detail');</script>
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary"><?= $modif ? "Mettre à jour" : "Enregistrer" ?></button>
        </div>
    </form>
</div>
</body>
</html>

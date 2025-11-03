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

// Fonction pour uploader plusieurs fichiers
function uploadMultipleFiles($inputName, $existingFiles = '', $targetDir = "uploads/") {
    $uploadedFiles = [];

    // Si fichiers existants, on les récupère (séparés par des virgules)
    if (!empty($existingFiles)) {
        $uploadedFiles = explode(',', $existingFiles);
    }

    // Vérifier si au moins un fichier est uploadé
    if (isset($_FILES[$inputName]) && !empty($_FILES[$inputName]['name'][0])) {
        foreach ($_FILES[$inputName]['name'] as $key => $filename) {
            if ($_FILES[$inputName]['error'][$key] === 0) {
                $tmpName = $_FILES[$inputName]['tmp_name'][$key];
                $uniqueName = uniqid() . "_" . basename($filename);
                $targetPath = $targetDir . $uniqueName;
                if (move_uploaded_file($tmpName, $targetPath)) {
                    $uploadedFiles[] = $targetPath;
                }
            }
        }
    }

    // Retourner la liste en chaîne séparée par des virgules
    return implode(',', $uploadedFiles);
}

// Initialisation
$donnees = [
    'titre' => '',
    'description' => '',
    'type_actualites' => '',
    'image' => '',
    'microfinance_id' => ''
];

$modif = false;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $modif = true;
    $res = $conn->query("SELECT * FROM actualites WHERE id = $id");
    if ($res && $res->num_rows > 0) $donnees = $res->fetch_assoc();
}

// Soumission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Upload multiple images, on passe la valeur existante pour conserver les anciennes
    $image = uploadMultipleFiles('image', $_POST['image_old'] ?? '');

    $titre = $_POST['titre'] ?? '';
    $description = $_POST['description'] ?? '';
    $description = $purifier->purify($description); // Nettoyer le HTML
    $type_actualites = $_POST['type_actualites'] ?? '';
    $microfinance_nom ='';

    if ($modif) {
        $stmt = $conn->prepare("UPDATE actualites SET titre=?, description=?, type_actualites=?, image=?, microfinance_id=? WHERE id=?");
        $stmt->bind_param("sssssi", $titre, $description, $type_actualites, $image, $microfinance_nom, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO actualites (titre, description, type_actualites, image, microfinance_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $titre, $description, $type_actualites, $image, $microfinance_nom);
    }

    if ($stmt->execute()) {
        header("Location: notification.php");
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
    <h2 class="mb-4 text-center"><?= $modif ? "Modifier" : "Créer" ?> une actualité</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <?php if ($modif): ?>
            <input type="hidden" name="image_old" value="<?= htmlspecialchars($donnees['image']) ?>">
        <?php endif; ?>

        <div class="row g-3">
            <div class="col-md-6">
                <label>Titre</label>
                <input type="text" name="titre" class="form-control" required value="<?= htmlspecialchars($donnees['titre']) ?>">
            </div>

            <div class="col-md-6">
                <label>Type d'actualités</label>
                <select name="type_actualites" class="form-select" required>
                    <option value="">-- Choisir une catégorie --</option>
                    <?php
               $categories = [
                            "Actualités de la paroisse",
                            "Messages du Curé",
                            "Annonces dominicales",
                            "Activités des groupes (choeurs, jeunes, mamans...)",
                            "Célébrations et sacrements (messes, baptêmes, mariages...)",
                            "Événements communautaires (concerts, retraites, kermesses...)",
                            "Calendrier liturgique",
                            "Travaux et projets de la paroisse",
                            "Avis de décès / obsèques",
                            "Autres annonces"
                        ];

                    foreach ($categories as $cat) {
                        $sel = ($donnees['type_actualites'] == $cat) ? "selected" : "";
                        echo "<option value=\"$cat\" $sel>$cat</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-12">
                <label>Description</label>
                <textarea name="description" id="description" class="form-control" rows="5" required><?= htmlspecialchars_decode($donnees['description']) ?></textarea>
                <script>CKEDITOR.replace('description');</script>
            </div>

            <div class="col-md-6">
                <label>Images (tu peux sélectionner plusieurs)</label>
                <input type="file" name="image[]" accept="image/*" class="form-control" multiple>
                <?php
                if ($modif && $donnees['image']) {
                    $images = explode(',', $donnees['image']);
                    echo "<small>Images actuelles :</small><br>";
                    foreach ($images as $img) {
                        if (file_exists($img)) {
                            echo "<img src=\"" . htmlspecialchars($img) . "\" alt=\"\" width=\"80\" style=\"margin:5px;\">";
                        }
                    }
                }
                ?>
            </div>
           
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary"><?= $modif ? "Mettre à jour" : "Publier" ?></button>
        </div>
    </form>
</div>
</body>
</html>

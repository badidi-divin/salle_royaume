<?php
session_start();

// Connexion à MySQL
try {
    $pdo = new PDO("mysql:host=localhost;dbname=odie;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérification si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $motdepasse = $_POST["motdepasse"] ?? "";

    if (!empty($email) && !empty($motdepasse)) {
        // Vérifier si l'email existe
        $sql = "SELECT * FROM utilisateurs WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Comparaison directe du mot de passe
            if ($motdepasse === $user["mot_de_passe"]) {
                // Authentification réussie
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["nom"] = $user["nom"];
                $_SESSION["email"] = $user["email"];

                // Se souvenir de l’utilisateur
                if (!empty($_POST["souvenir"])) {
                    setcookie("email", $email, time() + (86400 * 30), "/"); // 30 jours
                }

                // Redirection vers tableau de bord
                header("Location: ../vue/accueil.php?success=1");
                exit();
            } else {
                // Mot de passe incorrect
                echo "<script>
                        alert('Mot de passe incorrect !');
                        window.location.href = '../vue/se-connecter.php';
                      </script>";
                exit();
            }
        } else {
            // Email introuvable
            echo "<script>
                    alert('Adresse email introuvable !');
                    window.location.href = '../vue/se-connecter.php';
                  </script>";
            exit();
        }
    }
}
?>

<?php
session_start();
require_once '../model/connexion.php'; // fichier contenant la connexion PDO

if (isset($_POST['save'])) {
    $email=htmlspecialchars($_POST['email']);
    $mdp=md5($_POST['mdp']);

    $requete="SELECT * FROM admin WHERE email='$email' AND mdp='$mdp'";
    $req=$pdo->query($requete);

    $userexist=$req->rowcount();

    if ($userexist==1) {
        $usersession=$req->fetch();
        $_SESSION['email']=$usersession['email'];
        $_SESSION['nomcomplet']=$usersession['nomcomplet'];
        $_SESSION['role']=$usersession['role'];
        header("Location:../vue/admin/dashboard.php");
    }else{
        ?>
        <script>
            alert("Identifiants incorrects!!!!!!")
            window.open("../vue/admin/index.php","_self");
        </script>
<?php
    }
}
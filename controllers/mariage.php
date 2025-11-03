
<?php
    session_start();
    $pdo = new PDO("mysql:host=localhost;dbname=odie", "root", "");

    $nomfemme=$_POST['nomfemme'];
    $nomhomme=$_POST['nomhomme'];
    $detail=$_POST['detail'];
    $adresse_marie=$_POST['adresse_marie'];
    $adresse_mari=$_POST['adresse_mari'];
    if (!empty($nomfemme) && !empty($nomhomme)) {
        $sql=$pdo->prepare("INSERT INTO mariage SET nommarie=?,nommari=?,resume=?,email_user=?,adresse_marie=?,adresse_mari=?");
        $sql->execute([$nomfemme,$nomhomme,$detail,$_SESSION['email'],$adresse_marie,$adresse_mari]);
        header('location:../vue/creation-bon-mariage.php?demande-envoye-avec-succes');
    }else{
        header('location:../vue/creation-bon-mariage.php?champs-vide');
    }
    


<?php
    session_start();
    $pdo = new PDO("mysql:host=localhost;dbname=odie", "root", "");

    $sujet=$_POST['sujet'];
    $detail=$_POST['detail'];
    if (!empty($sujet) && !empty($detail)) {
        $sql=$pdo->prepare("INSERT INTO rendezvous SET sujet=?,detail=?, email_user=?");
        $sql->execute([$sujet,$detail,$_SESSION['email']]);
        header('location:../vue/rendez-vous.php?demande-envoye-avec-succes');
    }else{
        header('location:../vue/rendez-vous.php?champs-vide');
    }
    


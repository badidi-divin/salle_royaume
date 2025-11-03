<?php
    include '../model/connexion.php';
    $id=$_GET['id'];
    $requete="DELETE FROM rendezvous WHERE id='$id'";

    $req=$pdo->query($requete);

    header("Location:".$_SERVER['HTTP_REFERER']);
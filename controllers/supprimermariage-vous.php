<?php
    include '../model/connexion.php';
    $id=$_GET['id'];
    $requete="DELETE FROM mariage WHERE id='$id'";

    $req=$pdo->query($requete);

    header("Location:".$_SERVER['HTTP_REFERER']);
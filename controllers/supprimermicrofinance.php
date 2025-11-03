<?php
    include '../model/connexion.php';
    $id=$_GET['id'];
    $requete="DELETE FROM micro_finances WHERE id='$id'";

    $req=$pdo->query($requete);

    header("Location:".$_SERVER['HTTP_REFERER']);
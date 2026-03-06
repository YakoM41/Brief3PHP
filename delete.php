<?php

require 'Produit.php';

if(!isset($_GET['id'])){
    header("location: index.php");
    exit();
}

$id=$_GET['id'];

$produitObj = new Produit();


//requête sql de suppression
$produitObj -> supprimer($id);

//redirection vers accueil
header("location: index.php");
exit();

<?php

require 'Database.php';

Class Produit{

    //Propriété privée
    private $pdo;
    private $produit;

    public function __construct(){
        //Retourner l'instance de la bdd
        $this-> pdo = Database::getInstance()-> getConnexion();
    }


    /**Liste des produits
     * @return array Tableau associatif contenant la liste des produits
     * */

    public function getProduits()
    {
        //préparation de la requête
        $query = "SELECT * from produits";

        //Execution de la requête
        $stmt= $this-> pdo -> query($query);

        //Retour des données
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    }

    public function modifier($id, $nom, $prix, $stock)
    {
        $query = "UPDATE produits SET Nom=:nom, Prix=:prix, Stock=:stock  WHERE ID = :id";
        $stmt = $this -> pdo-> prepare($query);
        $stmt -> execute([
            ':nom' => $nom,
            ':prix' => $prix,
            ':stock' => $stock,
            ':id'   => $id]);

    }

    public function ajouter($nom, $prix, $stock)
    {
        $query ="INSERT INTO produits (Nom, Prix, Stock) VALUES (:nom, :prix, :stock)";
        $stmt = $this -> pdo -> prepare($query);
        $stmt -> execute([
            ':nom' => $nom,
            ':prix' => $prix,
            ':stock' => $stock,
            ]);
    }

    public function supprimer($id)
    {
        $query ="DELETE FROM produits WHERE ID = :id";
        $stmt = $this -> pdo -> prepare($query);
        $stmt -> execute([':id' => $id]);
    }
}



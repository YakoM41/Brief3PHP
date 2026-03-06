<?php


//CLASSE DATABASE
// Pour se connecter a la BDD
//simplification de l'utilisation de PDO et permet de bien gérer les ressources (pattern Singleton)

Class Database {
    //Propriété privée : instance unique de la connexion a la bdd
    private static $instance = null;
    private $pdo;

    //Constructeur privé (il ne peut être appellé qu'une seule fois
    private function __construct()
    {
        //Informations de connexion a la BDD
        $host = "localhost"; //Sans le port quand on est pas sur Mac
        $dbname = "exophp";
        $user = "root";
        $pass=""; //ou le pssword de la BDD

        try {
            //Creation d'un instance PDO (PHP DATA OBJECT)
            $this-> pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);

            //Config de PDO en cas d'exception
            $this-> pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }catch(PDOException $e){
            //En cas d'erreur
            die("Erreur de connexion : " . $e-> getMessage());
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null){
            self::$instance = new Database();
        }

        return self::$instance;
    }

    public function getConnexion()
    {
        //Retourne l'objet PDO dans le but de pouvoir faire des requêtes
        return $this->pdo;
    }
}

//Exemple pour appeler cette classe
// $pdo = Database::getInstance()-> getConnexion();



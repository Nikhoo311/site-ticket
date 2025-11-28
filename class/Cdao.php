<?php
    class Cdao{

        public $opdo;

        function __construct(){
            $this->opdo = new PDO('mysql:host=localhost;dbname=emaintenance', 'root', '');
        }
        
        function requete(string $requete, $tab = null){
            $req = $this->opdo->prepare($requete);
            $req->execute($tab);
            $result=$req->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        }
        function requeteFetch(string $requete, $tab = null){
            $req = $this->opdo->prepare($requete);
            $req->execute($tab);
            $result=$req->fetch(PDO::FETCH_ASSOC);
            return $result;
        }
        function insertExecute(string $requete, $tab = null) {
            $req = $this->opdo->prepare($requete);
            $req->execute($tab);
        }
        function delete(string $requete, $tab = null) {
            $req = $this->opdo->prepare($requete);
            $req->execute($tab);
        }
        function update(string $requete, $tab = null) {
            $req = $this->opdo->prepare($requete);
            $req->execute($tab);
        }
    }
?>
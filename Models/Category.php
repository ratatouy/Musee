<?php

require_once("Model.php");

class Category {
    public int $id;
    public string $nom;
};

class CategoryRepository extends Repository {
    public function  __construct() {
        parent::__construct();
    }

    public function read($id) {
        //recupere la premiere ligne de la table categorie
        $qry = "SELECT * FROM CATEGORIE WHERE id_categorie = :id";
        $stt = $this->pdo->prepare($qry);
        $parametre = [':id' => $id];

        $stt->setFetchMode( PDO::FETCH_CLASS, 'Category' );
        $stt->execute($parametre);
        return $stt->fetch();
    }

    public function readN($n) {

        //recupere les n premieres lignes de la table categorie
        $qry = "SELECT * FROM CATEGORIE LIMIT :n";
        $stt = $this->pdo->prepare($qry);
        $parametre = [":n" => "$n"];

        $stt->setFetchMode( PDO::FETCH_CLASS, 'Category' );
        $stt->bindValue(':n', (int) $n, PDO::PARAM_INT);
        $stt->execute();
        return $stt->fetchAll();
    }

    public function search($q, $n) {
        //voir LIKE   $q est le motif
        $qry = "SELECT * FROM CATEGORIE WHERE nom_categorie LIKE :q LIMIT :n";
        $stt = $this->pdo->prepare($qry);

        $param = ["q" => "%$q%"];
        $stt->setFetchMode( PDO::FETCH_CLASS, 'Category' );
        $stt->bindValue(':q', "%$q%", PDO::PARAM_STR);
        $stt->bindValue(':n', (int) $n, PDO::PARAM_INT);
        $stt->execute();
        
        return $stt->fetchAll();

    }
}

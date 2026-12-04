<?php

require_once("Model.php");
require_once("Category.php");

class Realisation {
    public $id_realisation;
    public $nom_image;
    public $auteur;
    public $lien_image;
    public $date_image;
    public $description_image;
    public $id_categorie;
    public $type_realisation;
    public $categorie;

    public function __construct() {
        $cat_repo = new CategoryRepository();
        $this->categorie = $cat_repo->read($this->id_categorie);
    }
};

class RealisationRepository extends Repository {
    public function  __construct() {
        parent::__construct();
    }

    public function read($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM REALISATION WHERE id_realisation = ?");
        $stmt->setFetchMode( PDO::FETCH_CLASS, 'Realisation' );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function readN($n) {
        $stmt = $this->pdo->prepare("SELECT * FROM REALISATION LIMIT :n");
        $stmt->setFetchMode( PDO::FETCH_CLASS, 'Realisation' );
        $stmt->bindValue(':n', (int) $n, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function readByCategory($catId, $n) {
        $stmt = $this->pdo->prepare("SELECT * FROM REALISATION where id_categorie = :catId LIMIT :n");
        $stmt->setFetchMode( PDO::FETCH_CLASS, 'Realisation' );
        $stmt->bindValue(':catId', (int) $catId, PDO::PARAM_INT);
        $stmt->bindValue(':n', (int) $n, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function readByType($type, $n) {
        $stmt = $this->pdo->prepare("SELECT * FROM REALISATION where type_realisation = :type_r LIMIT :n");
        $stmt->setFetchMode( PDO::FETCH_CLASS, 'Realisation' );
        $stmt->bindValue(':type_r', $type, PDO::PARAM_STR);
        $stmt->bindValue(':n', (int) $n, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function search($q, $n, $fields = ["nom_image", "auteur", "description_image", "type_realisation"]) {
        $qstr = "";
        foreach($fields as $field) {
            if ($qstr == "") $qstr = "$field LIKE :q";
            else $qstr .= " OR $field LIKE :q";
        }

        $stmt = $this->pdo->prepare("SELECT * FROM REALISATION where $qstr LIMIT :n");
        $stmt->setFetchMode( PDO::FETCH_CLASS, 'Realisation' );
        
        $stmt->bindValue(':q', "%$q%", PDO::PARAM_STR);
        $stmt->bindValue(':n', (int) $n, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt->fetchAll();
    }
}

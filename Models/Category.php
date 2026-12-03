<?php

require_once("Model.php");

class Category {
    private int $id;
    private string $nom;

    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->nom;
    }
};

class CategoryRepository extends Repository {
    public function  __construct() {
        parent::__construct();
    }

    public function read($id) {

    }

    public function readN($n) {

    }

    public function search($q) {

    }
}

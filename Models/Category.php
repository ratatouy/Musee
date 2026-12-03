<?php

require_once("Model.php");

class Category {
    public int $id = 1;
    public string $nom = "john";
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

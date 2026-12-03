<?php

require_once("Model.php");

class Realisation {

};

class RealisationRepository extends Repository {
    public function  __construct() {
        parent::__construct();
    }

    public function read($id) {
    }

    public function readN($n) {

    }

    public function readByCategory($catId, $n) {

    }

    public function readByType($type, $n) {

    }

    public function search($q, $fields = ["titre", "description", "type", "category"]) {

    }
}

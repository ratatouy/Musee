<?php

require_once("../utils.php");
require_once("../Models/Category.php");

check_method(["GET"]);

$id = intval($_GET["id"] ?? 0);  // prioritaire (cad si set, alors lecture d'une instance en particulier)
$n = intval($_GET["n"] ?? 10);
$search = $_GET["q"] ?? "";

$repo = new CategoryRepository();

header("Content-Type: application/json");
if ($id !== 0) {
    echo json_encode($repo->read($id));
} else if ($search != "") {
    echo json_encode($repo->search($search, $n));
} else {
    echo json_encode($repo->readN($n));
}

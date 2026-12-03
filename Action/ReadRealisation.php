<?php

require_once("../utils.php");
require_once("../Models/Realisation.php");

check_method(["GET"]);

$id = intval($_GET["id"] ?? 0);  // prioritaire (cad si set, alors lecture d'une instance en particulier)
$n = intval($_GET["n"] ?? 10);
$category = $_GET["category"] ?? "";
$type = $_GET["type"] ?? "";
$search = $_GET["q"] ?? "";

$repo = new RealisationRepository();

header("Content-Type: application/json");
if ($id !== 0) {
    echo json_encode($repo->read($id));
} else if ($search != "") {
    echo json_encode($repo->search($search, $n));  // TODO: personnaliser champs de recherche si temps heheheha
} else if ($category != "") {
    echo json_encode($repo->readByCategory($category, $n));
} else if ($type != "") {
    echo json_encode($repo->readByType($type, $n));
} else {
    echo json_encode($repo->readN($n));
}

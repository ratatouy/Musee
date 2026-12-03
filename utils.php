<?php
error_reporting(E_ALL & ~E_WARNING);
ini_set('display_errors', '0');

function check_method($allowed) {
    foreach($allowed as $a) {
        if ($a === $_SERVER["REQUEST_METHOD"]) {
            return;
        }
    }

    http_response_code(405);  // method not allowed
    exit(0);
}
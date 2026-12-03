<?php

function check_method($allowed) {
    foreach($allowed as $a) {
        if ($a === $_SERVER["REQUEST_METHOD"]) {
            return;
        }
    }

    http_response_code(405);  // method not allowed
    exit(0);
}

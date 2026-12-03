<?php

$user_agent = $_SERVER["HTTP_USER_AGENT"];
if(str_contains($user_agent, 'curl')) {
    echo "curl";
    exit();
}

header('Location: Musee/');
exit();

?>
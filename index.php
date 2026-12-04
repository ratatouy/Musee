<?php
require_once("Musee-curl/affichage.php");
$user_agent = $_SERVER["HTTP_USER_AGENT"];
if(str_contains($user_agent, 'curl')) {
    header('Location: Musee-curl/index.php', true, 307);
    
    exit();
}else {
    header('Location: Musee/');
    exit();

}


?>
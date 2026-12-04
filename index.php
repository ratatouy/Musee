<?php
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

if (str_contains($user_agent, 'curl')) {
    chdir(__DIR__ . '/Musee-curl');
    require __DIR__ . '/Musee-curl/index.php';
    exit();
} else {
    header('Location: Musee/');
    exit();
}


?>

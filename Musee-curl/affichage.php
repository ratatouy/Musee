<?php

function affichage_terminale($nom, $description, $ansi) {
    function stripAccents($str) { return strtr(utf8_decode($str), utf8_decode('àáâãäçèéêëìíîïñòóôõöùúûüýÿÀÁÂÃÄÇÈÉÊËÌÍÎÏÑÒÓÔÕÖÙÚÛÜÝ'), 'aaaaaceeeeiiiinooooouuuuyyAAAAACEEEEIIIINOOOOOUUUUY');}
    //$nom ="James Webb";
    //$description = ("James Webb Space Telescope, ou parfois TSJW selon son nom français est un télescope spatial servant d'observatoire et fonctionnant principalement dans l'infrarouge, développé par la NASA avec la participation de l'Agence spatiale européenne (ESA) et de l'Agence spatiale canadienne (ASC).");
    $description = stripAccents($description);


    // Affichage de bordure haute avec nom de la réalisation
    echo "\e[1;38;2;93;185;101;48;2;206;231;209m"; // Coloration nom + background
    for ($i=0; $i < 40-strlen($nom)/2; $i++) { 
        echo "\e[48;2;206;231;209m ";
    }
    echo $nom;

    for ($i=0; $i < 40-strlen($nom)/2 -strlen($nom)%2 == 0 ? 0 : -1 ; $i++) { 
        echo "\e[48;2;206;231;209m ";
    }
    echo "\e[0;m\n";


    // Affichage image ANSI avec bordures
    $ansi = str_replace(['\033', '\e', '\x1b', '\u001b'], "\x1b", $ansi);

    $ansi = str_replace("\r", '', $ansi);

    $array = explode("\n", $ansi);

    foreach ($array as $ligne) {
        if ($ligne === '') {
            // Plus rapide et plus propre que la boucle for
            echo "\e[48;2;206;231;209m" . str_repeat(' ', 80) . "\e[m\n";
        } else {
            echo "\e[48;2;206;231;209m \e[m";
            echo $ligne; // echo au lieu de printf pour éviter les bugs avec le symbole '%'
            echo "\e[48;2;206;231;209m \e[m\n";
        }
    }
    for ($i=0; $i < 80; $i++) { 
        echo "\e[48;2;206;231;209m ";
    }
    echo "\e[m\n";
    $texteDecoupe = wordwrap($description, 50, "\n");
    $lignes = explode("\n", $texteDecoupe);


    // Affichage Socle
    $x1 = 10;
    $x2 = 70;


    echo "        -----------------------------------------------------------------
        ||                        _____________                        ||
        ++-----------------------{ Description }-----------------------++
         \\\                       ‾‾‾‾‾‾‾‾‾‾‾‾‾                       //     
          ++---------------------------------------------------------++";
    echo "\n";

    // Affichage description
    foreach ($lignes as $ligne) {

        $buffer = str_pad($ligne, 80, " ", STR_PAD_BOTH);
        $buffer[$x1] = '|'; $buffer[$x1+1] = '|';
        $buffer[$x2] = '|'; $buffer[$x2-1] = '|';
        
        
        echo $buffer . "\n";
    }

    // Socle du socle
    echo "----------++---------------------------------------------------------++---------
||                                                                            || 
--------------------------------------------------------------------------------
    ";

    echo "\e[m"; // Reset ANSI color
}
?>


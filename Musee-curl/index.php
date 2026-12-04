<?php
ERROR_REPORTING(0);

require_once("affichage.php");
require_once("../Models/Realisation.php");

$epoque = isset($_POST["epoque"]) ? $_POST["epoque"] :  "";
$id = isset($_POST["id"]) ? $_POST["id"] :  "";

if($id != "") {
    $realisations  = new RealisationRepository();
    $reals = $realisations->search("", 10);


    $reals = array_filter($reals, function($a) use($id){
        return $a->id_realisation == $id;
    });


    $ansi = str_replace(
        ['\e'],
        "\e",
        $reals[0]->ascii
    );

    affichage_terminale($reals[0]->nom_image,$reals[0]->description_image , $ansi);



}

else if($epoque != ""){
    
    $realisations  = new RealisationRepository();
    $reals = $realisations->search("", 10);


    $id = -1;
    if($epoque == 2016) $id = 1;
    else if($epoque == 2026) $id = 2;
    else if($epoque == 2036) $id = 3;
    else if($epoque == 2046) $id = 4;

    $reals = array_filter($reals, function($a) use($id){
        return $a->id_categorie == $id;
    });

    echo "Les id dispo sont : \n";
    foreach($reals as $r) {
        echo $r->nom_image, " : ", $r->id_realisation, "\n";
    }
    
    
} else {
    // 2006 2016 
    echo "  ================================================+";
    echo " 
  |    \e[1;38;2;93;185m _            __  __             __         \e[m|
  |    \e[1;38;2;93;185m| |          |  \/  |           /_/         \e[m|
  |    \e[1;38;2;93;185m| |     ___  | \  / |_   _ ___  ___  ___    \e[m|
  |    \e[1;38;2;93;185m| |    / _ \ | |\/| | | | / __|/ _ \/ _ \   \e[m|
  |    \e[1;38;2;93;185m| |___|  __/ | |  | | |_| \__ \  __/  __/   \e[m|
  |    \e[1;38;2;93;185m|______\___| |_|  |_|\__,_|___/\___|\___|   \e[m|
  |                                                |
  +================================================+
 ";
 $description = " |                                                |
  | Bienvenue dans le Musée !                      |
  |                                                |
  |  Vous pouvez choisir de visiter différentes    |
  |  salles en fonction de l'époque dans lesquelles|
  |  se trouvent les plus belles réussites         |
  |  de l'humanité !                               |
  |                                                |
  |  Les époques à visiter sont  :                 |
  |                                                |
  |      \e[1;38;2;93;185m 2016\e[m                                     |
  |      \e[1;38;2;93;185m 2026\e[m                                     |
  |      \e[1;38;2;93;185m 2036\e[m                                     |
  |      \e[1;38;2;93;185m 2046\e[m                                     |                                       |
  |                                                |
  |  Le format de la commande pour visiter est :   |
  |                                                |
  |      \e[1;38;2;93;185mcurl -sL --max-time 10 -d\"epoque=<annee>\"\e[m |
  |         \e[1;38;2;93;185mhttps://ndi.mathis-bsnr.fr/Musee/\e[m      |
  +================================================+
  ";
  echo $description;
}


?>
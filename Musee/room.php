<?php

$cat = array(
 1 => "2006-2016",
 2 => "2016-2026",
 3 => "2026-2036",
 4 => "2036-2046"
)

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style/room.css">
    <link rel="stylesheet" href="style/mascotte.css">
    <link rel="stylesheet" href="frise.css">
    <script>
    var category_id = <?= $_GET['category_id'] ?>;
    </script>
    <script src="script/room.js"></script>
    <script src="script/mascotte.js"></script>
    <script src="frise_construction.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html-to-image@1.11.11/dist/html-to-image.js"></script>
    <script src="../casse_site/script.js"></script>
    <script>
    window.addEventListener("load", () => {
        setTimeout(() => {
            <?php
 if(isset($_GET["ind"])) echo "load_by_id(" . $_GET["ind"] . ")";
 ?>
        }, 1000);

    });
    </script>
</head>

<body>
    <div class="content">

        <h1><?= $cat[$_GET['category_id']] ?></h1>
        <a id="back" href="portes.html">
            <- Retour au menu</a>

                <img class="main_img" src="../assets/casque.png" alt="">
                <div class="title">Casque</div>
                <div class="description">
                    <div class="auteur">Auteur</div>
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Sit est illum neque non ab
                        nam praesentium velit expedita nulla mollitia dolore, perspiciatis dolorum illo iure eaque! In
                        perferendis
                        illo ex!</p>

                    <button id="start">Casser la page</button>
                </div>
                <img id="mascotte">
                <div class="bulle_mascotte">Coucou !</div>

                <img class="left_arrow" src="../assets/left.svg" alt="">
                <img class="right_arrow" src="../assets/right.svg" alt="">
    </div>
</body>

</html>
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
    <script>
        <?php
        if(isset($_GET["ind"])) echo "load(" . $_GET["ind"] . ")";
        ?>
    </script>
</head>

<body>
    <div class="content">

        <img class="main_img" src="../assets/casque.png" alt="">
        <div class="title">Casque</div>
        <div class="description">
            <div class="auteur">Auteur</div>
            <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Sit est illum neque non ab
                nam praesentium velit expedita nulla mollitia dolore, perspiciatis dolorum illo iure eaque! In
                perferendis
                illo ex!</p>
        </div>
        <img id="mascotte">
        <div class="bulle_mascotte">Coucou !</div>

        <img class="left_arrow" src="../assets/left.svg" alt="">
        <img class="right_arrow" src="../assets/right.svg" alt="">
    </div>
</body>

</html>
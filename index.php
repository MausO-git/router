<?php
    session_start();

    //connexion
    require "config/connexion.php";

    //tableau de clé pour router
    $tabMenu = [
        "home" => "home.php",
        "presentation" => "presentation.php",
        "contact" => "contact.php"
    ];

    //router
    if(isset($_GET['action'])){
        if(array_key_exists($_GET['action'], $tabMenu)){
            $menu = $tabMenu[$_GET['action']];
        }else{
            header("LOCATION:404.php");
            exit();
        }
    }else{
        $menu = "home";
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <?php include("partials/head.php"); ?>
<body>
    <?php include("partials/nav.php"); ?>
    <?php include("pages/".$menu); ?>
    <?php include("partials/footer.php") ?>
</body>
</html>
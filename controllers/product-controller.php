<?php
    $cmd = $_REQUEST["cmd"] ?? "BrowseProducts";

    switch ($cmd)
    {
        case "BrowseProducts":
            //for browseData grab data by connecting to the database through models and pulling json or something formatting will be done in the gallery.php
            $browseData = null; //Change this to a JSON file having all the game cards in the website
            include "../views/browsing-system/gallery.php";
            break;
        case "GameInfo":
            //for gamedata grab data by connecting to the database through models and pulling json or something formatting will be done in the game-info.php
            $gameData = null; //Change this to a JSON file of the game data or something that way we can pass from the gallery to game info what game the user clicked on
            include "../views/browsing-system/game-info.php";
            break;
        default:
            include "../views/browsing-system/gallery.php"; //change this to an error page
            break;
    }
?>
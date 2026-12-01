<?php
    require_once __DIR__ . "/../models/gamemodel.php";

    $cmd = $_REQUEST["cmd"] ?? "BrowseProducts";

    switch ($cmd) {
        case "BrowseProducts":
            $browseData = getAllGames();

            include "../views/browsing-system/gallery.php";
            break;

        case "GameInfo":

            $gameData = null;

            include "../views/browsing-system/game-info.php";
            break;

        default:
            $browseData = getAllGames();

            include "../views/browsing-system/gallery.php";
            break;
    }
?>
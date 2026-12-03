<?php

    require_once __DIR__ . "/../models/gamemodel.php";

    $cmd = $_REQUEST["cmd"] ?? "browse-products";

    switch ($cmd)
    {
        case "browse-products":
            $browseData = getAllGames();

            include "../views/browsing-system/gallery.php";
            break;
        case "GameInfo":
            $game_id = (int)($_GET["id"] ?? 0);
            $gameData = getGameById($game_id);

            if ($gameData)
            {
                $gameScreenshots = getGameScreenshots($game_id);

                if ((int)$gameData["available_keys"] <= 0)
                {
                    $cartError = "Sorry, this game has sold out. All available keys have been purchased.";
                }

                include "../views/browsing-system/game-info.php";
            }
            else
            {
                $browseData = getAllGames();

                include "../views/browsing-system/gallery.php";
            }

            break;
        case "AddToCart":
            $game_id = (int)($_POST["game_id"] ?? 0);

            $gameData = getGameById($game_id);

            if ($gameData && (int)$gameData["available_keys"] <= 0)
            {
                $_SESSION["store_alert"] = "Sorry, this game has sold out. All available keys have been purchased.";

                header("Location: index.php?controller=Product&cmd=browse-products");
                exit;
            }

            if (empty($_SESSION["user_id"]))
            {
                header("Location: index.php?controller=Auth&cmd=Login");
                exit;
            }

            $user_id = (int)$_SESSION["user_id"];

            if (addGameToCart($game_id, $user_id))
            {
                header("Location: index.php?controller=Cart&cmd=ShoppingCart");
                exit;
            }

            $gameData = getGameById($game_id);

            if ($gameData && (int)$gameData["available_keys"] <= 0)
            {
                $_SESSION["store_alert"] = "Sorry, this game has sold out. All available keys have been purchased.";

                header("Location: index.php?controller=Product&cmd=browse-products");
                exit;
            }

            if ($gameData)
            {
                $gameScreenshots = getGameScreenshots($game_id);
                $cartError = "Could not add game to shopping cart.";

                include "../views/browsing-system/game-info.php";
            }
            else
            {
                echo "<p>Game not found.</p>";
            }

            break;
        default:
            http_response_code(404);
            echo "Page Not Found.";
            break;
    }
?>
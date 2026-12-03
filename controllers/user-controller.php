<?php
    if (empty($_SESSION["user_id"]))
    {
        header("Location: index.php?controller=Auth&cmd=Login");
        exit;
    }

    $user_id = (int)$_SESSION["user_id"];

    $cmd = $_REQUEST["cmd"] ?? "Account";

    switch ($cmd)
    {
        case "Account":
            $user = findUserAccount($conn, $user_id);
            $purchases = findUserPurchases($conn, $user_id);

            include "../views/account-system/account.php";
            break;
        case "Key":
            $game_id = (int)($_GET["game_id"] ?? 0);
            $ownedKeys = findUserGameKeys($conn, $user_id, $game_id);

            include "../views/product-system/key.php";
            break;
        case "PurchaseHistory":
            $purchases = findUserPurchases($conn, $user_id);

            include "../views/product-system/purchase-history.php";
            break;
        default:
            http_response_code(404);
            echo "Page Not Found.";
            break;
    }
?>
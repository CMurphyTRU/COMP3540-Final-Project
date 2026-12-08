<?php
    require_once __DIR__ . "/../models/adminmodel.php";

    if (empty($_SESSION["user_id"]))
    {
        header("Location: index.php?controller=Auth&cmd=Login");
        exit;
    }

    $user_id = (int)$_SESSION["user_id"];

    $admin_ids = [1];

    if (!in_array($user_id, $admin_ids, true))
    {
        http_response_code(403);
        echo "Access Denied.";
        exit;
    }

    $revenueToday = getRevenueToday($conn);
    $ordersToday = getOrdersToday($conn);
    $keysInStock = getKeysInStock($conn);
    $newCustomers = getNewCustomers($conn);
    $recentOrders = getRecentOrders($conn);
    $lowStockGames = getLowStockGames($conn);
    $allGameKeys = getAllGameKeys($conn);

    require_once __DIR__ . "/../views/miscellaneous/admin-control-panel.php";
?>
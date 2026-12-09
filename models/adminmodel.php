<?php

function getRevenueToday($conn)
{
    $sql = "SELECT COALESCE(SUM(total), 0) AS revenue
            FROM orders
            WHERE DATE(created_at) = CURDATE()
            AND status = 'paid'";

    $result = $conn->query($sql);

    return $result->fetch_assoc()["revenue"];
}

function getKeysInStock($conn)
{
    $sql = "SELECT COUNT(*) AS total_keys
            FROM game_keys
            WHERE sold_to_user_id IS NULL";

    $result = mysqli_query($conn, $sql);

    return mysqli_fetch_assoc($result)["total_keys"];
}

function getOrdersToday($conn)
{
    $sql = "SELECT COUNT(*) AS total_orders
            FROM orders
            WHERE DATE(created_at) = CURDATE()";

    $result = $conn->query($sql);

    return $result->fetch_assoc()["total_orders"];
}

function getNewCustomers($conn)
{
    $sql = "SELECT COUNT(*) AS total_customers
            FROM login
            WHERE DATE(created_at) = CURDATE()";
    
    $result = $conn->query($sql);

    return $result->fetch_assoc()["total_customers"];
}

function getRecentOrders($conn)
{
    $sql = "SELECT
            o.order_id,
            o.total,
            o.status,
            GROUP_CONCAT(
                g.game_name SEPARATOR ', '
            ) AS game_name
        FROM orders o
        JOIN order_items oi
            ON o.order_id = oi.order_id
        JOIN gallery g
            ON oi.game_id = g.game_id
        GROUP BY o.order_id, o.total,
                 o.status, o.created_at
        ORDER BY o.created_at DESC,
                 o.order_id DESC
        LIMIT 5";

    $result = $conn->query($sql);

    return $result->fetch_all(MYSQLI_ASSOC);
}

function getLowStockGames($conn)
{
    $sql = "SELECT
                g.game_id,
                g.game_name,
                COUNT(k.key_id) AS available_keys
            FROM gallery g
            LEFT JOIN game_keys k
                ON g.game_id = k.game_id
                AND k.sold_to_user_id IS NULL
            GROUP BY g.game_id, g.game_name
            HAVING COUNT(k.key_id) <= 5
            ORDER BY available_keys ASC";

    $result = mysqli_query($conn, $sql);

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getAllGameKeys($conn)
{
    $sql = "SELECT
                k.key_id,
                g.game_name,
                k.key_value,
                k.sold_to_user_id,
                k.created_at,
                CASE
                    WHEN k.sold_to_user_id IS NULL
                    THEN 'available'
                    ELSE 'sold'
                END AS status
            FROM game_keys k
            JOIN gallery g
                ON k.game_id = g.game_id
            ORDER BY g.game_name ASC, k.key_id ASC";

    $result = $conn->query($sql);

    return $result->fetch_all(MYSQLI_ASSOC);
}
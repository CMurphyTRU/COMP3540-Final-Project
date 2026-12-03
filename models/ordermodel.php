<?php
    
    function findUserShoppingCart(mysqli $conn, int $user_id)
    {
        $stmt = mysqli_prepare($conn, "SELECT sc.cart_item_id, g.game_id, g.game_name, g.price, (SELECT gi.image_path FROM gallery_images gi WHERE gi.game_id = g.game_id ORDER BY gi.gallery_image_id ASC LIMIT 1) AS image_path, (SELECT COUNT(*) FROM game_keys gk WHERE gk.game_id = g.game_id AND gk.sold_to_user_id IS NULL) AS available_keys FROM shopping_cart sc INNER JOIN gallery g ON sc.game_id = g.game_id WHERE sc.user_id = ? ORDER BY sc.created_at DESC");

        if (!$stmt)
            return [];

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (!$result)
        {
            mysqli_stmt_close($stmt);
            return [];
        }

        $shoppingCart = mysqli_fetch_all($result, MYSQLI_ASSOC);

        mysqli_stmt_close($stmt);

        return $shoppingCart;
    }


    function restoreCheckoutKeys(mysqli $conn, array $key_ids, int $user_id)
    {
        if (empty($key_ids))
            return;

        $stmt = mysqli_prepare($conn, "UPDATE game_keys SET sold_to_user_id = NULL WHERE key_id = ? AND sold_to_user_id = ?");

        if (!$stmt)
            return;

        foreach ($key_ids as $key_id)
        {
            $key_id = (int)$key_id;

            mysqli_stmt_bind_param($stmt, "ii", $key_id, $user_id);
            mysqli_stmt_execute($stmt);
        }

        mysqli_stmt_close($stmt);
    }


    //this will grab the users shopping cart
    //calculate taxes
    //checks if the game has a key
    //gives the key to the customer
    //deletes that item from the shopping cart
    //and returns payment infomation for order
    function completeCheckout(mysqli $conn, int $user_id)
    {
        $shoppingCart = findUserShoppingCart($conn, $user_id);

        if (empty($shoppingCart))
        {
            return [
                "success" => false,
                "message" => "Your shopping cart is empty."
            ];
        }

        $subtotal = 0;

        foreach ($shoppingCart as $item)
        {
            $subtotal += (float)$item["price"];
        }

        $subtotal = round($subtotal, 2);
        $gst = round($subtotal * 0.05, 2);
        $pst = round($subtotal * 0.07, 2);
        $taxes = $gst + $pst;
        $total = $subtotal + $taxes;

        $itemsToPurchase = [];

        foreach ($shoppingCart as $item)
        {
            $game_id = (int)$item["game_id"];

            $stmt = mysqli_prepare($conn, "SELECT key_id FROM game_keys WHERE game_id = ? AND sold_to_user_id IS NULL LIMIT 1");

            if (!$stmt)
            {
                return [
                    "success" => false,
                    "message" => "Could not check game key availability."
                ];
            }

            mysqli_stmt_bind_param($stmt, "i", $game_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $keyData = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if (!$keyData)
            {
                return [
                    "success" => false,
                    "sold_out" => true,
                    "cart_item_id" => $item["cart_item_id"],
                    "message" => "Sorry, all keys for " . $item["game_name"] . " have been purchased."
                ];
            }

            $item["key_id"] = $keyData["key_id"];
            $itemsToPurchase[] = $item;
        }

        $stmt = mysqli_prepare($conn, "UPDATE game_keys SET sold_to_user_id = ? WHERE key_id = ? AND sold_to_user_id IS NULL");

        if (!$stmt)
        {
            return [
                "success" => false,
                "message" => "Could not assign game keys."
            ];
        }

        $assignedKeys = [];

        foreach ($itemsToPurchase as $index => $item)
        {
            $game_id = (int)$item["game_id"];
            $key_id = (int)$item["key_id"];
            $keyAssigned = false;

            while (!$keyAssigned)
            {
                mysqli_stmt_bind_param($stmt, "ii", $user_id, $key_id);

                if (!mysqli_stmt_execute($stmt))
                {
                    mysqli_stmt_close($stmt);

                    restoreCheckoutKeys($conn, $assignedKeys, $user_id);

                    return [
                        "success" => false,
                        "message" => "Could not assign game keys."
                    ];
                }

                if (mysqli_affected_rows($conn) == 1)
                {
                    $assignedKeys[] = $key_id;
                    $itemsToPurchase[$index]["key_id"] = $key_id;
                    $keyAssigned = true;
                }
                else
                {
                    $checkStmt = mysqli_prepare($conn, "SELECT key_id FROM game_keys WHERE game_id = ? AND sold_to_user_id IS NULL LIMIT 1");

                    if (!$checkStmt)
                    {
                        mysqli_stmt_close($stmt);

                        restoreCheckoutKeys($conn, $assignedKeys, $user_id);

                        return [
                            "success" => false,
                            "message" => "Could not check game key availability."
                        ];
                    }

                    mysqli_stmt_bind_param($checkStmt, "i", $game_id);
                    mysqli_stmt_execute($checkStmt);
                    $result = mysqli_stmt_get_result($checkStmt);
                    $nextKey = mysqli_fetch_assoc($result);
                    mysqli_stmt_close($checkStmt);

                    if (!$nextKey)
                    {
                        mysqli_stmt_close($stmt);

                        restoreCheckoutKeys($conn, $assignedKeys, $user_id);

                        return [
                            "success" => false,
                            "sold_out" => true,
                            "cart_item_id" => $item["cart_item_id"],
                            "message" => "Sorry, all keys for " . $item["game_name"] . " have been purchased."
                        ];
                    }

                    $key_id = (int)$nextKey["key_id"];
                }
            }
        }

        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($conn, "DELETE FROM shopping_cart WHERE user_id = ?");

        if (!$stmt)
        {
            restoreCheckoutKeys($conn, $assignedKeys, $user_id);

            return [
                "success" => false,
                "message" => "Could not clear shopping cart."
            ];
        }

        mysqli_stmt_bind_param($stmt, "i", $user_id);

        if (!mysqli_stmt_execute($stmt))
        {
            mysqli_stmt_close($stmt);

            restoreCheckoutKeys($conn, $assignedKeys, $user_id);

            return [
                "success" => false,
                "message" => "Could not clear shopping cart."
            ];
        }

        mysqli_stmt_close($stmt);

        $orderData = [
            "user_id" => $user_id,
            "order_number" => date("YmdHis"),
            "order_date" => date("M j, Y g:i A"),
            "payment_method" => "Demo Card",
            "subtotal" => $subtotal,
            "gst" => $gst,
            "pst" => $pst,
            "taxes" => $taxes,
            "total" => $total,
            "items" => $itemsToPurchase
        ];

        return [
            "success" => true,
            "orderData" => $orderData
        ];
    }


    function findUserGameKeys(mysqli $conn, int $user_id, int $game_id = 0)
    {
        if ($game_id > 0)
        {
            $stmt = mysqli_prepare($conn, "SELECT g.game_name, gk.key_id, gk.key_value FROM game_keys gk INNER JOIN gallery g ON gk.game_id = g.game_id WHERE gk.sold_to_user_id = ? AND gk.game_id = ? ORDER BY gk.key_id DESC");

            if (!$stmt)
                return [];

            mysqli_stmt_bind_param($stmt, "ii", $user_id, $game_id);
        }
        else
        {
            $stmt = mysqli_prepare($conn, "SELECT g.game_name, gk.key_id, gk.key_value FROM game_keys gk INNER JOIN gallery g ON gk.game_id = g.game_id WHERE gk.sold_to_user_id = ? ORDER BY gk.key_id DESC");

            if (!$stmt)
                return [];

            mysqli_stmt_bind_param($stmt, "i", $user_id);
        }

        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $keys = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

        return $keys;
    }

    function findUserPurchases(mysqli $conn, int $user_id)
    {
        $stmt = mysqli_prepare($conn, "SELECT g.game_id, g.game_name AS title, gi.image_path AS image FROM game_keys gk INNER JOIN gallery g ON gk.game_id = g.game_id LEFT JOIN gallery_images gi ON g.game_id = gi.game_id WHERE gk.sold_to_user_id = ? ORDER BY gk.key_id DESC");

        if (!$stmt)
            return [];

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $purchases = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

        return $purchases;
    }

    function removeCartItem($conn, $cart_item_id, $user_id)
    {
        $stmt = mysqli_prepare($conn, "DELETE FROM shopping_cart WHERE cart_item_id = ? AND user_id = ?");

        if (!$stmt) 
            return false;

        mysqli_stmt_bind_param($stmt, "ii", $cart_item_id, $user_id);
        $result = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $result;
    }
?>


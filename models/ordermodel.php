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


    


    //this will grab the users shopping cart
    //calculate taxes
    //checks if the game has a key
    //gives the key to the customer
    //deletes that item from the shopping cart
    //and returns payment infomation for order
    function completeCheckout(mysqli $conn, int $user_id)
    {

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        mysqli_begin_transaction($conn);

        try
        {
            $stmt = mysqli_prepare($conn, "SELECT user_id FROM login
                                           WHERE user_id = ? FOR UPDATE");

            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);

            $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            mysqli_stmt_close($stmt);

            if (!$user)
            {
                throw new RuntimeException("Invalid User.");
            }

            $shoppingCart = findUserShoppingCart($conn, $user_id);

            if (empty($shoppingCart))
            {
                mysqli_rollback($conn);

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
            $total = round($subtotal + $taxes, 2);

            $stmt = mysqli_prepare($conn,
            "INSERT INTO orders
                (user_id, subtotal, gst, pst, total, status)
            VALUES (?, ?, ?, ?, ?, 'paid')");
            mysqli_stmt_bind_param(
                $stmt,
                "idddd",
                $user_id,
                $subtotal,
                $gst,
                $pst,
                $total
            );

            mysqli_stmt_execute($stmt);

            $order_id = mysqli_insert_id($conn);

            mysqli_stmt_close($stmt);

            $itemsToPurchase = [];

            foreach ($shoppingCart as $item)
            {
                $game_id = (int)$item["game_id"];
                $price = (float)$item["price"];

                $stmt = mysqli_prepare($conn,
                    "SELECT key_id FROM game_keys
                    WHERE game_id = ?
                    AND sold_to_user_id IS NULL
                    ORDER BY key_id ASC
                    LIMIT 1 FOR UPDATE");

                mysqli_stmt_bind_param($stmt, "i", $game_id);
                mysqli_stmt_execute($stmt);

                $result = mysqli_stmt_get_result($stmt);
                $keyData = mysqli_fetch_assoc($result);

                mysqli_stmt_close($stmt);

                if (!$keyData)
                {
                    mysqli_rollback($conn);

                    return [
                        "success" => false,
                        "sold_out" => true,
                        "cart_item_id" => $item["cart_item_id"],
                        "message" => "Sorry, all keys for " . $item["game_name"] . " have been purchased."
                    ];
                }

                $key_id = (int)$keyData["key_id"];

                $stmt = mysqli_prepare($conn,
                    "UPDATE game_keys
                    SET sold_to_user_id = ?, status = 'sold'
                    WHERE key_id = ?
                    AND sold_to_user_id IS NULL");

                mysqli_stmt_bind_param(
                    $stmt, "ii", $user_id, $key_id
                );

                mysqli_stmt_execute($stmt);

                if (mysqli_stmt_affected_rows($stmt) !== 1)
                {
                    mysqli_stmt_close($stmt);

                    throw new RuntimeException("Could not assign game key");
                }

                mysqli_stmt_close($stmt);

                $stmt = mysqli_prepare($conn,
                    "INSERT INTO order_items
                        (order_id, game_id, key_id, price)
                    VALUES (?, ?, ?, ?)");

                mysqli_stmt_bind_param(
                    $stmt,
                    "iiid",
                    $order_id,
                    $game_id,
                    $key_id,
                    $price
                );

                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                $item["key_id"] = $key_id;
                $itemsToPurchase[] = $item;
            }

            $stmt = mysqli_prepare($conn,
                "DELETE FROM shopping_cart
                WHERE cart_item_id = ? AND user_id = ?");

                foreach ($shoppingCart as $item)
                {
                    $cart_item_id = (int)$item["cart_item_id"];

                    mysqli_stmt_bind_param(
                        $stmt, "ii", $cart_item_id, $user_id
                    );

                    mysqli_stmt_execute($stmt);

                    if (mysqli_stmt_affected_rows($stmt) !== 1)
                    {
                        mysqli_stmt_close($stmt);

                        throw new RuntimeException(
                            "Shopping cart changed during checkout."
                        );
                    }
                }

                mysqli_stmt_close($stmt);

                $orderData = [
                    "user_id" => $user_id,
                    "order_id" => $order_id,
                    "order_number" => $order_id,
                    "order_date" => date("M j, Y g:i A"),
                    "payment_method" => "Demo Card",
                    "subtotal" => $subtotal,
                    "gst" => $gst,
                    "pst" => $pst,
                    "taxes" => $taxes,
                    "total" => $total,
                    "items" => $itemsToPurchase
                ];

                mysqli_commit($conn);

                return [
                    "success" => true,
                    "orderData" => $orderData
                ];
        }
        catch (Throwable $e)
        {
            mysqli_rollback($conn);

            error_log($e->getMessage());

            return [
                "success" => false,
                "message" => "Could not complete your order."
            ];
        }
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

    function getSavedPaymentInformation($conn, $user_id)
    {
        $sql = "SELECT payment_id, payment_provider, card_type, cardholder_name, card_last_four, expiry_month, expiry_year FROM payment_information WHERE user_id = ? ORDER BY payment_id DESC LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "i", $user_id);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_assoc($result);
    }

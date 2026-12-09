<?php
    require_once '../models/paymentmodel.php';

    if (empty($_SESSION["user_id"]))
    {
        header("Location: index.php?controller=Auth&cmd=Login");
        exit;
    }

    $user_id = (int)$_SESSION["user_id"];

    $cmd = $_REQUEST["cmd"] ?? "ShoppingCart";

    switch ($cmd)
    {
        case "ShoppingCart":
            $shoppingCart = findUserShoppingCart($conn, $user_id);

            include "../views/product-system/shopping-cart.php";
            break;
        
            case "Payment":
            $shoppingCart = findUserShoppingCart($conn, $user_id);

            if (empty($shoppingCart))
            {
                header("Location: index.php?controller=Cart&cmd=ShoppingCart");
                exit;
            }

            $unavailableGameFound = false;

            foreach ($shoppingCart as $item)
            {
                if ((int)$item["available_keys"] <= 0)
                {
                    removeCartItem($conn, (int)$item["cart_item_id"], $user_id);
                    $unavailableGameFound = true;
                }
            }

            if ($unavailableGameFound)
            {
                $_SESSION["store_alert"] = "Sorry, one or more games in your cart have sold out. They have been removed from your cart.";

                header("Location: index.php?controller=Product&cmd=browse-products");
                exit;
            }

            $checkoutError = $_SESSION["checkout_error"] ?? "";

            unset($_SESSION["checkout_error"]);
            
            $savedPayment = getSavedPaymentInformation($conn, $_SESSION["user_id"]);
            
            include "../views/product-system/payment.php";
            break;
        
        case "Order":
            if ($_SERVER["REQUEST_METHOD"] == "POST")
            {
                $paymentMethod = $_POST["payment_method"] ?? "";

                if ($paymentMethod != "card")
                {
                    $_SESSION["checkout_error"] = "Invalid payment method.";

                    header("Location: index.php?controller=Cart&cmd=Payment");
                    exit;
                }

                $result = completeCheckout($conn, $user_id);

                if (!$result["success"])
                {
                    if (!empty($result["sold_out"]))
                    {
                        removeCartItem($conn, (int)$result["cart_item_id"], $user_id);

                        $_SESSION["store_alert"] = $result["message"];

                        header("Location: index.php?controller=Product&cmd=browse-products");
                        exit;
                    }

                    $_SESSION["checkout_error"] = $result["message"];

                    header("Location: index.php?controller=Cart&cmd=Payment");
                    exit;
                }

                if (($_POST["save_payment"] ?? "") === "1")
                {
                    try
                    {
                        savePaymentInformation(
                            $conn,
                            $user_id,
                            $_POST["card_last_four"] ?? "",
                            $_POST["expiry_date"] ?? "",
                            $_POST["cardholder_name"] ?? ""
                        );
                    }
                    catch (mysqli_sql_exception | InvalidArgumentException $e)
                    {
                        error_log($e->getMessage());

                        $_SESSION["payment_warning"] = "Order completed, but payment method could not be saved";
                    }
                }
                    

                $_SESSION["latest_order"] = $result["orderData"];

                header("Location: index.php?controller=Cart&cmd=Order");
                exit;
            }

            $orderData = $_SESSION["latest_order"] ?? null;
            $paymentWarning = $_SESSION["payment_warning"] ?? "";
            unset($_SESSION["payment_warning"]);

            if (empty($orderData) || $orderData["user_id"] != $user_id)
            {
                header("Location: index.php?controller=Cart&cmd=ShoppingCart");
                exit;
            }

            include "../views/product-system/order.php";
            break;
        
        case "Keys":
            $ownedKeys = findUserGameKeys($conn, $user_id);

            include "../views/product-system/key.php";
            break;
        
        case "RemoveItem":
            if ($_SERVER["REQUEST_METHOD"] == "POST")
            {
                $cart_item_id = (int)($_POST["cart_item_id"] ?? 0);

                if ($cart_item_id > 0) 
                    removeCartItem($conn, $cart_item_id, $user_id);
            }

            header("Location: index.php?controller=Cart&cmd=ShoppingCart");
            exit;
        default:
            http_response_code(404);
            echo "Page Not Found.";
            break;
    }
?>
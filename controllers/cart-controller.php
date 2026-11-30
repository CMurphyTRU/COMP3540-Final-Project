<?php
    $cmd = $_REQUEST["cmd"] ?? "ShoppingCart";

    switch ($cmd)
    {
        case "ShoppingCart":
            $cartData = null;
            include "../views/product-system/shopping-cart.php";
            break;
        case "Payment":
            $paymentData = null;
            include "../views/product-system/payment.php";
            break;
        case "Order":
            $orderData = null;
            include "../views/product-system/order.php";
            break;
        default:
            include ""; //change this to an error page
            break;
    }
?>
<?php
    $cmd = $_REQUEST["cmd"] ?? "Account";

    switch ($cmd)
    {
        case "Account":
            $accountData = null;
            include "../views/account-system/account.php";
            break;
        case "Key":
            $KeyData = null;
            include "../views/product-system/key.php";
            break;
        default:
            include ""; //change this to an error page
            break;
    }
?>
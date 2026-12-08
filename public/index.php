<?php
    session_start();

    if (empty($_SESSION["csrf_token"]))
    {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    require_once __DIR__ . '/../models/users_db.php';
    require_once __DIR__ . '/../models/usermodel.php';
    require_once __DIR__ . '/../models/ordermodel.php';

    if (empty($_SESSION["user_id"]) &&!empty($_COOKIE["remember_me"]))
    {
        $rememberUser = findUserByRememberToken($conn, $_COOKIE["remember_me"]);

        if ($rememberUser)
        {
            session_regenerate_id(true);
            $_SESSION["user_id"] = $rememberUser["user_id"];
            $_SESSION["username"] = $rememberUser["username"];
            saveRememberToken($conn, $rememberUser["user_id"]);
        }
        else
        {
            setcookie("remember_me", "", time() - 3600, "/");
        }
    }

    $controller = $_REQUEST["controller"] ?? "Auth";

    switch ($controller)
    {
        case "Auth":
            include "../controllers/auth-controller.php";
            break;
        case "Product":
            include "../controllers/product-controller.php";
            break;
        case "Cart":
            include "../controllers/cart-controller.php";
            break;
        case "User":
            include "../controllers/user-controller.php";
            break;
        case "Admin":
            include "../controllers/admin-controller.php";
            break;
        case "Information":
            include "../controllers/information-controller.php";
        default:
            echo "<p>Unknown controller</p>"; //change this to an error page
            break;
    }
?>
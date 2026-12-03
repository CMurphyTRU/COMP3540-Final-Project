<?php
    $cmd = $_REQUEST["cmd"] ?? "Admin";

    switch ($cmd)
    {
        case "Admin":
            include "../views/miscellaneous/admin-control-pannel.php";
            break;
        default:
            http_response_code(404);
            echo "Page Not Found.";
            break;
    }
?>
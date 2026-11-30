<?php
    $cmd = $_REQUEST["cmd"] ?? "Admin";

    switch ($cmd)
    {
        case "Admin":
            include "../views/miscellaneous/admin-control-pannel.php";
            break;
        default:
            include ""; //change this to an error page
            break;
    }
?>
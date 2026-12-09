<?php

$cmd = $_GET['cmd'] ?? "AboutUs";

switch ($cmd)
{
    case "AboutUs":
        include __DIR__ . "/../views/miscellaneous/about-us.php";
        break;
    case "TermsAndConditions":
        include __DIR__ . "/../views/policies/terms.php";
        break;
    case "PrivacyPolicy":
        include __DIR__ . "/../views/policies/privacy-policy.php";
        break;
    
    case "ControlPanel":
        include __DIR__ . "/../views/miscellaneous/admin-control-panel.php";
        break;

    default: 
    http_response_code(404);
    echo "Page Not Found.";
    break;
}
<?php
    $cmd = $_REQUEST["cmd"] ?? "Login";

    if (!empty($_SESSION["user_id"]) && $cmd !== "logout")
    {
        header("Location: index.php?controller=Product&cmd=browse-products");
        exit;
    }

    switch ($cmd)
    {
        case "Login":
            include "../views/account-system/login.php";
            break;

        case "login-attempt":
            $id = trim($_POST["id"] ?? "");
            $password = $_POST["password"] ?? "";

            $user = findUserById($conn, $id);

            if ($user && password_verify($password, $user["password_hash"]))
            {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["username"] = $user["username"];

                if (!empty($_POST["remember_me"]))
                    saveRememberToken($conn, $user["user_id"]);

                header("Location: index.php?controller=Product&cmd=browse-products");
                exit;
            }

            $error = "Invalid username/email or password.";
            include "../views/account-system/login.php";
            break;

        case "SignUp":
            include "../views/account-system/signup.php";
            break;

        case "signup-attempt":
            $username = trim($_POST["username"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";

            if ($username === "")
                $error = "Please enter your username!";
            else if (strpos($username, "@") !== false)
                $error = "Names cannot have @";
            else if (strpos($email, "@") === false)
                $error = "Please enter a valid email address";
            else if (strlen($password) < 8)
                $error = "Password needs 8+ characters";
            else if (emailExists($conn, $email))
                $error = "An account with that email already exists.";
            else if (usernameExists($conn, $username))
                $error = "That username is taken. Please choose another";
            else
            {
                $newId = createUser($conn, $username, $email, $password);

                if ($newId > 0)
                {
                    session_regenerate_id(true);
                    $_SESSION["user_id"] = $newId;
                    $_SESSION["username"] = $username;

                    header("Location: index.php?controller=Product&cmd=browse-products");
                    exit;
                }

                $error = "Could not create the account. Please try again";
            }

            include "../views/account-system/signup.php";
            break;

        case "logout":
            if (!empty($_SESSION["user_id"]))
                clearRememberToken($conn, $_SESSION["user_id"]);

            $_SESSION = [];
            if (ini_get("session.use_cookies"))
            {
                $p = session_get_cookie_params();
                setcookie(session_name(), "", time() -42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
            }
            
            session_destroy();

            header("Location: index.php?controller=Product&cmd=browse-products");
            exit;

        default:
            http_response_code(404);
            echo "Page Not Found.";
            break;
    }
?>
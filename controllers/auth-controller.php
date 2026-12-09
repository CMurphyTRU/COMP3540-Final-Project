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
            else if (!filter_var($email, FILTER_VALIDATE_EMAIL))
                $error = "enter a valid email address";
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

        case "ForgotPassword":
            include '../views/account-system/forgot-password.php';
            break;

        case "RequestPasswordReset":
            if ($_SERVER["REQUEST_METHOD"] !== "POST")
            {
                http_response_code(405);
                exit;
            }

            $email = $_POST["email"] ?? "";

            if (!is_string($email))
            {
                http_response_code(400);
                exit;
            }

            $email = trim($email);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            {
                $error = "enter a valid email address";
            }
            else
            {
                $token = createPasswordReset($conn, $email);

                if ($token !== null)
                {
                    $resetLink = "http://localhost:8080/ChrisMurphy/COMP3540-Final-Project/COMP3540-Final-Project/public/index.php" . "?controller=Auth&cmd=ResetPassword&token=" . $token;

                    $message = "To: " . $email . PHP_EOL;
                    $message .= "Subject: Reset your password" . PHP_EOL;
                    $message .= PHP_EOL;
                    $message .= "Click the following link to reset your password:";
                    $message .= PHP_EOL . $resetLink . PHP_EOL;
                    $message .= "This link expires in 30 minutes.";

                    $written = file_put_contents("../public/reset-emails/password-reset.txt", $message, LOCK_EX);

                    if ($written === false)
                    {
                        error_log("Unable to write password reset email");
                    }
                }

                $success = "if an account exists with that email, a password reset link has been generated";
            }

            include "../views/account-system/forgot-password.php";
            break;

        case "ResetPassword":
            $token = $_GET["token"] ?? "";

            if (!is_string($token) || !validateResetToken($conn, $token))
            {
                $error = "invalid password reset link";
                $validToken = false;
            }
            else
            {
                $validToken = true;
            }

            include "../views/account-system/reset-password.php";
            break;

        case "ResetPasswordAttempt":
            if ($_SERVER["REQUEST_METHOD"] !== "POST")
            {
                http_response_code(405);
                exit;
            }

            $token = $_POST["token"] ?? "";
            $newPassword = $_POST["new_password"] ?? "";
            $confirmPassword = $_POST["confirm_password"] ?? "";

            if (!is_string($token) || !is_string($newPassword) || !is_string($confirmPassword))
            {
                http_response_code(400);
                exit;
            }

            $validToken = validateResetToken($conn, $token);

            if (!$validToken)
            {
                $error = "invalid or expired password reset link";
            }
            else if (strlen($newPassword) < 8 || strlen($newPassword) > 128)
            {
                $error = "password must be between 8 and 128 characters";
            }
            else if ($newPassword !== $confirmPassword)
            {
                $error = "passwords do not match";
            }
            else
            {
                $success = resetUserPassword($conn, $token, $newPassword);

                if ($success)
                {
                    $_SESSION["login_success"] = "password successfully reset";

                    header("Location: index.php?controller=Auth&cmd=Login");
                    exit;
                }
                else
                {
                    $error = "unable to reset password";
                    $validToken = validateResetToken($conn, $token);
                }
            }

            include "../views/account-system/reset-password.php";
            break;


        default:
            http_response_code(404);
            echo "Page Not Found.";
            break;
    }
?>
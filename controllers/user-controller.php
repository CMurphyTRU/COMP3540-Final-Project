<?php
    if (empty($_SESSION["user_id"]))
    {
        header("Location: index.php?controller=Auth&cmd=Login");
        exit;
    }

    $user_id = (int)$_SESSION["user_id"];
    $profileImageDirectory = __DIR__ . "/../public/images/profile-images/";

    $cmd = $_REQUEST["cmd"] ?? "Account";

    switch ($cmd)
    {
        case "Account":
            $user = findUserAccount($conn, $user_id);

            $purchases = findUserPurchases($conn, $user_id);

            $profile_error = $_SESSION["profile_error"] ?? null;

            $profile_success = $_SESSION["profile_success"] ?? null;

            unset($_SESSION["profile_error"]);
            unset($_SESSION["profile_success"]);

            include "../views/account-system/account.php";
            break;
        case "Key":
            $game_id = (int)($_GET["game_id"] ?? 0);
            $ownedKeys = findUserGameKeys($conn, $user_id, $game_id);

            include "../views/product-system/key.php";
            break;
        case "PurchaseHistory":
            $purchases = findUserPurchases($conn, $user_id);

            include "../views/product-system/purchase-history.php";
            break;
        
        case "UpdateProfile":
            
            if ($_SERVER["REQUEST_METHOD"] !== "POST")
            {
                http_response_code(405);
                exit;
            }

            $username = $_POST["username"] ?? "";
            $email = $_POST["email"] ?? "";
            $currentPassword = $_POST["current_password"] ?? "";

            if (!is_string($username) || !is_string($email) || !is_string($currentPassword))
            {
                http_response_code(400);
                exit("invalid input");
            }

            $username = trim($username);
            $email = trim($email);

            if ($username === "" || mb_strlen($username) > 110 || strpos($username, "@") !== false)
            {
                $_SESSION["profile_error"] = "username is invalid";
            }
            else if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255)
            {
                $_SESSION["profile_error"] = "email address is invalid";
            }
            else if (!verifyCurrentPassword($conn, $user_id, $currentPassword))
            {
                $_SESSION["profile_error"] = "current password is incorrect";
            }
            else
            {
                $user = findUserAccount($conn, $user_id);

                if ($username !== $user["username"] && usernameExists($conn, $username))
                {
                    $_SESSION["profile_error"] = "username is taken";
                }
                else if (strcasecmp($email, $user["email"]) !== 0 && emailExists($conn, $email))
                {
                    $_SESSION["profile_error"] = "email is already in use";
                }
                else
                {
                    try
                    {
                        $success = updateUserProfile($conn, $user_id, $username, $email);

                        if ($success)
                        {
                            $_SESSION["username"] = $username;

                            $_SESSION["profile_success"] = "profile successfully updated";
                        }
                        else
                        {
                            $_SESSION["profile_error"] = "unable to update profile";
                        }
                    }
                    catch (mysqli_sql_exception $e)
                    {
                        if ($e->getCode() === 1062)
                        {
                            $_SESSION["profile_error"] = "username or email is already in use";
                        }
                        else
                        {
                            error_log($e->getMessage());

                            $_SESSION["profile_error"] = "unable to update profile";
                        }
                    }
                }
            }

            header("Location: index.php?controller=User&cmd=Account");
            exit;

        case "UpdateProfileImage":
            
            if ($_SERVER["REQUEST_METHOD"] !== "POST")
            {
                http_response_code(405);
                exit;
            }


            $file = $_FILES["profile_image"] ?? null;

            if (!$file || $file["error"] !== UPLOAD_ERR_OK)
            {
                $_SESSION["profile_error"] = "Please select a valid image";
            }
            else if (!is_uploaded_file($file["tmp_name"]))
            {
                $_SESSION["profile_error"] = "Invalid file upload";
            }
            else if ($file["size"] > 2 * 1024 * 1024)
            {
                $_SESSION["profile_error"] = "Image must be smaller than 2 MB";
            }
            else
            {
                $finfo = new finfo(FILEINFO_MIME_TYPE);

                $mimeType = $finfo->file($file["tmp_name"]);

                $allowedTypes = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                $imageInfo = @getimagesize($file["tmp_name"]);

                if (!isset($allowedTypes[$mimeType]) || !$imageInfo || $imageInfo["mime"] !== $mimeType)
                {
                    $_SESSION["profile_error"] = "Invalid image type";
                }
                else if ($imageInfo[0] > 4096 || $imageInfo[1] > 4096)
                {
                    $_SESSION["profile_error"] = "Image dimensions are too large";
                }
                else
                {
                    $extension = $allowedTypes[$mimeType];
                    $filename = bin2hex(random_bytes(16)) . "." . $extension;
                    $destination = $profileImageDirectory . $filename;
                    $user = findUserAccount($conn, $user_id);
                    $oldImage = $user["profile_image"] ?? null;

                    if (move_uploaded_file($file["tmp_name"], $destination))
                    {
                        try
                        {
                            $success = updateProfileImage($conn, $user_id, $filename);

                            if ($success)
                            {
                                if ($oldImage && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $oldImage) && is_file($profileImageDirectory . $oldImage))
                                {
                                    unlink($profileImageDirectory . $oldImage);
                                }

                                $_SESSION["profile_success"] = "Profile picture updated successfully";
                            }
                            else
                            {
                                unlink($destination);

                                $_SESSION["profile_error"] = "Unable to update profile picture";
                            }
                        }
                        catch (mysqli_sql_exception $e)
                        {
                            unlink($destination);

                            error_log($e->getMessage());

                            $_SESSION["profile_error"] = "Unable to update profile picture";
                        }
                    }
                    else
                    {
                        $_SESSION["profile_error"] = "Unable to save uploaded images";
                    }
                }
            }

            header("Location: index.php?controller=User&cmd=Account");
            exit;
        
        case "ProfileImage":
            $user = findUserAccount($conn, $user_id);

            $filename = $user["profile_image"] ?? "";

            if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $filename))
            {
                http_response_code(404);
                exit;
            }

            $filepath = $profileImageDirectory . $filename;

            if (!is_file($filepath))
            {
                http_response_code(404);
                exit;
            }

            $extension = pathinfo($filename, PATHINFO_EXTENSION);

            $mimeTypes = [
                "jpg" => "image/jpeg",
                "png" => "image/png",
                "webp" => "image/webp"
            ];

            header("Content-Type: " . $mimeTypes[$extension]);
            header("Content-Length: " . filesize($filepath));
            header("X-Content-Type-Options: nosniff");
            header("Cache-Control: private, no-store");

            readfile($filepath);
            exit;

        case "ChangePassword":
            if ($_SERVER["REQUEST_METHOD"] !== "POST")
            {
                http_response_code(405);
                exit;
            }

            $currentPassword = $_POST["current_password"] ?? "";
            $newPassword = $_POST["new_password"] ?? "";
            $confirmPassword = $_POST["confirm_password"] ?? "";

            if (!is_string($currentPassword) || !is_string($newPassword) || !is_string($confirmPassword))
            {
                http_response_code(400);
                exit("Invalid input.");
            }

            if ($currentPassword === "" || $newPassword === "" || $confirmPassword === "")
            {
                $_SESSION["profile_error"] = "Please fill in all fields";
            }
            else if (!verifyCurrentPassword($conn, $user_id, $currentPassword))
            {
                $_SESSION["profile_error"] = "Current password is incorrect";
            }
            else if (strlen($newPassword) < 8 || strlen($newPassword) > 128)
            {
                $_SESSION["profile_error"] = "Password must be between 8 and 128 characters";
            }
            else if ($newPassword !== $confirmPassword)
            {
                $_SESSION["profile_error"] = "passwords do not match";
            }
            else if ($currentPassword === $newPassword)
            {
                $_SESSION["profile_error"] = "new password cannot be the same as the old password";
            }
            else
            {
                try
                {
                    $success = changePassword($conn, $user_id, $newPassword);

                    if ($success)
                    {
                        session_regenerate_id(true);

                        $_SESSION["profile_success"] = "password changed successfully";
                    }
                    else
                    {
                        $_SESSION["profile_error"] = "unable to change password";
                    }
                }
                catch (mysqli_sql_exception $e)
                {
                    error_log($e->getMessage());

                    $_SESSION["profile_error"] = "unable to change password";
                }
            }

            header("Location: index.php?controller=User&cmd=Account");
            exit;
                



        default:
            http_response_code(404);
            echo "Page Not Found.";
            break;
    }
?>
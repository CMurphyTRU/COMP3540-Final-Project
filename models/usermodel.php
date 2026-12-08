<?php
    //login
    function findUserById(mysqli $conn, string $id)
    {
        $stmt = mysqli_prepare($conn, "SELECT user_id, username, email, password_hash FROM login WHERE username = ? OR email = ? LIMIT 1");
        
        if (!$stmt)
            return null;

        mysqli_stmt_bind_param($stmt, "ss", $id, $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
        return $user ?? null;
    }

    //remember me button
    function saveRememberToken(mysqli $conn, int $userId, int $days = 30)
    {
        $token = rand() . rand() . rand() . rand();
        $tokenHash = password_hash($token, PASSWORD_ARGON2ID);
        $expires = time() + 86400 * $days;

        $stmt = mysqli_prepare($conn, "UPDATE login SET remember_token_hash = ?, remember_expires_at = ? WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "sii", $tokenHash, $expires, $userId);
        $ok = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($ok)
        {
            setcookie("remember_me", $userId . ":" . $token, ["expires" => $expires, "path" => "/", "secure" => true, "httponly" => true]);
        }

        return $ok;
    }

    function findUserByRememberToken(mysqli $conn, string $cookie)
    {
        $parts = explode(":", $cookie);

        if (count($parts) !== 2)
        {
            return null;
        }

        $userId = (int) $parts[0];
        $token = $parts[1];
        $now = time();

        $stmt = mysqli_prepare($conn, "SELECT user_id, username, email, remember_token_hash FROM login WHERE user_id = ? AND remember_expires_at > ?");
        mysqli_stmt_bind_param($stmt, "ii", $userId, $now);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if ($row && password_verify($token, $row["remember_token_hash"]))
        {
            return $row;
        }

        return null;
    }

    function clearRememberToken(mysqli $conn, int $userId)
    {
        $stmt = mysqli_prepare($conn, "UPDATE login SET remember_token_hash = NULL, remember_expires_at = NULL WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $userId);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        setcookie("remember_me", "", time() - 3600, "/");
    }

    //create account
    function emailExists(mysqli $conn, string $email)
    {
        $stmt = mysqli_prepare($conn, "SELECT user_id FROM login WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        return $row ? true : false;
    }

    function usernameExists(mysqli $conn, string $username)
    {
        $stmt = mysqli_prepare($conn, "SELECT user_id FROM login WHERE username = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        return $row ? true : false;
    }

    function createUser(mysqli $conn, string $username, string $email, string $password)
    {
        $hash = password_hash($password, PASSWORD_ARGON2ID);

        $stmt = mysqli_prepare($conn, "INSERT INTO login (username, email, password_hash) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hash);
        $ok = mysqli_stmt_execute($stmt);
        $newId = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        return $ok ? $newId : 0;
    }
    
    function findUserAccount($conn, $user_id)
    {
        $sql = "SELECT l.username, l.email, a.profile_image FROM login l LEFT JOIN account_settings a ON l.user_id = a.user_id WHERE l.user_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);
        return $user;
    }

    function updateUserProfile($conn, $user_id, $username)
    {
        $sql = "UPDATE login SET username = ? WHERE user_id =?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "si", $username, $user_id);

        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $success;
    }

    function verifyCurrentPassword($conn, $user_id, $password)
    {
        $sql = "SELECT password_hash FROM login WHERE user_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "i", $user_id);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        $user = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        return $user && password_verify(
            $password,
            $user["password_hash"]
        );
    }

    function updateProfileImage($conn, $user_id, $filename)
    {
        $sql = "INSERT INTO account_settings (user_id, profile_image) VALUES (?, ?) ON DUPLICATE KEY UPDATE profile_image = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "iss", $user_id, $filename, $filename);

        $success = mysqli_stmt_execute($stmt);

        mysqli_stmt_close($stmt);

        return $success;
    }
?>
<?php 
    require_once "db.php";

    function getAllGames()
    {
        global $conn;

        $result = mysqli_query($conn, "SELECT g.game_id, g.game_name, g.short_description, g.genre, g.price, i.image_path FROM gallery g LEFT JOIN gallery_images i ON i.gallery_image_id = (SELECT MIN(gi.gallery_image_id) FROM gallery_images gi WHERE gi.game_id = g.game_id) WHERE g.is_active = 1 AND EXISTS (SELECT key_id FROM game_keys WHERE game_keys.game_id = g.game_id AND sold_to_user_id IS NULL)");

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    function getGameById($game_id)
    {
        global $conn;

        $stmt = mysqli_prepare($conn, "SELECT g.game_id, g.game_name, g.short_description, g.genre, g.price, info.full_description, info.platform, info.delivery, info.release_date, (SELECT gi.image_path FROM game_images gi WHERE gi.game_id = g.game_id AND gi.image_type = 'banner' ORDER BY gi.game_image_id ASC LIMIT 1) AS image_path, (SELECT COUNT(*) FROM game_keys WHERE game_keys.game_id = g.game_id AND sold_to_user_id IS NULL) AS available_keys FROM gallery g LEFT JOIN game_info info ON g.game_id = info.game_id WHERE g.game_id = ? AND g.is_active = 1 LIMIT 1");

        if (!$stmt)
            return null;

        mysqli_stmt_bind_param($stmt, "i", $game_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $game = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        return $game;
    }

    function getGameScreenshots($game_id)
    {
        global $conn;

        $stmt = mysqli_prepare($conn, "SELECT image_path FROM game_images WHERE game_id = ? AND image_type = 'screenshot' ORDER BY game_image_id ASC");

        if (!$stmt)
            return [];

        mysqli_stmt_bind_param($stmt, "i", $game_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $screenshots = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_stmt_close($stmt);

        return $screenshots;
    }

    //this will check if the game is in the data base and has a price
    //then check if the game is already in the cart
    //then add the game to the shopping cart database
    function addGameToCart($game_id, $user_id)
    {
        global $conn;

        $stmt = mysqli_prepare($conn, "SELECT game_id FROM gallery WHERE game_id = ? AND is_active = 1 AND price IS NOT NULL AND EXISTS (SELECT key_id FROM game_keys WHERE game_keys.game_id = gallery.game_id AND sold_to_user_id IS NULL)");

        if (!$stmt)
            return false;

        mysqli_stmt_bind_param($stmt, "i", $game_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $game = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$game)
            return false;

        $stmt = mysqli_prepare($conn, "SELECT cart_item_id FROM shopping_cart WHERE user_id = ? AND game_id = ?");

        if (!$stmt)
            return false;

        mysqli_stmt_bind_param($stmt, "ii", $user_id, $game_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $existingItem = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($existingItem)
            return true;

        $stmt = mysqli_prepare($conn, "INSERT INTO shopping_cart (user_id, game_id) VALUES (?, ?)");

        if (!$stmt)
            return false;

        mysqli_stmt_bind_param($stmt, "ii", $user_id, $game_id);
        $success = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        return $success;
    }
?>
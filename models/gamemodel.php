<?php 
require_once "db.php";

function getAllGames()
{
    global $conn;

    $sql = "SELECT g.game_id, g.game_name, g.short_description, g.genre, g.price, i.image_path FROM gallery g LEFT JOIN gallery_images i ON i.gallery_image_id = (SELECT MIN(gi.gallery_image_id) FROM gallery_images gi WHERE gi.game_id = g.game_id) WHERE g.is_active = 1";

    $result = mysqli_query($conn, $sql);

    return mysqli_fetch_all($result, MYSQLI_ASSOC);

}

?>
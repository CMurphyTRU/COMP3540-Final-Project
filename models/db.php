<?php

$conn = mysqli_connect("localhost", "root", "", "game_store");

if (mysqli_connect_errno()) {
    die("Failed to connect to the database: " . mysqli_connect_error());
}

?>

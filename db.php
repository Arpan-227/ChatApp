<?php
// Database connection
$db = mysqli_connect("localhost", "root", "", "chatRoom");
if(!$db){
    die("Database connection failed: ".mysqli_connect_error());
}

// Set charset to utf8mb4 for emoji support
mysqli_set_charset($db, "utf8mb4");
?>

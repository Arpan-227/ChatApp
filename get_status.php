<?php
include "db.php";
$user_id = $_GET['user_id'];
$q = "SELECT status, last_seen, profile_pic FROM users WHERE id=$user_id";
$res = mysqli_query($db, $q);
$data = mysqli_fetch_assoc($res);
echo json_encode($data);
?>

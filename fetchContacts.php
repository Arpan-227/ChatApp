<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

// Update last_seen
mysqli_query($db, "UPDATE users SET last_seen=NOW() WHERE id='$user_id'");

$q = "SELECT *, IF(TIMESTAMPDIFF(MINUTE, last_seen, NOW()) <= 2, 'online','offline') as status 
      FROM users WHERE id != $user_id";
$rq = mysqli_query($db, $q);
while($row = mysqli_fetch_assoc($rq)){
    echo '<li onclick="openChat('.$row['id'].', \''.$row['uname'].'\')">';
    echo '<img class="profile-pic" src="'.$row['profile_pic'].'" />';
    echo '<span>'.$row['uname'].'</span>';
    echo '<span class="status '.$row['status'].'"></span>';
    echo '</li>';
}
?>

<?php
session_start();
include "db.php";

$sender_id = $_SESSION['user_id'];
$receiver_id = $_POST['receiver_id'] ?? 0;
$msg = $_POST['msg'] ?? '';
$image = null;

// Handle image upload
if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $newName = 'uploads/'.uniqid().'.'.$ext;
    move_uploaded_file($_FILES['image']['tmp_name'], $newName);
    $image = $newName;
}

// If nothing to send, exit
if($receiver_id == 0 && $msg == '' && !$image) exit();

$msg_safe = mysqli_real_escape_string($db, $msg);
$image_safe = $image ? mysqli_real_escape_string($db, $image) : null;

$q = "INSERT INTO msg(sender_id, receiver_id, msg, image) 
      VALUES($sender_id, $receiver_id, '$msg_safe', ".($image_safe ? "'$image_safe'" : "NULL").")";

mysqli_query($db, $q);
?>

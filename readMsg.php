<?php
session_start();
include "db.php";

$sender_id = $_SESSION['user_id'];
$receiver_id = $_GET['partner_id'] ?? 0;

if($receiver_id == 0){
    echo "<h3>Select a contact to start chat</h3>";
    exit();
}

// Fetch all messages between the two users
$q = "SELECT * FROM msg 
      WHERE (sender_id=$sender_id AND receiver_id=$receiver_id) 
         OR (sender_id=$receiver_id AND receiver_id=$sender_id)
      ORDER BY msg_time ASC";

$rq = mysqli_query($db, $q);
$last_sender = null;

if(mysqli_num_rows($rq) > 0){
    while($row = mysqli_fetch_assoc($rq)){
        $class = ($row['sender_id'] == $sender_id) ? 'sender' : 'receiver';
        $content = "";

        // Include text if exists
        if(!empty($row['msg'])){
            if($last_sender != $row['sender_id']){
                $content .= "<strong>".(($class=='sender')?'You':'Partner').":</strong> ".$row['msg'];
            } else {
                $content .= $row['msg'];
            }
        }

        // Include image if exists
        if(!empty($row['image'])){
            $content .= "<br><img src='".$row['image']."' class='chat-image' />";
        }

        echo "<p class='$class'>$content</p>";
        $last_sender = $row['sender_id'];
    }
} else {
    echo "<h3>No messages yet!</h3>";
}
?>

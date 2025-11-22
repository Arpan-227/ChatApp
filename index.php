<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ChatRoom</title>
<link rel="stylesheet" href="css/style.css">

<!-- Emoji Picker CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@joeattardi/emoji-button@4.6.0/dist/index.min.css">
</head>
<body>

<div class="container">
    <!-- ChatRoom Header -->
    <header class="app-header">
        <h1>ChatRoom</h1>
        <p>Welcome, <?= $_SESSION['userName'] ?></p>
    </header>

    <div class="chat-container">
        <!-- Contacts Sidebar -->
        <aside class="contacts">
            <h3>Contacts</h3>
            <ul>
            <?php
            $q = "SELECT * FROM users WHERE id != $user_id";
            $rq = mysqli_query($db, $q);
            while($row = mysqli_fetch_assoc($rq)){
                echo "<li onclick='openChat({$row['id']}, \"{$row['uname']}\")'>{$row['uname']}</li>";
            }
            ?>
            </ul>
        </aside>

        <!-- Chat Area -->
        <main class="chat">
            <div class="chat-header">
                <h2 id="chatWith">Select a contact</h2>
            </div>

            <!-- Messages Box -->
            <div class="msg" id="msgBox"></div>

            <!-- Input Area -->
            <div class="input_msg">
                <button id="emojiBtn">😀</button>
                <input type="text" id="input_msg" placeholder="Write a message..." />
                <input type="file" id="image_input" accept="image/*" />
                <button onclick="sendMessage()">Send</button>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@joeattardi/emoji-button@4.6.0/dist/index.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>

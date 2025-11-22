<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$q = "SELECT * FROM users WHERE id='$user_id'";
$rq = mysqli_query($db, $q);
$user = mysqli_fetch_assoc($rq);

// Handle profile update
if(isset($_POST['update'])){
    $name = mysqli_real_escape_string($db, $_POST['uname']);
    $phone = mysqli_real_escape_string($db, $_POST['phone']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = mysqli_real_escape_string($db, $_POST['password']);

    // Handle profile picture
    $profile_pic = $user['profile_pic'];
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error']==0){
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $profile_pic = 'uploads/'.uniqid().'_profile.'.$ext;
        move_uploaded_file($_FILES['profile_pic']['tmp_name'], $profile_pic);
    }

    $q = "UPDATE users SET uname='$name', phone='$phone', email='$email', password='$password', profile_pic='$profile_pic' WHERE id='$user_id'";
    mysqli_query($db, $q);
    $_SESSION['userName'] = $name;
    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile Settings</title>
<link rel="stylesheet" href="css/profile.css">
</head>
<body>
<h1>Profile Settings</h1>
<div class="profile-container">
    <form action="" method="post" enctype="multipart/form-data">
        <img src="<?= $user['profile_pic'] ?: 'default.png' ?>" class="profile-pic-large" alt="Profile Pic">
        <label>Change Profile Picture</label>
        <input type="file" name="profile_pic">

        <label>Username</label>
        <input type="text" name="uname" value="<?= $user['uname'] ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= $user['phone'] ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= $user['email'] ?>" required>

        <label>Password</label>
        <input type="password" name="password" value="<?= $user['password'] ?>" required>

        <p>Last Seen: <?= $user['last_seen'] ? date('d M Y, H:i', strtotime($user['last_seen'])) : 'Never' ?></p>

        <button type="submit" name="update">Update Profile</button>
    </form>
</div>
</body>
</html>

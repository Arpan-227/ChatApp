<?php
include "db.php";
session_start();

if(isset($_POST["phone"]) && isset($_POST["password"])){
    $phone = mysqli_real_escape_string($db, $_POST["phone"]);
    $password = mysqli_real_escape_string($db, $_POST["password"]);

    $q = "SELECT * FROM users WHERE phone='$phone'";
    $rq = mysqli_query($db, $q);

    if(mysqli_num_rows($rq) == 1){
        $user = mysqli_fetch_assoc($rq);
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['userName'] = $user['uname'];
            $_SESSION['phone'] = $user['phone'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ChatRoom Login</title>
<link rel="stylesheet" href="css/login.css">
</head>
<body>

<div class="container">
  <h1>ChatRoom</h1>
  <div class="login">
    <h2>Login</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form action="" method="post">
        <input type="number" placeholder="Phone Number" name="phone" required>
        <input type="password" placeholder="Password" name="password" required>
        <button>Login</button>
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </form>
  </div>
</div>

</body>
</html>

<?php
include "db.php";
session_start();

if(isset($_POST["uname"], $_POST["phone"], $_POST["password"])){
    $uname = mysqli_real_escape_string($db, $_POST["uname"]);
    $phone = mysqli_real_escape_string($db, $_POST["phone"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $q = "SELECT * FROM users WHERE phone='$phone'";
    $rq = mysqli_query($db, $q);
    if(mysqli_num_rows($rq) > 0){
        $error = "Phone number already registered!";
    } else {
        $q = "INSERT INTO users(uname, phone, password) VALUES ('$uname','$phone','$password')";
        if(mysqli_query($db, $q)){
            $_SESSION['user_id'] = mysqli_insert_id($db);
            $_SESSION['userName'] = $uname;
            $_SESSION['phone'] = $phone;
            header("Location: index.php");
            exit();
        } else {
            $error = "Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ChatRoom Register</title>
<link rel="stylesheet" href="css/register.css">
</head>
<body>

<div class="container">
  <h1>ChatRoom</h1>
  <div class="register">
    <h2>Register</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form action="" method="post">
        <input type="text" placeholder="Username" name="uname" required>
        <input type="number" placeholder="Phone Number" name="phone" required>
        <input type="password" placeholder="Password" name="password" required>
        <button>Register</button>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
  </div>
</div>

</body>
</html>

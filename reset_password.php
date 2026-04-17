<?php
session_start();
require_once "config/db.php";

if(!isset($_SESSION['otp_verified'])){
    die("Unauthorized");
}

if(isset($_POST['reset'])){

    $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
    $email=$_SESSION['reset_email'];

    mysqli_query($conn,"
    UPDATE users SET password='$pass' WHERE email='$email'
    ");

    echo "✅ Password Updated";
}
?>

<form method="post">
<input type="password" name="password" placeholder="New Password">
<button name="reset">Reset Password</button>
</form>
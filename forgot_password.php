<?php
session_start();
require_once "config/db.php";
require_once "config/mail.php";

$msg = '';
$type = ''; // success / error

if(isset($_POST['send_otp'])){

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);

    $username = mysqli_real_escape_string($conn, $username);
    $email    = mysqli_real_escape_string($conn, $email);

    /* 🔐 STRICT USER CHECK */
    $check = mysqli_query($conn,"
        SELECT user_id FROM users 
        WHERE username='$username' AND email='$email'
        LIMIT 1
    ");

    if(mysqli_num_rows($check) === 1){

        /* 🚫 COOLDOWN CHECK */
        $cool = mysqli_query($conn,"
            SELECT id FROM password_resets 
            WHERE email='$email' AND expires_at > NOW()
        ");

        if(mysqli_num_rows($cool)){
            $msg = "OTP already sent. Please check your email or wait.";
            $type = "error";
        } else {

            /* 🧹 DELETE OLD OTP */
            mysqli_query($conn,"DELETE FROM password_resets WHERE email='$email'");

            /* 🔢 GENERATE OTP */
            $otp = rand(100000,999999);
            $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

            mysqli_query($conn,"
                INSERT INTO password_resets (email, otp, expires_at)
                VALUES('$email','$otp','$expiry')
            ");

            $_SESSION['reset_email'] = $email;

            /* 📧 SEND MAIL */
            $subject = "Password Reset OTP";
            $message = "
                <h3>Your OTP is: $otp</h3>
                <p>Valid for 10 minutes.</p>
            ";

            if(sendMail($email,$subject,$message)){
                header("Location: verify_otp.php");
                exit;
            } else {
                $msg = "Failed to send OTP. Try again.";
                $type = "error";
            }
        }

    } else {
        $msg = "Invalid Username or Email";
        $type = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        body{
            margin:0;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#020617,#1e3a8a);
            font-family:system-ui;
        }
        .box{
            background:#fff;
            padding:35px;
            width:360px;
            border-radius:18px;
            box-shadow:0 30px 60px rgba(0,0,0,.25);
        }
        h2{margin-bottom:5px}
        p{margin-top:0;color:#64748b;font-size:14px}
        input{
            width:100%;
            padding:12px;
            margin-top:14px;
            border-radius:10px;
            border:1px solid #cbd5e1;
        }
        button{
            width:100%;
            margin-top:22px;
            padding:14px;
            border:none;
            background:#2563eb;
            color:#fff;
            border-radius:12px;
            font-size:15px;
            cursor:pointer;
        }
        .msg{
            margin-top:12px;
            padding:10px;
            border-radius:8px;
            font-size:14px;
            text-align:center;
        }
        .error{
            background:#fee2e2;
            color:#991b1b;
        }
        .back{
            margin-top:12px;
            text-align:center;
        }
        .back a{
            font-size:13px;
            color:#2563eb;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Forgot Password</h2>
    <p>Enter your username and email</p>

    <?php if($msg): ?>
        <div class="msg <?= $type ?>"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post">
        <input name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <button name="send_otp">Send OTP</button>
    </form>

    <div class="back">
        <a href="login.php">← Back to Login</a>
    </div>
</div>

</body>
</html>
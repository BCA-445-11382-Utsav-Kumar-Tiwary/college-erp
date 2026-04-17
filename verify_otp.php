<?php
session_start();
require_once "config/db.php";

$msg = '';

if(isset($_POST['verify'])){

    $otp = trim($_POST['otp']);

    // 🔥 latest OTP fetch
    $res = mysqli_query($conn,"
        SELECT * FROM password_resets
        ORDER BY id DESC
        LIMIT 1
    ");

    $row = mysqli_fetch_assoc($res);

    if($row && $otp == $row['otp']){

        $_SESSION['otp_verified'] = true;
        $_SESSION['reset_email'] = $row['email'];

        header("Location: reset_password.php");
        exit;

    } else {
        $msg = "❌ Invalid OTP";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP | College ERP</title>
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
        p{margin-top:0;color:#64748b}
        input{
            width:100%;
            padding:12px;
            margin-top:14px;
            border-radius:10px;
            border:1px solid #cbd5e1;
            text-align:center;
            font-size:18px;
            letter-spacing:4px;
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
        .error{
            margin-top:12px;
            background:#fee2e2;
            color:#991b1b;
            padding:10px;
            border-radius:8px;
            font-size:14px;
            text-align:center;
        }
        .info{
            font-size:13px;
            color:#64748b;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Verify OTP</h2>
    <p class="info">Enter the 6-digit OTP sent to your email</p>

    <?php if($msg): ?>
        <div class="error"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post">
        <input name="otp" placeholder="------" maxlength="6" required>
        <button name="verify">Verify OTP →</button>
    </form>

</div>

</body>
</html>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* 🔐 SESSION SECURITY */
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict'
]);

session_start();
require_once "config/db.php";

/* ===== ALREADY LOGGED IN REDIRECT ===== */
if (isset($_SESSION['user_id'], $_SESSION['role'])) {

    header("Location: " . $_SESSION['role'] . "/dashboard.php");
    exit;
}

/* ===== LOGIN PROCESS ===== */
$error = '';

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    /* ===== FETCH USER (USERNAME OR EMAIL) ===== */
    $stmt = mysqli_prepare(
        $conn,
        "SELECT user_id, password, role FROM users WHERE username=? OR email=? LIMIT 1"
    );

    mysqli_stmt_bind_param($stmt, "ss", $username, $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    if ($res && mysqli_num_rows($res) === 1) {

        $user = mysqli_fetch_assoc($res);

        if (password_verify($password, $user['password'])) {

            /* 🔐 SESSION FIXATION PROTECTION */
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role']    = $user['role'];

            /* ✅ REDIRECT */
            header("Location: " . $user['role'] . "/dashboard.php");
            exit;

        } else {
            $error = "❌ Wrong password";
        }

    } else {
        $error = "❌ Username or Email not found";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login | College ERP</title>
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
        .login-box{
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
        }
        .forgot{
            text-align:right;
            margin-top:10px;
        }
        .forgot a{
            font-size:13px;
            color:#2563eb;
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>College ERP Kalyani University</h2>
    <p>Sign in to continue</p>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <input name="username" placeholder="Username or Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <!-- ✅ FORGOT PASSWORD LINK -->
        <div class="forgot">
            <a href="forgot_password.php">Forgot Password?</a>
        </div>

        <button name="login">Login →</button>
    </form>
</div>

</body>
</html>
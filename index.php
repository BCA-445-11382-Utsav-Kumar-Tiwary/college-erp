<?php
session_start();

/* AUTO REDIRECT */
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') header("Location: admin/dashboard.php");
    if ($_SESSION['role'] == 'teacher') header("Location: teacher/dashboard.php");
    if ($_SESSION['role'] == 'student') header("Location: student/dashboard.php");
    if ($_SESSION['role'] == 'parent') header("Location: parent/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>College ERP System</title>

<style>
body{
    margin:0;
    font-family:system-ui;
    background:#f8fafc;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    padding:15px 40px;
    background:#0f172a;
    color:#fff;
}
.navbar a{
    color:#fff;
    margin-left:20px;
    text-decoration:none;
}

/* HERO */
.hero{
    text-align:center;
    padding:80px 20px;
    background:linear-gradient(135deg,#1e3a8a,#2563eb);
    color:#fff;
}
.hero h1{font-size:40px;margin-bottom:10px;}
.hero p{opacity:.9;}
.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 25px;
    background:#fff;
    color:#000;
    border-radius:8px;
    text-decoration:none;
}

/* IMAGE SECTION */
.image-section{
    padding:50px;
}
.image-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}
.image-box{
    overflow:hidden;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}
.image-box img{
    width:100%;
    height:200px;
    object-fit:cover;
}

/* FOOTER */
.footer{
    background:#0f172a;
    color:#fff;
    text-align:center;
    padding:20px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h3>🎓 College ERP</h3>
    <div>
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="login.php">Login</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Welcome to University of Kalyani ERP System</h1>
    <p>Manage Students, Attendance, Results & Fees Easily</p>
    <a href="login.php" class="btn">Login Now →</a>
</div>

<!-- IMAGES SECTION -->
<div class="image-section">

    <h2 style="text-align:center;margin-bottom:30px;">
        Our Gallery
    </h2>

    <div class="image-grid">

        <div class="image-box">
            <img src="assets/images/student.jpg">
        </div>

        <div class="image-box">
            <img src="assets/images/teacher.jpg">
        </div>

        <div class="image-box">
            <img src="assets/images/gate.jpg">
        </div>

        <div class="image-box">
            <img src="assets/images/main.jpg">
        </div>

        <div class="image-box">
            <img src="assets/images/seminar.jpg">
        </div>

        <div class="image-box">
            <img src="assets/images/holi.jpg">
        </div>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 College ERP System | Developed by Utsav
</div>

</body>
</html>
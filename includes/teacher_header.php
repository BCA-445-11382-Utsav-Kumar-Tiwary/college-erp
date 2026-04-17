<?php
// teacher_header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* 🔐 prevent direct access */
if (!defined('INSIDE_TEACHER')) {
    die("Direct access not allowed");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teacher Panel | College ERP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- MAIN ERP CSS (SAME AS ADMIN) -->
    <link rel="stylesheet" href="../assets/css/erp_new.css">
    <link rel="stylesheet" href="../assets/css/teacher_css/teacher.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- ===== TOP BAR ===== -->
<div class="topbar">
    <div class="topbar-left">
        <button id="sidebarToggle" class="toggle-btn" type="button">
            <i class="fas fa-bars"></i>
        </button>
        <span class="brand-title">College Management System</span>
    </div>

    <div class="topbar-right">
        <i class="fas fa-chalkboard-teacher"></i>
        <span>Teacher</span>
    </div>
</div>

<!-- ===== MAIN WRAPPER START ===== -->
<div class="main-wrapper">
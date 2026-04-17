<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!defined('INSIDE_PARENT')) {
    die("Direct access not allowed");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Parent Panel | College ERP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- GLOBAL ERP CSS -->
    <link rel="stylesheet" href="/college_erp/assets/css/erp_new.css">

    <!-- PARENT OVERRIDE CSS (MOST IMPORTANT) -->
    <link rel="stylesheet" href="../assets/css/parent_css/parent.css">

    <!-- ICONS -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="parent-page">

<div class="topbar">
    <div class="topbar-left">
        <button id="sidebarToggle" class="toggle-btn" type="button">
            <i class="fas fa-bars"></i>
        </button>
        <span class="brand-title">College Management System</span>
    </div>

    <div class="topbar-right">
        <i class="fas fa-user-friends"></i>
        <span>Parent</span>
    </div>
</div>

<div class="parent-layout">
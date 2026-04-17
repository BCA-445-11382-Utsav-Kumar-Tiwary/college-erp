<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('INSIDE_STUDENT')) {
    die("Direct access not allowed");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Panel | College ERP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="../assets/css/erp_new.css">
    <link rel="stylesheet" href="/college_erp/assets/css/student_css/student_dashboard.css">
    <link rel="stylesheet" href="/college_erp/assets/css/student_css/student_result.css">
    <link rel="stylesheet" href="/college_erp/assets/css/student_css/student_attendance.css">
    <link rel="stylesheet" href="/college_erp/assets/css/student_css/student_attendance_report.css">
    <link rel="stylesheet" href="/college_erp/assets/css/student_css/student_fee.css">
    <link rel="stylesheet" href="/college_erp/assets/css/student_css/student_class_routine.css">
    <link rel="stylesheet" href="/college_erp/assets/css/student_css/student_notice.css">
    <link rel="stylesheet" href="/college_erp/assets/css/student_css/student_schedule.css">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="topbar">
    <div class="topbar-left">
        <button id="sidebarToggle" class="toggle-btn" type="button">
            <i class="fas fa-bars"></i>
        </button>
        <span class="brand-title">College Management System</span>
    </div>

    <div class="topbar-right">
        <i class="fas fa-user-friends"></i>
        <span>Student</span>
    </div>
</div>

<div class="main-wrapper">
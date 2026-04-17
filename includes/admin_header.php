<?php
// admin_header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* 🔐 prevent direct access */
if (!defined('INSIDE_ADMIN')) {
    die("Direct access not allowed");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | College ERP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- MAIN ERP CSS -->
    <link rel="stylesheet" href="/college_erp/assets/css/erp_new.css">
    <link rel="stylesheet" href="/college_erp/assets/css/teacher.css">
     <link rel="stylesheet" href="/college_erp/assets/css/admin_css/attendance_view.css">
       <link rel="stylesheet" href="/college_erp/assets/css/admin_css/view_exam.css">
         <link rel="stylesheet" href="/college_erp/assets/css/admin_css/add_exam.css">
         <link rel="stylesheet" href="/college_erp/assets/css/admin_css/add_exam_schedule.css">
            <link rel="stylesheet" href="/college_erp/assets/css/admin_css/view_exam_schedule.css">
          <link rel="stylesheet" href="/college_erp/assets/css/admin_css/edit_exam.css">
           <link rel="stylesheet" href="/college_erp/assets/css/admin_css/edit_exam_schedule.css">
                    <link rel="stylesheet" href="/college_erp/assets/css/admin_css/add_routine.css">
                    <link rel="stylesheet" href="/college_erp/assets/css/admin_css/edit_routine.css">
                     <link rel="stylesheet" href="/college_erp/assets/css/admin_css/view_fee.css">
                      <link rel="stylesheet" href="/college_erp/assets/css/admin_css/edit_fee.css">
                      <link rel="stylesheet" href="/college_erp/assets/css/admin_css/add_fee_structure.css">
                       <link rel="stylesheet" href="/college_erp/assets/css/admin_css/view_teacher.css">
                         <link rel="stylesheet" href="/college_erp/assets/css/admin_css/view_student.css">
                         <link rel="stylesheet" href="/college_erp/assets/css/admin_css/view_parent.css">
                         <link rel="stylesheet" href="/college_erp/assets/css/admin_css/add_course.css">
                         <link rel="stylesheet" href="/college_erp/assets/css/admin_css/view_course.css">
                         <link rel="stylesheet" href="/college_erp/assets/css/admin_css/add_subject.css">
                           <link rel="stylesheet" href="/college_erp/assets/css/admin_css/add_notice.css">
                           <link rel="stylesheet" href="/college_erp/assets/css/admin_css/edit_notice.css">
                            <link rel="stylesheet" href="/college_erp/assets/css/admin_css/edit_subject.css">
                                <link rel="stylesheet" href="/college_erp/assets/css/admin_css/edit_course.css">
                                 <link rel="stylesheet" href="/college_erp/assets/css/admin_css/edit_parent.css">
    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- ===== TOP BAR ===== -->
<div class="topbar">
    <div class="topbar-left">
        <!-- ✅ TOGGLE BUTTON (CONTENT AREA) -->
        <button id="sidebarToggle" class="toggle-btn" type="button">
            <i class="fas fa-bars"></i>
        </button>

        <span class="brand-title">College Management System</span>
    </div>

    <div class="topbar-right">
        <i class="fas fa-user-shield"></i>
        <span>Administrator</span>
    </div>
</div>

<!-- ===== MAIN WRAPPER START ===== -->
<div class="main-wrapper">
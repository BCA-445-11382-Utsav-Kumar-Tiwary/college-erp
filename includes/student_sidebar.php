<?php
if (!defined('INSIDE_STUDENT')) die('No direct access');
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <i class="fas fa-user-graduate"></i>
        <span>Student Panel</span>
    </div>

    <ul class="sidebar-menu">

        <!-- DASHBOARD -->
        <li>
            <a href="dashboard.php">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- EXAMS -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-file-alt"></i>
                <span>Exams</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="download_exam_schedule.php">Exam Schedule</a></li>
                <li><a href="my_result.php">My Result</a></li>
            </ul>
        </li>

        <!-- ATTENDANCE -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-calendar-check"></i>
                <span>Attendance</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="view_attendance.php">View Attendance</a></li>
                <li><a href="download_attendance.php">Attendance Report</a></li>
            </ul>
        </li>

        <!-- ROUTINE -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-table"></i>
                <span>Class Routine</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="student_class_routine.php">My Routine</a></li>
            </ul>
        </li>

        <!-- FEES -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-wallet"></i>
                <span>Fees</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="my_fees.php">My Fee</a></li>
            </ul>
        </li>

        <!-- NOTICES -->
        <li>
            <a href="view_notices.php">
                <i class="fas fa-bullhorn"></i>
                <span>Notices</span>
            </a>
        </li>

        <!-- LOGOUT -->
        <li>
            <a href="/college_erp/logout.php" class="logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>
</aside>
<?php
if (!defined('INSIDE_TEACHER')) die('No direct access');
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <i class="fas fa-graduation-cap"></i>
        <span>College ERP</span>
    </div>

    <ul class="sidebar-menu">

        <!-- DASHBOARD -->
        <li>
            <a href="dashboard.php">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="my_routine.php">
                <i class="fas fa-chart-line"></i>
                <span>My Routine</span>
            </a>
        </li>

        <!-- ATTENDANCE -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-calendar-check"></i>
                <span>Attendance</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="mark_attendance.php">Mark Attendance</a></li>
                <li><a href="view_attendance.php">View Attendance</a></li>
            </ul>
        </li>

        <!-- SUBJECTS -->
        <li>
            <a href="assigned_subjects.php">
                <i class="fas fa-book-open"></i>
                <span>My Subjects</span>
            </a>
        </li>

        <!-- MARKS -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-pen"></i>
                <span>Marks</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add_marks.php">Add Marks</a></li>
                <li><a href="view_marks.php">View Marks</a></li>
            </ul>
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
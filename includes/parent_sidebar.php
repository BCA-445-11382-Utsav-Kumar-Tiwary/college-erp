<?php
if (!defined('INSIDE_PARENT')) die('No direct access');
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <i class="fas fa-user-friends"></i>
        <span>Parent Panel</span>
    </div>

    <ul class="sidebar-menu">

        <!-- DASHBOARD -->
        <li>
            <a href="dashboard.php">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- MY CHILDREN -->
        <li>
            <a href="my_child.php">
                <i class="fas fa-user-graduate"></i>
                <span>My Children</span>
            </a>
        </li>

        <!-- ATTENDANCE (SUBMENU) -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-calendar-check"></i>
                <span>Attendance</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>

            <ul class="submenu">
                <li>
                    <a href="today_attendance.php">
                        <i class="fas fa-clock"></i>
                        Today Attendance
                    </a>
                </li>
                <li>
                    <a href="view_attendance.php">
                        <i class="fas fa-calendar-alt"></i>
                        Monthly Attendance
                    </a>
                </li>
                <li>
                    <a href="date_attendance.php">
                        <i class="fas fa-calendar-day"></i>
                        View Attendance
                    </a>
                </li>
            </ul>
        </li>

        <!-- RESULTS -->
        <li>
            <a href="view_result.php">
                <i class="fas fa-poll"></i>
                <span>Results</span>
            </a>
        </li>

        <!-- FEES -->
        <li>
            <a href="view_fees.php">
                <i class="fas fa-wallet"></i>
                <span>Fees</span>
            </a>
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
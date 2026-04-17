<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../login.php");
    exit;
}

define('INSIDE_PARENT', true);
include "../includes/parent_header.php";
include "../includes/parent_sidebar.php";
?>

<div class="main-content">

    <div class="parent-dashboard">

        <div class="parent-header">
            <h2>Parent Dashboard</h2>
            <p>Welcome 👋 Monitor your child’s academic progress</p>
        </div>

        <div class="parent-cards">

            <div class="parent-card blue">
                <div class="icon">👨‍👩‍👦</div>
                <h3>My Children</h3>
                <p>View student profile</p>
                <a href="my_child.php">View →</a>
            </div>

            <div class="parent-card green">
                <div class="icon">📊</div>
                <h3>Attendance</h3>
                <p>Check attendance status</p>
                <a href="view_attendance.php">View →</a>
            </div>

            <div class="parent-card purple">
                <div class="icon">📄</div>
                <h3>Results</h3>
                <p>View exam results</p>
                <a href="view_result.php">View →</a>
            </div>

            <div class="parent-card orange">
                <div class="icon">💰</div>
                <h3>Fees</h3>
                <p>Fee payment & dues</p>
                <a href="view_fees.php">View →</a>
            </div>

            <div class="parent-card blue">
                <div class="icon">📢</div>
                <h3>Notices</h3>
                <p>Important announcements</p>
                <a href="view_notices.php">View →</a>
            </div>

        </div>

    </div>

</div>

<?php include "../includes/parent_footer.php"; ?>
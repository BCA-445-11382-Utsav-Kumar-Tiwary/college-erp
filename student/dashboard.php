<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

define('INSIDE_STUDENT', true);

include "../includes/student_header.php";
include "../includes/student_sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Student Dashboard</h1>
        <p>Welcome 👋 Access your academic details easily</p>
    </div>

    <div class="dashboard-grid">

        <a href="my_result.php" class="dash-card blue">
            <i class="fas fa-chart-bar"></i>
            <h3>My Result</h3>
            <p>View semester wise results</p>
        </a>

        <a href="my_fees.php" class="dash-card green">
            <i class="fas fa-wallet"></i>
            <h3>My Fee</h3>
            <p>Fee details & payment status</p>
        </a>

        <a href="view_notices.php" class="dash-card orange">
            <i class="fas fa-bullhorn"></i>
            <h3>Notices</h3>
            <p>Important announcements</p>
        </a>

        <a href="download_exam_schedule.php" class="dash-card purple">
            <i class="fas fa-calendar-alt"></i>
            <h3>Exam Schedule</h3>
            <p>Upcoming exams timetable</p>
        </a>

        <a href="view_attendance.php" class="dash-card teal">
            <i class="fas fa-calendar-check"></i>
            <h3>Attendance</h3>
            <p>Subject-wise attendance</p>
        </a>

        <a href="download_attendance.php" class="dash-card red">
            <i class="fas fa-file-download"></i>
            <h3>Attendance Report</h3>
            <p>Download attendance PDF</p>
        </a>

        <a href="student_class_routine.php" class="dash-card dark">
            <i class="fas fa-table"></i>
            <h3>Class Routine</h3>
            <p>Weekly timetable</p>
        </a>

    </div>

</div>

<?php include "../includes/student_footer.php"; ?>
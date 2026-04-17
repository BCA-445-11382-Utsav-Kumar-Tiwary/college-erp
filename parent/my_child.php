<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===== FETCH PARENT + STUDENT ===== */
$q = mysqli_query($conn,"
    SELECT 
        s.student_id,
        s.name AS student_name,
        c.course_name,
        s.semester,
        s.batch
    FROM parents p
    JOIN students s ON s.student_id = p.student_id
    JOIN courses c ON c.course_id = s.course_id
    WHERE p.user_id = '$user_id'
");

if(mysqli_num_rows($q)==0){
    die("<h3>No child linked with this parent</h3>");
}

$student = mysqli_fetch_assoc($q);
$student_id = $student['student_id'];

/* ===== ATTENDANCE % ===== */
$att_q = mysqli_query($conn,"
    SELECT COUNT(*) AS total, SUM(status='Present') AS present
    FROM attendance
    WHERE student_id='$student_id'
");
$att = mysqli_fetch_assoc($att_q);
$attendance_percent = ($att['total']>0)
    ? round(($att['present']/$att['total'])*100,2)
    : 0;

/* ===== FEES ===== */
$fee_q = mysqli_query($conn,"
    SELECT SUM(total_amount) AS total_fee, SUM(paid_amount) AS paid_fee
    FROM fees
    WHERE student_id='$student_id'
");
$fee = mysqli_fetch_assoc($fee_q);
$total_fee = $fee['total_fee'] ?? 0;
$paid_fee  = $fee['paid_fee'] ?? 0;
$due_fee   = $total_fee - $paid_fee;

/* ===== RESULT STATUS ===== */
$res_q = mysqli_query($conn,"
    SELECT COUNT(*) AS published FROM exams WHERE result_published = 1
");
$res = mysqli_fetch_assoc($res_q);
$result_status = ($res['published']>0) ? "Available" : "Not Published";

/* ===== LAYOUT ===== */
define('INSIDE_PARENT', true);
include "../includes/parent_header.php";
include "../includes/parent_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/parent_my_child.css">

<div class="main-content">

    <div class="parent-my-child">

        <div class="pmc-header">
            <h2>👨‍👩‍👦 My Child</h2>
            <p>Complete academic overview of your child</p>
        </div>

        <!-- STUDENT DETAILS -->
        <div class="pmc-card">
            <h3>Student Details</h3>
            <div class="pmc-grid">
                <div><span>Student ID</span><strong><?= $student['student_id'] ?></strong></div>
                <div><span>Name</span><strong><?= htmlspecialchars($student['student_name']) ?></strong></div>
                <div><span>Course</span><strong><?= htmlspecialchars($student['course_name']) ?></strong></div>
                <div><span>Semester</span><strong><?= $student['semester'] ?></strong></div>
                <div><span>Batch</span><strong>Batch <?= $student['batch'] ?></strong></div>
            </div>
        </div>

        <!-- ACADEMIC SUMMARY -->
        <div class="pmc-card">
            <h3>Academic Summary</h3>
            <div class="pmc-grid">
                <div>
                    <span>Attendance</span>
                    <strong><?= $attendance_percent ?>%</strong>
                </div>

                <div>
                    <span>Fee Status</span>
                    <strong>₹<?= $paid_fee ?> / ₹<?= $total_fee ?></strong>
                    <small class="<?= ($due_fee>0)?'due':'clear' ?>">
                        Due: ₹<?= $due_fee ?>
                    </small>
                </div>

                <div>
                    <span>Result</span>
                    <span class="badge blue"><?= $result_status ?></span>
                </div>
            </div>
        </div>

        <!-- QUICK ACTIONS -->
        <div class="pmc-card">
            <h3>Quick Actions</h3>
            <div class="pmc-actions">
                <a href="view_attendance.php">📅 Attendance</a>
                <a href="view_fees.php">💰 Fees</a>
                <a href="view_result.php">📄 Result</a>
                <a href="view_notices.php">📢 Notices</a>
            </div>
        </div>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

    </div>

</div>

<?php include "../includes/parent_footer.php"; ?>
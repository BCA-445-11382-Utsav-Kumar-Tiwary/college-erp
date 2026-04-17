<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../login.php");
    exit;
}

/* ===== GET STUDENT ===== */
$user_id = $_SESSION['user_id'];

$p = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT s.student_id, s.course_id, s.semester, s.batch
    FROM parents p
    JOIN students s ON s.student_id = p.student_id
    WHERE p.user_id='$user_id'
"));

$student_id = $p['student_id'];
$course_id  = $p['course_id'];
$semester   = $p['semester'];
$batch      = $p['batch'];

/* ===== MONTH FILTER ===== */
$month = $_GET['month'] ?? date('Y-m');

$start_date = $month . "-01";
$end_date   = date("Y-m-t", strtotime($start_date));

/* ===== ROUTINE + ATTENDANCE ===== */
$data = mysqli_query($conn,"
    SELECT 
        sub.subject_name,
        COUNT(a.attendance_id) AS total_class,
        SUM(a.status='Present') AS present_class,
        SUM(a.status='Absent') AS absent_class
    FROM class_routine cr
    JOIN subjects sub ON sub.subject_id = cr.subject_id
    LEFT JOIN attendance a 
        ON a.subject_id = cr.subject_id
        AND a.student_id = '$student_id'
        AND a.date BETWEEN '$start_date' AND '$end_date'
    WHERE cr.course_id='$course_id'
    AND cr.semester='$semester'
    AND cr.batch='$batch'
    GROUP BY cr.subject_id
");

/* ===== LAYOUT ===== */
define('INSIDE_PARENT', true);
include "../includes/parent_header.php";
include "../includes/parent_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/parent_monthly_attendance.css">

<div class="main-content">
    <div class="monthly-box">

        <div class="page-header">
            <h2>📅 Monthly Attendance</h2>
            <p>Month wise attendance summary</p>
        </div>

        <!-- MONTH FILTER -->
        <form method="get" class="month-filter">
            <input type="month" name="month" value="<?= $month ?>">
            <button class="btn-primary">View</button>
        </form>

        <!-- TABLE -->
        <div class="card">
            <table class="attendance-table">
                <tr>
                    <th>Subject</th>
                    <th>Total Classes</th>
                    <th>Present</th>
                    <th>Absent</th>
                    <th>Attendance %</th>
                </tr>

                <?php if(mysqli_num_rows($data)>0){ 
                    while($r=mysqli_fetch_assoc($data)){ 
                        $total = $r['total_class'];
                        $present = $r['present_class'];
                        $percent = ($total>0) ? round(($present/$total)*100,2) : 0;
                ?>
                <tr>
                    <td><?= htmlspecialchars($r['subject_name']) ?></td>
                    <td><?= $total ?></td>
                    <td class="green"><?= $present ?></td>
                    <td class="red"><?= $r['absent_class'] ?></td>
                    <td><?= $percent ?>%</td>
                </tr>
                <?php }} else { ?>
                <tr>
                    <td colspan="5" class="no-data">No attendance data found</td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <a href="dashboard.php" class="btn-back">⬅ Back</a>

    </div>
</div>

<?php include "../includes/parent_footer.php"; ?>
<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===== GET STUDENT ===== */
$student_q = mysqli_query($conn,"
SELECT student_id 
FROM students 
WHERE user_id='$user_id'
LIMIT 1
");

$student = mysqli_fetch_assoc($student_q);
$student_id = $student['student_id'] ?? 0;

/* ===== DATE ===== */
$date = $_GET['date'] ?? date('Y-m-d');

/* ===== SUMMARY ===== */
$summary_q = mysqli_query($conn,"
SELECT
COUNT(*) total,
SUM(status='Present') present,
SUM(status='Absent') absent
FROM attendance
WHERE student_id='$student_id'
AND date='$date'
");

$summary = mysqli_fetch_assoc($summary_q);

$total   = $summary['total'] ?? 0;
$present = $summary['present'] ?? 0;
$absent  = $summary['absent'] ?? 0;

/* ===== TABLE ===== */
$data = mysqli_query($conn,"
SELECT sub.subject_name,a.status
FROM attendance a
JOIN subjects sub ON sub.subject_id=a.subject_id
WHERE a.student_id='$student_id'
AND a.date='$date'
");

/* ===== UI ===== */
define('INSIDE_STUDENT', true);
include "../includes/student_header.php";
include "../includes/student_sidebar.php";
?>

<link rel="stylesheet" href="/college_erp/assets/css/student_attendance.css">

<div class="main-content">

<div class="attendance-container">

<div class="attendance-header">
<h2>📅 My Attendance</h2>
<p>Date wise class attendance</p>
</div>

<!-- DATE FILTER -->
<form method="get" class="date-filter">
<input type="date" name="date" value="<?= $date ?>">
<button class="btn-primary">View</button>
</form>

<!-- SUMMARY CARDS -->
<div class="attendance-summary">

<div class="att-card total">
<h3><?= $total ?></h3>
<p>Total Classes</p>
</div>

<div class="att-card present">
<h3><?= $present ?></h3>
<p>Present</p>
</div>

<div class="att-card absent">
<h3><?= $absent ?></h3>
<p>Absent</p>
</div>

</div>

<!-- TABLE -->
<div class="attendance-card">
<table class="attendance-table">

<tr>
<th>Subject</th>
<th>Status</th>
</tr>

<?php if(mysqli_num_rows($data)>0){ 
while($r=mysqli_fetch_assoc($data)){ ?>

<tr>
<td><?= htmlspecialchars($r['subject_name']) ?></td>
<td class="<?= strtolower($r['status']) ?>">
<?= $r['status'] ?>
</td>
</tr>

<?php }} else { ?>

<tr>
<td colspan="2" class="no-data">
No attendance marked
</td>
</tr>

<?php } ?>

</table>
</div>

</div>
</div>

<?php include "../includes/student_footer.php"; ?>
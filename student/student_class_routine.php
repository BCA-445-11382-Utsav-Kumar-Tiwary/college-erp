<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

/* ===== FETCH STUDENT INFO ===== */
$student = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT course_id, semester, batch
FROM students
WHERE user_id='{$_SESSION['user_id']}'
"));

$course_id = $student['course_id'];
$semester  = $student['semester'];
$batch     = $student['batch'];

/* ===== FETCH ROUTINE ===== */
$routines = mysqli_query($conn,"
SELECT 
cr.day,
cr.time_from,
cr.time_to,
s.subject_name,
t.name AS teacher_name
FROM class_routine cr
JOIN subjects s ON s.subject_id = cr.subject_id
JOIN teachers t ON t.teacher_id = cr.teacher_id
WHERE cr.course_id='$course_id'
AND cr.semester='$semester'
AND cr.batch='$batch'
ORDER BY cr.time_from
");

/* ===== FORMAT ===== */
$days = ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
$timetable = [];

while ($r = mysqli_fetch_assoc($routines)) {

$time = date("h:i A", strtotime($r['time_from'])) . " - " .
date("h:i A", strtotime($r['time_to']));

$timetable[$time][$r['day']] =
$r['subject_name']."<br><small>".$r['teacher_name']."</small>";
}

/* ===== ERP UI ===== */
define('INSIDE_STUDENT', true);
include "../includes/student_header.php";
include "../includes/student_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/student_routine.css">

<div class="main-content">

<div class="routine-container">

<div class="page-header">
<h2>📘 My Weekly Class Routine</h2>
<p>Course: <?= $course_id ?> | Semester: <?= $semester ?> | Batch: <?= $batch ?></p>
</div>

<div class="routine-card">

<div class="table-responsive">

<table class="routine-table">

<thead>
<tr>
<th>Time</th>
<?php foreach($days as $d): ?>
<th><?= $d ?></th>
<?php endforeach; ?>
</tr>
</thead>

<tbody>

<?php if(count($timetable)>0): ?>

<?php foreach($timetable as $time=>$row): ?>
<tr>

<td class="time-col"><?= $time ?></td>

<?php foreach($days as $d): ?>
<td>
<?= $row[$d] ?? '<span class="empty">—</span>' ?>
</td>
<?php endforeach; ?>

</tr>
<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="7" class="no-data">
No routine available
</td>
</tr>

<?php endif; ?>

</tbody>

</table>

</div>
</div>

</div>

</div>

<?php include "../includes/student_footer.php"; ?>
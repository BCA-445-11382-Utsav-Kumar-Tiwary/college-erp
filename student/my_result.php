<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= FETCH STUDENT ================= */
$student_q = mysqli_query($conn, "
    SELECT student_id, name
    FROM students
    WHERE user_id = '$user_id'
");

if (mysqli_num_rows($student_q) == 0) {
    die("<h3>Student record not found.</h3>");
}

$student = mysqli_fetch_assoc($student_q);
$student_id   = $student['student_id'];
$student_name = $student['name'];

/* ================= FETCH RESULT ================= */
$result_q = mysqli_query($conn, "
    SELECT 
        s.subject_name,
        m.marks_obtained,
        100 AS max_marks,
        e.exam_name
    FROM marks m
    JOIN subjects s ON s.subject_id = m.subject_id
    JOIN exams e ON e.exam_id = m.exam_id
    WHERE 
        m.student_id = '$student_id'
        AND e.result_published = 1
    ORDER BY s.subject_name
");

define('INSIDE_STUDENT', true);
include "../includes/student_header.php";
include "../includes/student_sidebar.php";
?>

<link rel="stylesheet" href="/college_erp/assets/css/student_result.css">

<div class="main-content">

<div class="result-container">

<div class="result-top no-print">
    <h2>📄 My Result</h2>
    <button class="print-btn" onclick="window.print()">🖨 Print / Download</button>
</div>

<div class="result-card">

<div class="result-header">
    <h2>College Examination Result</h2>
    <p>Official Result Sheet</p>
</div>

<div class="student-info">
    <p><b>Student ID:</b> <?= $student_id ?></p>
    <p><b>Name:</b> <?= htmlspecialchars($student_name) ?></p>
</div>

<?php if (mysqli_num_rows($result_q) == 0): ?>

<div class="no-result">
No result declared yet
</div>

<?php else: ?>

<div class="table-responsive">
<table class="result-table">

<thead>
<tr>
<th>Subject</th>
<th>Marks</th>
<th>Max Marks</th>
</tr>
</thead>

<tbody>

<?php 
$total = 0;
$max_total = 0;

while ($row = mysqli_fetch_assoc($result_q)):
$total += $row['marks_obtained'];
$max_total += $row['max_marks'];
?>

<tr>
<td><?= htmlspecialchars($row['subject_name']) ?></td>
<td><?= $row['marks_obtained'] ?></td>
<td><?= $row['max_marks'] ?></td>
</tr>

<?php endwhile; ?>

<tr class="total-row">
<td>Total</td>
<td><?= $total ?></td>
<td><?= $max_total ?></td>
</tr>

</tbody>
</table>
</div>

<?php
$percentage = ($max_total>0) ? round(($total/$max_total)*100,2) : 0;
$status = ($percentage >= 40) ? "PASS" : "FAIL";
?>

<div class="result-summary <?= strtolower($status) ?>">
<h3><?= $status ?></h3>
<p><?= $percentage ?> %</p>
</div>

<?php endif; ?>

</div>
</div>
</div>

<?php include "../includes/student_footer.php"; ?>
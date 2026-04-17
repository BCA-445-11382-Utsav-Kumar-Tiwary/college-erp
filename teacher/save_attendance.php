<?php
session_start();
include "../config/db.php";

/* ---------- AUTH CHECK ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: ../login.php");
    exit;
}

$teacher_id = $_SESSION['teacher_id'];

/* ---------- FILTER VALUES ---------- */
$course_id  = $_GET['course_id']  ?? '';
$semester   = $_GET['semester']   ?? '';
$batch      = $_GET['batch']      ?? '';
$subject_id = $_GET['subject_id'] ?? '';
$date       = $_GET['date']       ?? '';

/* ---------- LOAD COURSES ---------- */
$courses = mysqli_query($conn,"SELECT * FROM courses");

/* ---------- LOAD SUBJECTS (teacher wise) ---------- */
$subjects = [];
if ($course_id && $semester && $batch) {
    $subjects = mysqli_query($conn,"
        SELECT * FROM subjects
        WHERE teacher_id='$teacher_id'
        AND course_id='$course_id'
        AND semester='$semester'
        AND batch='$batch'
    ");
}

/* ---------- LOAD ATTENDANCE ---------- */
$attendance = [];
if ($course_id && $semester && $batch && $subject_id) {

    $date_filter = "";
    if ($date) {
        $date_filter = "AND a.date='$date'";
    }

    $attendance = mysqli_query($conn,"
        SELECT 
            a.date,
            s.student_id,
            s.name AS student_name,
            sub.subject_name,
            a.status
        FROM attendance a
        JOIN students s ON a.student_id = s.student_id
        JOIN subjects sub ON a.subject_id = sub.subject_id
        WHERE sub.teacher_id='$teacher_id'
        AND sub.course_id='$course_id'
        AND sub.semester='$semester'
        AND sub.batch='$batch'
        AND a.subject_id='$subject_id'
        $date_filter
        ORDER BY a.date DESC
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <style>
        table{border-collapse:collapse;width:100%;}
        th,td{border:1px solid #000;padding:6px;text-align:center;}
    </style>
</head>
<body>

<h2>View Attendance</h2>

<!-- 🔙 Back Button -->
<button onclick="window.location.href='dashboard.php'">⬅ Back to Dashboard</button>
<hr>

<!-- ================= FILTER FORM ================= -->
<form method="get">

Course:
<select name="course_id" required>
    <option value="">Select Course</option>
    <?php while($c=mysqli_fetch_assoc($courses)){ ?>
        <option value="<?= $c['course_id'] ?>" <?= $course_id==$c['course_id']?'selected':'' ?>>
            <?= $c['course_name'] ?>
        </option>
    <?php } ?>
</select>

Semester:
<select name="semester" required>
    <option value="">Semester</option>
    <?php for($i=1;$i<=6;$i++){ ?>
        <option value="<?= $i ?>" <?= $semester==$i?'selected':'' ?>><?= $i ?></option>
    <?php } ?>
</select>

Batch:
<select name="batch" required>
    <option value="">Batch</option>
    <option value="1" <?= $batch==1?'selected':'' ?>>Batch 1</option>
    <option value="2" <?= $batch==2?'selected':'' ?>>Batch 2</option>
    <option value="3" <?= $batch==3?'selected':'' ?>>Batch 3</option>
</select>

Subject:
<select name="subject_id" required>
    <option value="">Select Subject</option>
    <?php if ($subjects) while($s=mysqli_fetch_assoc($subjects)){ ?>
        <option value="<?= $s['subject_id'] ?>" <?= $subject_id==$s['subject_id']?'selected':'' ?>>
            <?= $s['subject_name'] ?>
        </option>
    <?php } ?>
</select>

Date (optional):
<input type="date" name="date" value="<?= $date ?>">

<button type="submit">View Attendance</button>

</form>

<hr>

<!-- ================= ATTENDANCE LIST ================= -->
<?php if ($attendance && mysqli_num_rows($attendance) > 0) { ?>

<table>
<tr>
    <th>Date</th>
    <th>Student ID</th>
    <th>Student Name</th>
    <th>Subject</th>
    <th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($attendance)){ ?>
<tr>
    <td><?= $row['date'] ?></td>
    <td><?= $row['student_id'] ?></td>
    <td><?= $row['student_name'] ?></td>
    <td><?= $row['subject_name'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>
<?php } ?>

</table>

<?php } elseif ($course_id && $semester && $batch && $subject_id) { ?>
    <p><b>No attendance records found.</b></p>
<?php } ?>

</body>
</html>
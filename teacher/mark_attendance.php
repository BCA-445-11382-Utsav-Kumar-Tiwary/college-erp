<?php
session_start();
define('INSIDE_TEACHER', true);
require_once "../config/db.php";

/* ================= AUTH ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

/* ================= TEACHER ID ================= */
if (isset($_SESSION['teacher_id'])) {
    $teacher_id = $_SESSION['teacher_id'];
} else {
    $uid = $_SESSION['user_id'];
    $tq = mysqli_query($conn,"SELECT teacher_id FROM teachers WHERE user_id='$uid' LIMIT 1");
    if (mysqli_num_rows($tq) === 1) {
        $t = mysqli_fetch_assoc($tq);
        $teacher_id = $t['teacher_id'];
        $_SESSION['teacher_id'] = $teacher_id;
    } else {
        die("Teacher not linked");
    }
}

/* ================= FILTERS ================= */
$course_id  = $_GET['course_id']  ?? '';
$semester   = $_GET['semester']   ?? '';
$batch      = $_GET['batch']      ?? '';
$subject_id = $_GET['subject_id'] ?? '';
$date       = $_GET['date']       ?? date('Y-m-d');

/* ================= COURSES ================= */
$courses = mysqli_query($conn, "SELECT * FROM courses");

/* ================= SUBJECTS ================= */
$subjects = null;

if ($course_id && $semester && $batch) {

    $subjects = mysqli_query($conn,"
        SELECT DISTINCT s.subject_id, s.subject_name
        FROM class_routine r
        JOIN subjects s ON s.subject_id = r.subject_id
        WHERE r.teacher_id='$teacher_id'
        AND r.course_id='$course_id'
        AND r.semester='$semester'
        AND r.batch='$batch'
    ");

    // 🔥 FALLBACK (IMPORTANT FIX)
    if (mysqli_num_rows($subjects) == 0) {
        $subjects = mysqli_query($conn,"
            SELECT subject_id, subject_name
            FROM subjects
            WHERE course_id='$course_id'
            AND semester='$semester'
            AND batch='$batch'
            AND teacher_id='$teacher_id'
        ");
    }
}

/* ================= STUDENTS ================= */
$students = null;

if ($course_id && $semester && $batch && $subject_id) {
    $students = mysqli_query($conn,"
        SELECT * FROM students
        WHERE course_id='$course_id'
        AND semester='$semester'
        AND batch='$batch'
    ");
}

/* ================= SAVE ATTENDANCE ================= */
$msg = '';

if (isset($_POST['save_attendance'])) {

    foreach ($_POST['status'] as $sid => $status) {

        $check = mysqli_query($conn,"
            SELECT attendance_id FROM attendance
            WHERE student_id='$sid'
            AND subject_id='$subject_id'
            AND date='$date'
        ");

        if (mysqli_num_rows($check) == 0) {
            mysqli_query($conn,"
                INSERT INTO attendance (student_id, subject_id, date, status)
                VALUES ('$sid','$subject_id','$date','$status')
            ");
        } else {
            mysqli_query($conn,"
                UPDATE attendance
                SET status='$status'
                WHERE student_id='$sid'
                AND subject_id='$subject_id'
                AND date='$date'
            ");
        }
    }

    $msg = "Attendance saved successfully";
}

/* ================= LAYOUT ================= */
include "../includes/teacher_header.php";
include "../includes/teacher_sidebar.php";
?>

<div class="main-content">
<div class="teacher-page">

<h1>Mark Attendance</h1>
<p>Attendance is loaded strictly from routine</p>

<?php if($msg){ ?>
    <div class="alert-success"><?= $msg ?></div>
<?php } ?>

<form method="get" class="card-form">

<select name="course_id" required>
<option value="">Course</option>
<?php while($c=mysqli_fetch_assoc($courses)){ ?>
<option value="<?= $c['course_id'] ?>" <?= $course_id==$c['course_id']?'selected':'' ?>>
<?= $c['course_name'] ?>
</option>
<?php } ?>
</select>

<select name="semester" required>
<option value="">Semester</option>
<?php for($i=1;$i<=8;$i++){ ?>
<option value="<?= $i ?>" <?= $semester==$i?'selected':'' ?>>Sem <?= $i ?></option>
<?php } ?>
</select>

<select name="batch" required>
<option value="">Batch</option>
<option value="1" <?= $batch==1?'selected':'' ?>>Batch 1</option>
<option value="2" <?= $batch==2?'selected':'' ?>>Batch 2</option>
<option value="3" <?= $batch==3?'selected':'' ?>>Batch 3</option>
</select>

<input type="date" name="date" value="<?= $date ?>">

<button class="btn-primary">Load Subjects</button>
</form>

<?php if ($subjects && mysqli_num_rows($subjects)>0) { ?>
<form method="get" class="card-form">

<input type="hidden" name="course_id" value="<?= $course_id ?>">
<input type="hidden" name="semester" value="<?= $semester ?>">
<input type="hidden" name="batch" value="<?= $batch ?>">
<input type="hidden" name="date" value="<?= $date ?>">

<select name="subject_id" required>
<option value="">Select Subject</option>
<?php while($s=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?= $s['subject_id'] ?>" <?= $subject_id==$s['subject_id']?'selected':'' ?>>
<?= $s['subject_name'] ?>
</option>
<?php } ?>
</select>

<button class="btn-primary">Load Students</button>
</form>
<?php } ?>

<?php if ($students && mysqli_num_rows($students)>0) { ?>
<form method="post">

<table class="data-table">
<tr><th>ID</th><th>Name</th><th>Status</th></tr>

<?php while($st=mysqli_fetch_assoc($students)){ ?>
<tr>
<td><?= $st['student_id'] ?></td>
<td><?= $st['name'] ?></td>
<td>
<label><input type="radio" name="status[<?= $st['student_id'] ?>]" value="Present" checked> Present</label>
<label><input type="radio" name="status[<?= $st['student_id'] ?>]" value="Absent"> Absent</label>
</td>
</tr>
<?php } ?>

</table>

<button name="save_attendance" class="btn-success">Save Attendance</button>
</form>
<?php } ?>

<a href="dashboard.php" class="btn-back">⬅ Back</a>

</div>
</div>

<?php include "../includes/teacher_footer.php"; ?>
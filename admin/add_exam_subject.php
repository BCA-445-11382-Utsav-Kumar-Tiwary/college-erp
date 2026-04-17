<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== FETCH DATA ===== */
$courses  = mysqli_query($conn, "SELECT course_id, course_name FROM courses");
$exams    = mysqli_query($conn, "SELECT exam_id, exam_name FROM exams");
$subjects = mysqli_query($conn, "SELECT subject_id, subject_name FROM subjects");

/* ===== ADD SCHEDULE ===== */
if (isset($_POST['add_schedule'])) {

    $course_id  = $_POST['course_id'];
    $semester   = $_POST['semester'];
    $exam_id    = $_POST['exam_id'];
    $subject_id = $_POST['subject_id'];
    $batch      = $_POST['batch'];
    $exam_date  = $_POST['exam_date'];
    $exam_time  = $_POST['exam_time'];

    mysqli_query($conn, "
        INSERT INTO exam_schedule
        (course_id, semester, exam_id, subject_id, batch, exam_date, exam_time)
        VALUES
        ('$course_id','$semester','$exam_id','$subject_id','$batch','$exam_date','$exam_time')
    ");

    header("Location: view_exam_schedule.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Exam Schedule | College ERP</title>

    <!-- ✅ SAME CSS USED EVERYWHERE -->
    <link rel="stylesheet" href="../assets/css/erp.css">
</head>
<body>

<!-- ✅ SIDEBAR (NO CHANGE) -->
<?php include "admin_sidebar.php"; ?>

<!-- ✅ MAIN CONTENT -->
<div class="main-content">

    <!-- ✅ HEADER WITH TOGGLE -->
    <div class="header">
        <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
        <h2>Add Exam Schedule</h2>
    </div>

    <!-- ✅ PAGE CONTENT -->
    <div class="card" style="max-width:700px;">

        <form method="post">

            <label>Course</label>
            <select name="course_id" required>
                <option value="">Select Course</option>
                <?php while($c=mysqli_fetch_assoc($courses)){ ?>
                    <option value="<?= $c['course_id'] ?>"><?= $c['course_name'] ?></option>
                <?php } ?>
            </select>

            <label>Semester</label>
            <select name="semester" required>
                <?php for($i=1;$i<=6;$i++) echo "<option value='$i'>Semester $i</option>"; ?>
            </select>

            <label>Exam</label>
            <select name="exam_id" required>
                <option value="">Select Exam</option>
                <?php while($e=mysqli_fetch_assoc($exams)){ ?>
                    <option value="<?= $e['exam_id'] ?>"><?= $e['exam_name'] ?></option>
                <?php } ?>
            </select>

            <label>Subject</label>
            <select name="subject_id" required>
                <option value="">Select Subject</option>
                <?php while($s=mysqli_fetch_assoc($subjects)){ ?>
                    <option value="<?= $s['subject_id'] ?>"><?= $s['subject_name'] ?></option>
                <?php } ?>
            </select>

            <label>Batch</label>
            <select name="batch" required>
                <option value="1">Batch 1</option>
                <option value="2">Batch 2</option>
                <option value="3">Batch 3</option>
            </select>

            <label>Exam Date</label>
            <input type="date" name="exam_date" required>

            <label>Exam Time</label>
            <input type="time" name="exam_time" required>

            <br><br>
            <button type="submit" name="add_schedule">Add Schedule</button>

        </form>
    </div>
</div>

<!-- ✅ SAME JS FILE (SIDEBAR + DROPDOWN WORKS) -->
<script src="../assets/js/erp.js"></script>

</body>
</html>
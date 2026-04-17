<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$error = "";
$success = "";

/* ===== FETCH DATA ===== */
$courses  = mysqli_query($conn, "SELECT course_id, course_name FROM courses");
$exams    = mysqli_query($conn, "SELECT exam_id, exam_name FROM exams");
$subjects = mysqli_query($conn, "SELECT subject_id, subject_name FROM subjects");

/* ===== ADD EXAM SCHEDULE ===== */
if (isset($_POST['add_schedule'])) {

    $course_id  = intval($_POST['course_id']);
    $semester   = intval($_POST['semester']);
    $exam_id    = intval($_POST['exam_id']);
    $subject_id = intval($_POST['subject_id']);
    $batch      = intval($_POST['batch']);
    $exam_date  = $_POST['exam_date'];
    $exam_time  = $_POST['exam_time'];

    if (!$course_id || !$semester || !$exam_id || !$subject_id || !$batch || !$exam_date || !$exam_time) {
        $error = "All fields are required";
    } else {

        $chk = mysqli_query($conn, "
            SELECT schedule_id 
            FROM exam_schedule 
            WHERE course_id='$course_id'
              AND semester='$semester'
              AND exam_id='$exam_id'
              AND subject_id='$subject_id'
              AND batch='$batch'
        ");

        if (mysqli_num_rows($chk) > 0) {
            $error = "This exam schedule already exists";
        } else {

            $stmt = $conn->prepare("
                INSERT INTO exam_schedule
                (course_id, semester, exam_id, subject_id, batch, exam_date, exam_time)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "iiiisss",
                $course_id,
                $semester,
                $exam_id,
                $subject_id,
                $batch,
                $exam_date,
                $exam_time
            );

            if ($stmt->execute()) {
                $success = "Exam schedule added successfully";
            } else {
                $error = "Database error while adding schedule";
            }
        }
    }
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-add-exam.css">

<div class="main-content">

<div class="erp-form-container">

    <div class="erp-page-header">
        <h1>Add Exam Schedule</h1>
        <a href="view_exam_schedule.php" class="erp-btn-light">← Back to Schedule</a>
    </div>

    <?php if ($error): ?>
        <div class="erp-alert erp-alert-error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="erp-alert erp-alert-success">
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <div class="erp-card">

        <form method="post" class="erp-form-grid">

            <div class="erp-form-group">
                <label>Course</label>
                <select name="course_id" required>
                    <option value="">Select Course</option>
                    <?php while ($c = mysqli_fetch_assoc($courses)): ?>
                        <option value="<?= $c['course_id'] ?>">
                            <?= htmlspecialchars($c['course_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="erp-form-group">
                <label>Semester</label>
                <select name="semester" required>
                    <?php for ($i = 1; $i <= 8; $i++): ?>
                        <option value="<?= $i ?>">Semester <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="erp-form-group">
                <label>Exam</label>
                <select name="exam_id" required>
                    <option value="">Select Exam</option>
                    <?php while ($e = mysqli_fetch_assoc($exams)): ?>
                        <option value="<?= $e['exam_id'] ?>">
                            <?= htmlspecialchars($e['exam_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="erp-form-group">
                <label>Subject</label>
                <select name="subject_id" required>
                    <option value="">Select Subject</option>
                    <?php while ($s = mysqli_fetch_assoc($subjects)): ?>
                        <option value="<?= $s['subject_id'] ?>">
                            <?= htmlspecialchars($s['subject_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="erp-form-group">
                <label>Batch</label>
                <select name="batch" required>
                    <option value="">Select Batch</option>
                    <option value="1">Batch 1</option>
                    <option value="2">Batch 2</option>
                    <option value="3">Batch 3</option>
                </select>
            </div>

            <div class="erp-form-group">
                <label>Exam Date</label>
                <input type="date" name="exam_date" required>
            </div>

            <div class="erp-form-group">
                <label>Exam Time</label>
                <input type="time" name="exam_time" required>
            </div>

            <div class="erp-form-actions">
                <button type="submit" name="add_schedule" class="erp-btn-primary">
                    Add Exam Schedule
                </button>

                <a href="dashboard.php" class="erp-btn-light">
                    Back Dashboard
                </a>
            </div>

        </form>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
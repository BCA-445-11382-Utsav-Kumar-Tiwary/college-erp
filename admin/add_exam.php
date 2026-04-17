<?php
session_start();
require_once "../config/db.php";

/* ===== ADMIN CHECK ===== */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== ADD EXAM ===== */
if (isset($_POST['add_exam'])) {

    $exam_name = $_POST['exam_name'];
    $course_id = $_POST['course_id'];
    $semester  = $_POST['semester'];
    $exam_date = $_POST['exam_date'];

    mysqli_query($conn, "
        INSERT INTO exams (exam_name, course_id, semester, exam_date)
        VALUES ('$exam_name','$course_id','$semester','$exam_date')
    ");

    $msg = "Exam added successfully";
}

/* ===== COURSES ===== */
$courses = mysqli_query($conn, "
    SELECT course_id, course_name FROM courses
");

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-add-exam.css">

<div class="main-content">

    <div class="erp-page-header">
        <h1>Add Exam</h1>
        <a href="view_exam.php" class="erp-btn-light">← View Exams</a>
    </div>

    <?php if (!empty($msg)): ?>
        <div class="erp-alert-success"><?= $msg ?></div>
    <?php endif; ?>

    <div class="erp-card">
        <form method="post" class="erp-form">

            <div class="erp-form-group">
                <label>Exam Name</label>
                <input type="text"
                       name="exam_name"
                       placeholder="Mid Sem / End Sem"
                       required>
            </div>

            <div class="erp-form-group">
                <label>Course</label>
                <select name="course_id" required>
                    <option value="">-- Select Course --</option>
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
                    <option value="">-- Select Semester --</option>
                    <?php for ($i = 1; $i <= 6; $i++): ?>
                        <option value="<?= $i ?>">Semester <?= $i ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="erp-form-group">
                <label>Exam Date</label>
                <input type="date" name="exam_date" required>
            </div>

            <div class="erp-form-actions">
                <button type="submit" name="add_exam" class="erp-btn-primary">
                    <i class="fas fa-plus"></i> Add Exam
                </button>

                <a href="dashboard.php" class="erp-btn-light">
                    Back to Dashboard
                </a>
            </div>

        </form>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
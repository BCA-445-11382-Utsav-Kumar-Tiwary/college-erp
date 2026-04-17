<?php
session_start();
require_once "../config/db.php";

/* ===== ADMIN CHECK ===== */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== GET EXAM ID ===== */
if (!isset($_GET['exam_id'])) {
    echo "Exam ID not provided";
    exit;
}

$exam_id = intval($_GET['exam_id']);

/* ===== FETCH EXAM DATA ===== */
$exam = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM exams WHERE exam_id='$exam_id'
"));

if (!$exam) {
    echo "Exam not found";
    exit;
}

/* ===== COURSES ===== */
$courses = mysqli_query($conn, "
    SELECT course_id, course_name FROM courses
");

/* ===== UPDATE EXAM ===== */
if (isset($_POST['update_exam'])) {

    $exam_name = $_POST['exam_name'];
    $course_id = $_POST['course_id'];
    $semester  = $_POST['semester'];
    $exam_date = $_POST['exam_date'];

    mysqli_query($conn, "
        UPDATE exams SET
            exam_name='$exam_name',
            course_id='$course_id',
            semester='$semester',
            exam_date='$exam_date'
        WHERE exam_id='$exam_id'
    ");

    header("Location: view_exam.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<!-- =========================
     MAIN CONTENT
========================= -->
<div class="main-content">

    <div class="page-header">
        <h1>Edit Exam</h1>
        <a href="view_exam.php" class="btn-secondary">← Back to Exam List</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="post" class="erp-form">

                <div class="form-group">
                    <label>Exam Name</label>
                    <input type="text"
                           name="exam_name"
                           value="<?= htmlspecialchars($exam['exam_name']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <select name="course_id" required>
                        <?php while ($c = mysqli_fetch_assoc($courses)): ?>
                            <option value="<?= $c['course_id'] ?>"
                                <?= ($c['course_id'] == $exam['course_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['course_name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Semester</label>
                    <select name="semester" required>
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <option value="<?= $i ?>"
                                <?= ($exam['semester'] == $i) ? 'selected' : '' ?>>
                                Semester <?= $i ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Exam Date</label>
                    <input type="date"
                           name="exam_date"
                           value="<?= $exam['exam_date'] ?>"
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update_exam" class="btn-primary">
                        <i class="fas fa-save"></i> Update Exam
                    </button>

                    <a href="dashboard.php" class="btn-light">
                        Back to Dashboard
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= FETCH DATA ================= */
$courses  = mysqli_query($conn, "SELECT course_id, course_name FROM courses");
$teachers = mysqli_query($conn, "SELECT teacher_id, name FROM teachers");

/* ================= ADD SUBJECT ================= */
if (isset($_POST['add_subject'])) {

    $subject_name = $_POST['subject_name'];
    $course_id    = $_POST['course_id'];
    $semester     = $_POST['semester'];
    $batch        = $_POST['batch'];
    $teacher_id   = $_POST['teacher_id']; // ✅ NEW

    mysqli_query($conn,"
        INSERT INTO subjects
        (subject_name, course_id, semester, batch, teacher_id)
        VALUES
        ('$subject_name','$course_id','$semester','$batch','$teacher_id')
    ");

    header("Location: view_subjects.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/add_subject.css">

<div class="main-content">
<div class="add-subject-page">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <h1>Add Subject</h1>
        <a href="view_subjects.php" class="btn-secondary">← Back</a>
    </div>

    <!-- CARD -->
    <div class="subject-card">
        <form method="post">

            <div class="form-grid">

                <div class="form-group">
                    <label>Subject Name</label>
                    <input type="text" name="subject_name" required>
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <select name="course_id" required>
                        <option value="">Select Course</option>
                        <?php while($c = mysqli_fetch_assoc($courses)): ?>
                            <option value="<?= $c['course_id'] ?>">
                                <?= htmlspecialchars($c['course_name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Semester</label>
                    <select name="semester" required>
                        <?php for($i=1;$i<=6;$i++): ?>
                            <option value="<?= $i ?>">Semester <?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Batch</label>
                    <select name="batch" required>
                        <option value="1">Batch 1</option>
                        <option value="2">Batch 2</option>
                        <option value="3">Batch 3</option>
                    </select>
                </div>

                <!-- ✅ NEW: TEACHER DROPDOWN -->
                <div class="form-group">
                    <label>Assign Teacher</label>
                    <select name="teacher_id" required>
                        <option value="">Select Teacher</option>
                        <?php while($t = mysqli_fetch_assoc($teachers)): ?>
                            <option value="<?= $t['teacher_id'] ?>">
                                <?= htmlspecialchars($t['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

            </div>

            <!-- ACTIONS -->
            <div class="form-actions">
                <button type="submit" name="add_subject" class="btn-save">
                    ➕ Add Subject
                </button>
                <a href="view_subjects.php" class="btn-cancel">
                    Cancel
                </a>
            </div>

        </form>
    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
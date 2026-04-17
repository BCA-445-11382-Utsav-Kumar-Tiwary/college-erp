<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= ID CHECK ================= */
if (!isset($_GET['id'])) {
    header("Location: view_courses.php");
    exit;
}

$id = intval($_GET['id']);

/* ================= FETCH COURSE ================= */
$course = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM courses WHERE course_id=$id")
);

if (!$course) {
    die("Course not found");
}

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {

    $course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $duration    = mysqli_real_escape_string($conn, $_POST['duration']);

    mysqli_query($conn,"
        UPDATE courses SET
        course_name='$course_name',
        duration='$duration'
        WHERE course_id=$id
    ");

    header("Location: view_courses.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-edit-course.css">

<div class="main-content">
<div class="edit-course-page">

    <div class="page-header">
        <h1>Edit Course</h1>
        <a href="view_courses.php" class="btn-secondary">← Back</a>
    </div>

    <div class="edit-course-card">

        <form method="post" class="edit-course-form">

            <div class="form-group">
                <label>Course Name</label>
                <input type="text"
                       name="course_name"
                       value="<?= htmlspecialchars($course['course_name']) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Duration (Years)</label>
                <input type="number"
                       name="duration"
                       value="<?= htmlspecialchars($course['duration']) ?>"
                       required>
            </div>

            <div class="form-actions">
                <button type="submit" name="update" class="btn-save">
                    💾 Update Course
                </button>

                <a href="view_courses.php" class="btn-cancel">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
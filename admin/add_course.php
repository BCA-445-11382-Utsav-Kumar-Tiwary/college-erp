<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== ADD COURSE LOGIC ===== */
if (isset($_POST['add'])) {

    $course_name = mysqli_real_escape_string($conn, $_POST['course_name']);
    $duration    = mysqli_real_escape_string($conn, $_POST['duration']);

    mysqli_query(
        $conn,
        "INSERT INTO courses (course_name, duration)
         VALUES ('$course_name', '$duration')"
    );

    header("Location: view_courses.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-course-add.css">

<div class="main-content">
<div class="admin-course-add-page">

    <div class="page-header">
        <h1>Add Course</h1>
    </div>

    <div class="course-card">

        <h2>Course Details</h2>

        <form method="post">

            <div class="form-group">
                <label>Course Name</label>
                <input
                    type="text"
                    name="course_name"
                    placeholder="e.g. BCA, B.Tech, MBA"
                    required
                >
            </div>

            <div class="form-group">
                <label>Duration (Years)</label>
                <input
                    type="number"
                    name="duration"
                    placeholder="e.g. 3"
                    required
                >
            </div>

            <div class="form-actions">
                <button class="btn-save" name="add">➕ Add Course</button>
                <a href="view_courses.php" class="btn-cancel">Cancel</a>
            </div>

        </form>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
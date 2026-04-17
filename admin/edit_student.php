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
    header("Location: view_students.php");
    exit;
}

$id = $_GET['id'];

/* ================= FETCH STUDENT ================= */
$student_q = mysqli_query($conn, "SELECT * FROM students WHERE student_id='$id'");
$s = mysqli_fetch_assoc($student_q);
if (!$s) die("Student not found");

/* ================= FETCH COURSES ================= */
$courses = mysqli_query($conn, "SELECT * FROM courses");

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {
    $name      = $_POST['name'];
    $course_id = $_POST['course_id'];
    $semester  = $_POST['semester'];
    $batch     = $_POST['batch'];
    $gender    = $_POST['gender'];
    $email     = $_POST['email'];
    $mobile    = $_POST['mobile'];

    mysqli_query($conn, "
        UPDATE students SET
            name='$name',
            course_id='$course_id',
            semester='$semester',
            batch='$batch',
            gender='$gender',
            email='$email',
            mobile='$mobile'
        WHERE student_id='$id'
    ");

    header("Location: view_students.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<!-- ✅ PAGE OFFSET START -->
<div class="page-offset">

    <div class="main-content">

        <div class="card edit-student-card">
            <h2>✏️ Edit Student</h2>

            <form method="post" class="edit-form">

                <div class="form-row">
                    <div class="form-group">
                        <label>Student Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($s['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Course</label>
                        <select name="course_id" required>
                            <?php while($c=mysqli_fetch_assoc($courses)){ ?>
                                <option value="<?= $c['course_id'] ?>"
                                    <?= $c['course_id']==$s['course_id']?'selected':'' ?>>
                                    <?= htmlspecialchars($c['course_name']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Semester</label>
                        <select name="semester" required>
                            <?php for($i=1;$i<=8;$i++){ ?>
                                <option value="<?= $i ?>" <?= $s['semester']==$i?'selected':'' ?>>
                                    Semester <?= $i ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Batch</label>
                        <select name="batch" required>
                            <option value="1" <?= $s['batch']==1?'selected':'' ?>>Batch 1</option>
                            <option value="2" <?= $s['batch']==2?'selected':'' ?>>Batch 2</option>
                            <option value="3" <?= $s['batch']==3?'selected':'' ?>>Batch 3</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option <?= $s['gender']=='Male'?'selected':'' ?>>Male</option>
                            <option <?= $s['gender']=='Female'?'selected':'' ?>>Female</option>
                            <option <?= $s['gender']=='Other'?'selected':'' ?>>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Mobile</label>
                        <input type="text" name="mobile" value="<?= htmlspecialchars($s['mobile']) ?>">
                    </div>
                </div>

                <div class="form-group full">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($s['email']) ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" name="update" class="btn-primary">💾 Update Student</button>
                    <a href="view_students.php" class="btn-light">Cancel</a>
                </div>

            </form>
        </div>

    </div>
</div>
<!-- ✅ PAGE OFFSET END -->

<?php include "../includes/admin_footer.php"; ?>
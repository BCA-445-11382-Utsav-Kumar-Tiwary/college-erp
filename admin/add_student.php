<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = "";

/* ================= ADD STUDENT ================= */
if (isset($_POST['add'])) {

    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $student_id = trim($_POST['student_id']);
    $name       = trim($_POST['name']);
    $email      = trim($_POST['email']);
    $mobile     = trim($_POST['mobile']);

    $course_id  = $_POST['course_id'];
    $batch      = trim($_POST['batch']);
    $semester   = trim($_POST['semester']);
    $dob        = $_POST['dob'];
    $gender     = $_POST['gender'];

    if (!$username || !$student_id || !$name || !$course_id) {
        $msg = "❌ Required fields missing";
    } else {

        /* ===== CHECK DUPLICATE USERNAME ===== */
        $checkUser = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        
        if (mysqli_num_rows($checkUser) > 0) {
            $msg = "❌ Username already exists";
        }

        /* ===== CHECK DUPLICATE STUDENT ID ===== */
        elseif (mysqli_num_rows(mysqli_query($conn, "SELECT * FROM students WHERE student_id='$student_id'")) > 0) {
            $msg = "❌ Student ID already exists";
        }

        else {

            /* INSERT USER */
            $u = mysqli_query($conn,"
                INSERT INTO users (username,password,role)
                VALUES ('$username','$password','student')
            ");

            if ($u) {

                $uid = mysqli_insert_id($conn);

                /* INSERT STUDENT */
                $s = mysqli_query($conn,"
                    INSERT INTO students
                    (student_id,user_id,name,email,mobile,course_id,batch,semester,dob,gender)
                    VALUES
                    ('$student_id','$uid','$name','$email','$mobile','$course_id','$batch','$semester','$dob','$gender')
                ");

                if ($s) {
                    $msg = "✅ Student added successfully";
                } else {
                    $msg = "❌ Student insert error: " . mysqli_error($conn);
                }

            } else {
                $msg = "❌ User insert error: " . mysqli_error($conn);
            }
        }
    }
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<div class="main-content page-offset">

    <div class="page-header">
        <h1>Add Student</h1>
        <a href="view_students.php" class="btn-secondary">← Back</a>
    </div>

    <?php if ($msg): ?>
        <div class="alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">

            <form method="post" class="form-grid">

                <!-- STUDENT ID -->
                <div class="form-group">
                    <label>Student ID</label>
                    <input type="text" name="student_id" required pattern="[0-9]+" title="Only numbers allowed">
                </div>

                <!-- NAME -->
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required pattern="[A-Za-z ]+" title="Only letters allowed">
                </div>

                <!-- COURSE -->
                <div class="form-group">
                    <label>Select Course</label>
                    <select name="course_id" required>
                        <option value="">-- Select Course --</option>
                        <?php
                        $courses = mysqli_query($conn, "SELECT * FROM courses");
                        while($c = mysqli_fetch_assoc($courses)){
                            echo "<option value='{$c['course_id']}'>{$c['course_name']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- BATCH -->
                <div class="form-group">
                    <label>Batch</label>
                    <input type="text" name="batch" pattern="[0-9]+" title="Only numbers allowed">
                </div>

                <!-- SEMESTER -->
                <div class="form-group">
                    <label>Semester</label>
                    <input type="text" name="semester" pattern="[0-9]+" title="Only numbers allowed">
                </div>

                <!-- DOB -->
                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob">
                </div>

                <!-- GENDER -->
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <!-- MOBILE -->
                <div class="form-group">
                    <label>Mobile</label>
                    <input type="text" name="mobile" pattern="[0-9]{10}" maxlength="10">
                </div>

                <!-- EMAIL -->
                <div class="form-group full">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>

                <!-- LOGIN -->
                <div class="section-title full">Login Credentials</div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required pattern="[A-Za-z0-9_]{4,20}">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required minlength="6">
                </div>

                <div class="form-actions full">
                    <button type="submit" name="add" class="btn-primary">➕ Add Student</button>
                    <a href="view_students.php" class="btn-light">Cancel</a>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
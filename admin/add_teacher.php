<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = "";

/* ================= ADD TEACHER ================= */
if (isset($_POST['add'])) {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $teacher_id = $_POST['teacher_id'];
    $name       = $_POST['name'];
    $department = $_POST['department'];
    $email      = $_POST['email'];
    $mobile     = $_POST['mobile'];

    $u = mysqli_query($conn,"
        INSERT INTO users (username,password,role)
        VALUES ('$username','$password','teacher')
    ");

    if ($u) {
        $uid = mysqli_insert_id($conn);

        mysqli_query($conn,"
            INSERT INTO teachers
            (teacher_id,user_id,name,department,email,mobile)
            VALUES
            ('$teacher_id','$uid','$name','$department','$email','$mobile')
        ");

        $msg = "Teacher added successfully";
    } else {
        $msg = "Error: ".mysqli_error($conn);
    }
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<!-- =========================
     MAIN CONTENT
========================= -->
<div class="main-content page-offset">

    <div class="page-header">
        <h1>Add Teacher</h1>
        <a href="view_teachers.php" class="btn-secondary">← Back</a>
    </div>

    <?php if ($msg): ?>
        <div class="alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">

            <form method="post" class="form-grid">

                <div class="form-group">
                    <label>Teacher ID</label>
                    <input type="text" name="teacher_id" required>
                </div>

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="department">
                </div>

                <div class="form-group">
                    <label>Mobile</label>
                    <input type="text" name="mobile">
                </div>

                <div class="form-group full">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>

                <div class="section-title full">Login Credentials</div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-actions full">
                    <button type="submit" name="add" class="btn-primary">
                        ➕ Add Teacher
                    </button>
                    <a href="view_teachers.php" class="btn-light">Cancel</a>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
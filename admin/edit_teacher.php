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
    header("Location: view_teachers.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

/* ================= FETCH TEACHER ================= */
$q = mysqli_query($conn, "SELECT * FROM teachers WHERE teacher_id='$id'");
$t = mysqli_fetch_assoc($q);

if (!$t) {
    echo "Teacher not found";
    exit;
}

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {

    $name       = $_POST['name'];
    $department = $_POST['department'];
    $email      = $_POST['email'];
    $mobile     = $_POST['mobile'];

    mysqli_query($conn,"
        UPDATE teachers SET
            name='$name',
            department='$department',
            email='$email',
            mobile='$mobile'
        WHERE teacher_id='$id'
    ");

    header("Location: view_teachers.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<style>
/* only page specific – global CSS touch nahi */
.form-card{
    max-width:700px;
    margin:0 auto;
}
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
}
.form-group{
    display:flex;
    flex-direction:column;
}
.form-group label{
    font-size:14px;
    margin-bottom:6px;
    font-weight:500;
}
.form-group input{
    padding:10px;
    border:1px solid #d1d5db;
    border-radius:6px;
}
.full{
    grid-column:1 / -1;
}
.actions{
    margin-top:20px;
    display:flex;
    gap:10px;
}
</style>

<!-- =========================
     MAIN CONTENT
========================= -->
<div class="main-content">

    <div class="page-header">
        <h1>Edit Teacher</h1>
        <a href="view_teachers.php" class="btn-secondary">← Back</a>
    </div>

    <div class="card form-card">
        <div class="card-body">

            <form method="post">

                <div class="form-grid">

                    <div class="form-group full">
                        <label>Full Name</label>
                        <input type="text"
                               name="name"
                               value="<?= htmlspecialchars($t['name']) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Department</label>
                        <input type="text"
                               name="department"
                               value="<?= htmlspecialchars($t['department']) ?>">
                    </div>

                    <div class="form-group">
                        <label>Mobile</label>
                        <input type="text"
                               name="mobile"
                               value="<?= htmlspecialchars($t['mobile']) ?>">
                    </div>

                    <div class="form-group full">
                        <label>Email</label>
                        <input type="email"
                               name="email"
                               value="<?= htmlspecialchars($t['email']) ?>">
                    </div>

                </div>

                <div class="actions">
                    <button type="submit" name="update" class="btn-primary">
                        💾 Update Teacher
                    </button>
                    <a href="view_teachers.php" class="btn-light">
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
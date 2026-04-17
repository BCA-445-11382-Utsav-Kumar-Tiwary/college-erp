<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";

/* ===== FETCH COURSES ===== */
$courses = mysqli_query($conn,"SELECT course_id, course_name FROM courses");

$msg = "";

/* ===== SAVE FEE STRUCTURE ===== */
if (isset($_POST['save_fee'])) {

    $course_id = $_POST['course_id'];
    $semester  = $_POST['semester'];
    $batch     = $_POST['batch'];
    $total_fee = $_POST['total_fee'];

    $check = mysqli_query($conn,"
        SELECT * FROM fee_structure
        WHERE course_id='$course_id'
        AND semester='$semester'
        AND batch='$batch'
    ");

    if (mysqli_num_rows($check) > 0) {
        $msg = "Fee structure already exists for this batch";
    } else {
        mysqli_query($conn,"
            INSERT INTO fee_structure
            (course_id, semester, batch, total_fee)
            VALUES
            ('$course_id','$semester','$batch','$total_fee')
        ");
        $msg = "Fee structure added successfully";
    }
}
?>

<link rel="stylesheet" href="../assets/css/admin-fee-structure.css">

<div class="main-content">
<div class="erp-container">

<h1 class="erp-page-title">Set Fee Structure</h1>

<div class="erp-card">

<?php if ($msg): ?>
<div class="<?= str_contains($msg,'already') ? 'erp-alert-error' : 'erp-alert-success' ?>">
<?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<form method="post" class="erp-form-grid">

<div class="erp-form-group">
<label>Course</label>
<select name="course_id" required>
<option value="">Select Course</option>
<?php while($c=mysqli_fetch_assoc($courses)){ ?>
<option value="<?= $c['course_id'] ?>">
<?= htmlspecialchars($c['course_name']) ?>
</option>
<?php } ?>
</select>
</div>

<div class="erp-form-group">
<label>Semester</label>
<select name="semester" required>
<?php for($i=1;$i<=6;$i++){ ?>
<option value="<?= $i ?>">Semester <?= $i ?></option>
<?php } ?>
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
<label>Total Fee (₹)</label>
<input type="number" name="total_fee" required placeholder="Enter total fee">
</div>

<div class="erp-form-actions">
<button type="submit" name="save_fee" class="erp-btn-primary">
Save Fee Structure
</button>

<a href="dashboard.php" class="erp-btn-light">
Back to Dashboard
</a>
</div>

</form>

</div>
</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
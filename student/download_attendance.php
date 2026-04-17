<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===== FETCH STUDENT ===== */
$stu_q = mysqli_query($conn,"
    SELECT student_id, name
    FROM students
    WHERE user_id='$user_id'
");

if(mysqli_num_rows($stu_q)==0){
    die("Student not found");
}

$student = mysqli_fetch_assoc($stu_q);
$student_id = $student['student_id'];
$name = $student['name'];

/* ===== DOWNLOAD ===== */
if(isset($_POST['download'])){

    $month = $_POST['month'];
    $year  = $_POST['year'];

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=attendance_{$month}_{$year}.csv");

    $out = fopen("php://output", "w");

    fputcsv($out, ["Student Name", $name]);
    fputcsv($out, ["Month", "$month-$year"]);
    fputcsv($out, []);
    fputcsv($out, ["Date", "Status"]);

    $q = mysqli_query($conn,"
        SELECT date, status
        FROM attendance
        WHERE student_id='$student_id'
        AND MONTH(date)='$month'
        AND YEAR(date)='$year'
        ORDER BY date
    ");

    while($r=mysqli_fetch_assoc($q)){
        fputcsv($out, [$r['date'], $r['status']]);
    }

    fclose($out);
    exit;
}

/* ===== UI ===== */
define('INSIDE_STUDENT', true);
include "../includes/student_header.php";
include "../includes/student_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/student_download_attendance.css">

<div class="main-content">

<div class="download-container">

<div class="page-header">
<h2>📥 Download Attendance</h2>
<p>Download monthly attendance report</p>
</div>

<div class="download-card">

<form method="post">

<div class="form-group">
<label>Select Month</label>
<select name="month" required>
<?php for($m=1;$m<=12;$m++){ ?>
<option value="<?= $m ?>">
<?= date("F", mktime(0,0,0,$m,1)) ?>
</option>
<?php } ?>
</select>
</div>

<div class="form-group">
<label>Select Year</label>
<select name="year" required>
<?php for($y=date('Y');$y>=2020;$y--){ ?>
<option value="<?= $y ?>"><?= $y ?></option>
<?php } ?>
</select>
</div>

<button class="download-btn" name="download">
⬇ Download Attendance CSV
</button>

</form>

</div>

<a href="view_attendance.php" class="back-btn">
← Back to Attendance
</a>

</div>

</div>

<?php include "../includes/student_footer.php"; ?>
<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ===== FETCH PARENT + STUDENT ===== */
$pq = mysqli_query($conn,"
    SELECT p.parent_id, p.name AS parent_name,
           s.student_id, s.name AS student_name
    FROM parents p
    JOIN students s ON s.student_id = p.student_id
    WHERE p.user_id = '$user_id'
");

if(mysqli_num_rows($pq)==0){
    die("Parent / Student mapping not found");
}

$data = mysqli_fetch_assoc($pq);
$student_id   = $data['student_id'];
$student_name = $data['student_name'];
$parent_name  = $data['parent_name'];

/* ===== DOWNLOAD ===== */
if(isset($_POST['download'])){

    $month = $_POST['month'];
    $year  = $_POST['year'];

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=attendance_{$student_name}_{$month}_{$year}.csv");

    $out = fopen("php://output", "w");

    // Header info
    fputcsv($out, ["Parent Name", $parent_name]);
    fputcsv($out, ["Student Name", $student_name]);
    fputcsv($out, ["Month", date("F", mktime(0,0,0,$month,1))." $year"]);
    fputcsv($out, []);

    // Table header
    fputcsv($out, ["Date", "Status"]);

    $aq = mysqli_query($conn,"
        SELECT date, status
        FROM attendance
        WHERE student_id='$student_id'
        AND MONTH(date)='$month'
        AND YEAR(date)='$year'
        ORDER BY date
    ");

    while($r=mysqli_fetch_assoc($aq)){
        fputcsv($out, [$r['date'], $r['status']]);
    }

    fclose($out);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Download Attendance</title>
<style>
body{font-family:Arial}
.card{
    width:420px;
    padding:20px;
    border:1px solid #ccc;
    border-radius:8px;
}
select,button{
    width:100%;
    padding:10px;
    margin-top:10px;
}
button{
    background:#16a34a;
    color:#fff;
    border:none;
    font-size:16px;
    cursor:pointer;
}
</style>
</head>
<body>

<h2>Student Attendance Download</h2>

<p>
<b>Parent:</b> <?= htmlspecialchars($parent_name) ?><br>
<b>Student:</b> <?= htmlspecialchars($student_name) ?>
</p>

<div class="card">
<form method="post">

<label>Select Month</label>
<select name="month" required>
<?php for($m=1;$m<=12;$m++){ ?>
    <option value="<?= $m ?>"><?= date("F", mktime(0,0,0,$m,1)) ?></option>
<?php } ?>
</select>

<label>Select Year</label>
<select name="year" required>
<?php for($y=date('Y');$y>=2020;$y--){ ?>
    <option value="<?= $y ?>"><?= $y ?></option>
<?php } ?>
</select>

<button name="download">⬇ Download Attendance</button>

</form>
</div>

<br>
<a href="dashboard.php">← Back</a>

</body>
</html>
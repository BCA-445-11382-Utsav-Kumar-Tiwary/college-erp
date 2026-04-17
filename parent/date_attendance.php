<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../login.php");
    exit;
}

/* ===== LAYOUT ===== */
define('INSIDE_PARENT', true);
include "../includes/parent_header.php";
include "../includes/parent_sidebar.php";

$user_id = $_SESSION['user_id'];
$selected_date = $_GET['date'] ?? date('Y-m-d');

/* ===== STUDENT ===== */
$p = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT s.student_id, s.name
    FROM parents p
    JOIN students s ON s.student_id=p.student_id
    WHERE p.user_id='$user_id'
"));
$student_id = $p['student_id'];

/* ===== ATTENDANCE BY DATE ===== */
$q = mysqli_query($conn,"
    SELECT a.status, sub.subject_name
    FROM attendance a
    JOIN subjects sub ON sub.subject_id=a.subject_id
    WHERE a.student_id='$student_id'
    AND a.date='$selected_date'
");

$total = mysqli_num_rows($q);
$present = 0;
$absent = 0;
$data = [];

while($r=mysqli_fetch_assoc($q)){
    $data[] = $r;
    if($r['status']=='Present') $present++;
    if($r['status']=='Absent')  $absent++;
}
?>

<link rel="stylesheet" href="../assets/css/parent_attendance.css">

<div class="main-content">
<div class="attendance-page">

    <div class="page-header">
        <h2>📅 Attendance by Date</h2>
        <p>Select a date to view attendance</p>
    </div>

    <!-- DATE PICKER -->
    <form method="get" class="date-form">
        <input type="date" name="date" value="<?= $selected_date ?>">
        <button class="btn-primary">View</button>
    </form>

    <!-- SUMMARY -->
    <div class="summary-grid">
        <div class="summary-card">
            <span>Total Classes</span>
            <strong><?= $total ?></strong>
        </div>
        <div class="summary-card green">
            <span>Present</span>
            <strong><?= $present ?></strong>
        </div>
        <div class="summary-card red">
            <span>Absent</span>
            <strong><?= $absent ?></strong>
        </div>
    </div>

    <?php if($absent>0): ?>
        <div class="alert alert-danger">
            ⚠ Absent in <?= $absent ?> class(es) on this date.
        </div>
    <?php endif; ?>

    <!-- TABLE -->
    <div class="card">
        <h3>Subject-wise Attendance</h3>

        <?php if($total>0): ?>
        <table class="attendance-table">
            <tr>
                <th>Subject</th>
                <th>Status</th>
            </tr>
            <?php foreach($data as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['subject_name']) ?></td>
                <td>
                    <span class="badge <?= strtolower($row['status']) ?>">
                        <?= $row['status'] ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php else: ?>
            <p class="no-data">No attendance found for this date.</p>
        <?php endif; ?>
    </div>

</div>
</div>

<?php include "../includes/parent_footer.php"; ?>
<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: ../login.php");
    exit;
}

/* ================= ERP LAYOUT ================= */
define('INSIDE_PARENT', true);
include "../includes/parent_header.php";
include "../includes/parent_sidebar.php";

/* ================= GET CHILD ================= */
$user_id = $_SESSION['user_id'];

$pq = mysqli_query($conn,"
    SELECT 
        s.student_id,
        s.name,
        s.course_id,
        s.semester,
        s.batch
    FROM parents p
    JOIN students s ON s.student_id = p.student_id
    WHERE p.user_id = '$user_id'
");

if (mysqli_num_rows($pq) != 1) {
    die("Child not linked with this parent");
}

$student = mysqli_fetch_assoc($pq);
$student_id = $student['student_id'];

/* ================= DATE & DAY ================= */
$today_date = date('Y-m-d');
$today_day  = date('l');

/* ================= ROUTINE + ATTENDANCE ================= */
$q = mysqli_query($conn,"
    SELECT 
        cr.time_from,
        cr.time_to,
        sub.subject_name,
        a.status
    FROM class_routine cr
    JOIN subjects sub 
        ON sub.subject_id = cr.subject_id
    LEFT JOIN attendance a 
        ON a.student_id = '$student_id'
        AND a.subject_id = cr.subject_id
        AND a.date = '$today_date'
    WHERE cr.course_id = '{$student['course_id']}'
      AND cr.semester  = '{$student['semester']}'
      AND cr.batch     = '{$student['batch']}'
      AND cr.day       = '$today_day'
    ORDER BY cr.time_from
");

/* ================= COUNT ================= */
$total = $present = $absent = 0;
$data = [];

while ($r = mysqli_fetch_assoc($q)) {
    $total++;
    if ($r['status'] === 'Present') $present++;
    if ($r['status'] === 'Absent')  $absent++;
    $data[] = $r;
}
?>

<!-- ================= MAIN CONTENT ================= -->
<div class="main-content">

    <div class="parent-dashboard">

        <div class="parent-header">
            <h2>📅 Today's Attendance</h2>
            <p><?= date('d M Y') ?> (<?= $today_day ?>)</p>
        </div>

        <!-- SUMMARY -->
        <div class="summary">

            <div class="box">
                <h3><?= $total ?></h3>
                <span>Total Classes</span>
            </div>

            <div class="box">
                <h3><?= $present ?></h3>
                <span>Present</span>
            </div>

            <div class="box">
                <h3><?= $absent ?></h3>
                <span>Absent</span>
            </div>

            <div class="box">
                <h3><?= $total>0 ? round(($present/$total)*100,2) : 0 ?>%</h3>
                <span>Attendance %</span>
            </div>

        </div>

        <!-- TABLE -->
        <div class="card">
            <table class="erp-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Subject</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($total == 0) { ?>
                    <tr>
                        <td colspan="3" style="text-align:center">
                            No classes scheduled today
                        </td>
                    </tr>
                <?php } ?>

                <?php foreach ($data as $r) { ?>
                <tr>
                    <td>
                        <?= date("h:i A",strtotime($r['time_from'])) ?>
                        -
                        <?= date("h:i A",strtotime($r['time_to'])) ?>
                    </td>
                    <td><?= htmlspecialchars($r['subject_name']) ?></td>
                    <td>
                        <?php if ($r['status'] === 'Present') { ?>
                            <span class="badge present">Present</span>
                        <?php } elseif ($r['status'] === 'Absent') { ?>
                            <span class="badge absent">Absent</span>
                        <?php } else { ?>
                            <span class="badge not-marked">Not Marked</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>

                </tbody>
            </table>
        </div>

        <a href="dashboard.php" class="btn-back">⬅ Back to Dashboard</a>

    </div>

</div>

<?php include "../includes/parent_footer.php"; ?>
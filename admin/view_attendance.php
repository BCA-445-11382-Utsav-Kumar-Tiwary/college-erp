<?php
session_start();
define('INSIDE_ADMIN', true);
include "../config/db.php";

/* ---------- ADMIN AUTH ---------- */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ---------- FILTER VALUES ---------- */
$student_id = $_GET['student_id'] ?? '';
$month      = $_GET['month'] ?? '';
$year       = $_GET['year'] ?? '';

$q = null;
$total = 0;
$present = 0;
$percentage = 0;

/* ---------- FETCH ATTENDANCE ---------- */
if ($student_id && $month && $year) {

    $from_date = "$year-$month-01";
    $to_date   = date("Y-m-t", strtotime($from_date));

    $q = mysqli_query($conn, "
        SELECT 
            a.date,
            a.status,
            sub.subject_name
        FROM attendance a
        JOIN subjects sub ON sub.subject_id = a.subject_id
        WHERE a.student_id = '$student_id'
        AND a.date BETWEEN '$from_date' AND '$to_date'
        ORDER BY a.date
    ");

    if ($q && mysqli_num_rows($q) > 0) {
        $total = mysqli_num_rows($q);

        while ($tmp = mysqli_fetch_assoc($q)) {
            if ($tmp['status'] === 'Present') {
                $present++;
            }
        }

        mysqli_data_seek($q, 0);
        $percentage = round(($present / $total) * 100, 2);
    }
}

/* ---------- UI INCLUDES ---------- */
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-attendance.css">

<div class="main-content">

    <h2>📅 Monthly Attendance Report</h2>

    <!-- FILTER CARD -->
    <div class="card">
        <form method="get" class="filter-grid">

            <div>
                <label>Student Roll No</label>
                <input type="number" name="student_id"
                       value="<?= htmlspecialchars($student_id) ?>" required>
            </div>

            <div>
                <label>Month</label>
                <select name="month" required>
                    <option value="">Select</option>
                    <?php for($m=1;$m<=12;$m++){ ?>
                        <option value="<?= $m ?>" <?= ($month==$m)?'selected':'' ?>>
                            <?= date('F', mktime(0,0,0,$m,1)) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div>
                <label>Year</label>
                <input type="number" name="year"
                       value="<?= htmlspecialchars($year) ?>" required>
            </div>

            <div class="btn-wrap">
                <button class="btn-primary">View Report</button>
            </div>

        </form>
    </div>

<?php if ($q && mysqli_num_rows($q) > 0) { ?>

    <!-- REPORT CARD -->
    <div class="card">

        <div id="printArea">

            <h3 class="center">Attendance Report</h3>

            <p class="center muted">
                Student ID: <?= htmlspecialchars($student_id) ?> |
                <?= date('F', mktime(0,0,0,$month,1)) ?> <?= $year ?>
            </p>

            <table class="table">
                <tr>
                    <th>Date</th>
                    <th>Subject</th>
                    <th>Status</th>
                </tr>

                <?php while($row = mysqli_fetch_assoc($q)){ ?>
                <tr>
                    <td><?= date("d M Y", strtotime($row['date'])) ?></td>
                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                    <td class="<?= strtolower($row['status']) ?>">
                        <?= $row['status'] ?>
                    </td>
                </tr>
                <?php } ?>
            </table>

            <div class="summary">
                <div>Total Classes<br><b><?= $total ?></b></div>
                <div>Present<br><b><?= $present ?></b></div>
                <div>Absent<br><b><?= $total - $present ?></b></div>
                <div>Attendance %<br><b><?= $percentage ?>%</b></div>
            </div>

        </div>

        <div class="actions no-print">
            <button onclick="window.print()" class="btn-secondary">🖨 Print</button>
            <a href="dashboard.php" class="btn-secondary">⬅ Back</a>
        </div>

    </div>

<?php } elseif ($student_id && $month && $year) { ?>

    <div class="card">
        <p class="center muted">No attendance found.</p>
    </div>

<?php } ?>

</div>

<?php include "../includes/admin_footer.php"; ?>
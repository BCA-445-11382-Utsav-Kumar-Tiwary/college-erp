<?php
session_start();
define('INSIDE_TEACHER', true);
include "../config/db.php";

/* ================= AUTH CHECK ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

/* ================= TEACHER ID FIX ================= */
if (isset($_SESSION['teacher_id'])) {
    $teacher_id = $_SESSION['teacher_id'];
} else {
    $uid = $_SESSION['user_id'];
    $tq = mysqli_query($conn,
        "SELECT teacher_id FROM teachers WHERE user_id='$uid' LIMIT 1"
    );
    if (mysqli_num_rows($tq) === 1) {
        $t = mysqli_fetch_assoc($tq);
        $teacher_id = $t['teacher_id'];
        $_SESSION['teacher_id'] = $teacher_id;
    } else {
        die("Teacher record not linked with user");
    }
}

/* ================= FILTERS ================= */
$student_id = $_GET['student_id'] ?? '';
$from_date  = $_GET['from_date'] ?? '';
$to_date    = $_GET['to_date'] ?? '';
$today      = date('Y-m-d');

/* ================= LAYOUT INCLUDES ================= */
include "../includes/teacher_header.php";
include "../includes/teacher_sidebar.php";
?>

<div class="main-content">
    <div class="teacher-page">

        <!-- PAGE HEADER -->
        <div class="teacher-header">
            <h1>View Attendance</h1>
            <p>Date wise attendance report</p>
        </div>

        <!-- FILTER FORM -->
        <form method="get" class="card-form">
            <input type="number" name="student_id"
                   placeholder="Student ID"
                   value="<?= htmlspecialchars($student_id) ?>" required>

            <input type="date" name="from_date"
                   value="<?= htmlspecialchars($from_date) ?>" required>

            <input type="date" name="to_date"
                   value="<?= htmlspecialchars($to_date) ?>" required>

            <button type="submit" class="btn-primary">
                View Attendance
            </button>
        </form>

        <?php
        if ($student_id && $from_date && $to_date) {

            $stmt = $conn->prepare("
                SELECT 
                    a.attendance_id,
                    s.student_id,
                    s.name AS student_name,
                    sub.subject_name,
                    DATE(a.date) as date,
                    a.status
                FROM attendance a
                JOIN students s ON a.student_id = s.student_id
                JOIN subjects sub ON a.subject_id = sub.subject_id
                WHERE s.student_id = ?
                  AND DATE(a.date) BETWEEN ? AND ?
                ORDER BY a.date DESC
            ");

            $stmt->bind_param(
                "iss",
                $student_id,
                $from_date,
                $to_date
            );

            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
        ?>

        <!-- PRINT AREA -->
        <div id="printArea">

            <h3 class="report-title">Attendance Report</h3>
            <p class="report-meta">
                Student ID: <b><?= htmlspecialchars($student_id) ?></b> |
                From: <b><?= htmlspecialchars($from_date) ?></b> |
                To: <b><?= htmlspecialchars($to_date) ?></b>
            </p>

            <table class="data-table">
                <thead>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>

                <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['student_id'] ?></td>
                    <td><?= $row['student_name'] ?></td>
                    <td><?= $row['subject_name'] ?></td>
                    <td><?= $row['date'] ?></td>
                    <td>
                        <span class="<?= $row['status']=='Present' ? 'status-present' : 'status-absent' ?>">
                            <?= $row['status'] ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($row['date'] == $today) { ?>
                            <a href="edit_attendance.php?id=<?= $row['attendance_id'] ?>"
                               class="btn-edit">Edit</a>
                        <?php } else { ?>
                            <span class="locked">Locked</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>

        </div>

        <button onclick="window.print()" class="btn-success">
            🖨 Print
        </button>

        <?php
            } else {
                echo "<div class='alert-warning'>No attendance record found.</div>";
            }
        }
        ?>

        <a href="dashboard.php" class="btn-back">⬅ Back to Dashboard</a>

    </div>
</div>

<?php include "../includes/teacher_footer.php"; ?>
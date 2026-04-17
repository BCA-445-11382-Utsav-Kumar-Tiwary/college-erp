<?php
session_start();
define('INSIDE_TEACHER', true);

include "../config/db.php";

/* ================= AUTH CHECK ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

/* ================= TEACHER ID ================= */
if (!isset($_SESSION['teacher_id'])) {
    $uid = $_SESSION['user_id'];
    $tq = mysqli_query($conn, "SELECT teacher_id FROM teachers WHERE user_id='$uid' LIMIT 1");
    $t = mysqli_fetch_assoc($tq);
    $_SESSION['teacher_id'] = $t['teacher_id'];
}
$teacher_id = $_SESSION['teacher_id'];

/* ================= GET ID ================= */
$attendance_id = $_GET['id'] ?? '';

if (!$attendance_id) {
    die("Invalid request");
}

/* ================= FETCH ATTENDANCE ================= */
$q = $conn->prepare("
    SELECT 
        a.*, 
        s.name AS student_name,
        sub.subject_name
    FROM attendance a
    JOIN students s ON a.student_id = s.student_id
    JOIN subjects sub ON a.subject_id = sub.subject_id
    WHERE a.attendance_id = ?
      AND sub.teacher_id = ?
");
$q->bind_param("ii", $attendance_id, $teacher_id);
$q->execute();
$result = $q->get_result();

if ($result->num_rows !== 1) {
    die("Attendance record locked or not authorized.");
}

$row = $result->fetch_assoc();

/* ================= DATE LOCK CHECK ================= */
$today = date('Y-m-d');

if ($row['date'] !== $today) {
    die("Attendance record locked (only today’s attendance can be edited).");
}

/* ================= UPDATE ================= */
if (isset($_POST['update_attendance'])) {
    $status = $_POST['status'];

    $u = $conn->prepare("
        UPDATE attendance 
        SET status = ?
        WHERE attendance_id = ?
    ");
    $u->bind_param("si", $status, $attendance_id);
    $u->execute();

    header("Location: view_attendance.php");
    exit;
}

/* ================= INCLUDES ================= */
include "../includes/teacher_header.php";
include "../includes/teacher_sidebar.php";
?>

<div class="main-content">
    <div class="teacher-page">

        <div class="teacher-header">
            <h1>Edit Attendance</h1>
            <p>Modify today’s attendance</p>
        </div>

        <form method="post" class="card-form" style="max-width:400px;">
            <p><b>Student:</b> <?= htmlspecialchars($row['student_name']) ?></p>
            <p><b>Subject:</b> <?= htmlspecialchars($row['subject_name']) ?></p>
            <p><b>Date:</b> <?= $row['date'] ?></p>

            <select name="status" required>
                <option value="Present" <?= $row['status']=='Present'?'selected':'' ?>>Present</option>
                <option value="Absent" <?= $row['status']=='Absent'?'selected':'' ?>>Absent</option>
            </select>

            <button name="update_attendance" class="btn-success">Update Attendance</button>
        </form>

        <a href="view_attendance.php" class="btn-back">⬅ Back</a>

    </div>
</div>

<?php include "../includes/teacher_footer.php"; ?>
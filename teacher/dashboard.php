<?php
session_start();
define('INSIDE_TEACHER', true);
include "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

/* ================= TEACHER ================= */
$user_id = $_SESSION['user_id'];

$q_teacher = mysqli_query(
    $conn,
    "SELECT teacher_id FROM teachers WHERE user_id = '$user_id'"
);
$teacher = mysqli_fetch_assoc($q_teacher);

if (!$teacher) {
    die("Teacher record not found");
}

$teacher_id = $teacher['teacher_id'];

/* ================= COUNTS ================= */

// SUBJECTS
$q_subjects = mysqli_query($conn,
    "SELECT COUNT(*) AS total 
     FROM subjects 
     WHERE teacher_id='$teacher_id'"
);
$subjects = mysqli_fetch_assoc($q_subjects)['total'] ?? 0;


// STUDENTS (attendance based)
$q_students = mysqli_query($conn,
    "SELECT COUNT(DISTINCT a.student_id) AS total
     FROM attendance a
     JOIN subjects s ON a.subject_id = s.subject_id
     WHERE s.teacher_id='$teacher_id'"
);
$students = mysqli_fetch_assoc($q_students)['total'] ?? 0;


// TODAY ATTENDANCE (🔥 DATE FIX)
$today = date('Y-m-d');

$q_attendance = mysqli_query($conn,
    "SELECT COUNT(DISTINCT a.student_id) AS total
     FROM attendance a
     JOIN subjects s ON a.subject_id = s.subject_id
     WHERE s.teacher_id='$teacher_id'
     AND DATE(a.date)='$today'"
);
$attendance = mysqli_fetch_assoc($q_attendance)['total'] ?? 0;


// MARKS
$q_marks = mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM marks m
     JOIN subjects s ON m.subject_id = s.subject_id
     WHERE s.teacher_id='$teacher_id'"
);
$marks = mysqli_fetch_assoc($q_marks)['total'] ?? 0;


/* ================= UI ================= */
include "../includes/teacher_header.php";
include "../includes/teacher_sidebar.php";
?>

<div class="main-content page-offset">

    <h2 style="margin-bottom:20px;">Teacher Dashboard</h2>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
        gap:22px;
    ">

        <!-- Subjects -->
        <div style="background:#fff;padding:22px;border-radius:14px;
                    box-shadow:0 8px 20px rgba(0,0,0,0.08)">
            <div style="font-size:15px;color:#666;">📘 My Subjects</div>
            <div style="font-size:36px;font-weight:700;margin:10px 0;">
                <?= $subjects ?>
            </div>
            <div style="font-size:13px;color:#888;">Subjects Assigned</div>
        </div>

        <!-- Students -->
        <div style="background:#fff;padding:22px;border-radius:14px;
                    box-shadow:0 8px 20px rgba(0,0,0,0.08)">
            <div style="font-size:15px;color:#666;">👨‍🎓 Students</div>
            <div style="font-size:36px;font-weight:700;margin:10px 0;">
                <?= $students ?>
            </div>
            <div style="font-size:13px;color:#888;">Total Students</div>
        </div>

        <!-- Attendance -->
        <div style="background:#fff;padding:22px;border-radius:14px;
                    box-shadow:0 8px 20px rgba(0,0,0,0.08)">
            <div style="font-size:15px;color:#666;">📊 Attendance Today</div>
            <div style="font-size:36px;font-weight:700;margin:10px 0;">
                <?= $attendance ?>
            </div>
            <div style="font-size:13px;color:#888;">Students Marked</div>
        </div>

        <!-- Marks -->
        <div style="background:#fff;padding:22px;border-radius:14px;
                    box-shadow:0 8px 20px rgba(0,0,0,0.08)">
            <div style="font-size:15px;color:#666;">📝 Marks</div>
            <div style="font-size:36px;font-weight:700;margin:10px 0;">
                <?= $marks ?>
            </div>
            <div style="font-size:13px;color:#888;">Marks Uploaded</div>
        </div>

    </div>
</div>

<?php include "../includes/teacher_footer.php"; ?>
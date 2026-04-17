<?php
session_start();
require_once "../config/db.php";

/* ===== TEACHER SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

/* ===== GET TEACHER ID ===== */
$tq = mysqli_query($conn, "
    SELECT teacher_id 
    FROM teachers 
    WHERE user_id = '{$_SESSION['user_id']}'
");

if (mysqli_num_rows($tq) != 1) {
    die("Teacher record not found");
}

$teacher = mysqli_fetch_assoc($tq);
$teacher_id = $teacher['teacher_id'];

/* ===== FETCH TEACHER ROUTINE ===== */
$routine = mysqli_query($conn, "
    SELECT 
        cr.day,
        cr.time_from,
        cr.time_to,
        sub.subject_name,
        c.course_name,
        cr.semester,
        cr.batch
    FROM class_routine cr
    JOIN subjects sub ON sub.subject_id = cr.subject_id
    JOIN courses c ON c.course_id = cr.course_id
    WHERE cr.teacher_id = '$teacher_id'
    ORDER BY 
        FIELD(cr.day,'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'),
        cr.time_from
");

/* ===== TEACHER LAYOUT ===== */
define('INSIDE_TEACHER', true);
include "../includes/teacher_header.php";
include "../includes/teacher_sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>My Teaching Routine</h1>
        <p>Your subject-wise class schedule</p>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="erp-table">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Subject</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Batch</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (mysqli_num_rows($routine) > 0): ?>
                    <?php while ($r = mysqli_fetch_assoc($routine)): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['day']) ?></td>
                            <td>
                                <?= date("h:i A", strtotime($r['time_from'])) ?>
                                -
                                <?= date("h:i A", strtotime($r['time_to'])) ?>
                            </td>
                            <td><?= htmlspecialchars($r['subject_name']) ?></td>
                            <td><?= htmlspecialchars($r['course_name']) ?></td>
                            <td>Sem <?= $r['semester'] ?></td>
                            <td>Batch <?= $r['batch'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="no-data">
                            No routine assigned yet
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

<?php include "../includes/teacher_footer.php"; ?>
<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: ../login.php");
    exit;
}

define("INSIDE_STUDENT", true);

/* ===== GET STUDENT ===== */
$user_id = $_SESSION['user_id'];

$student = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT course_id, semester, batch 
    FROM students 
    WHERE user_id='$user_id'
"));

/* ===== EXAM SCHEDULE ===== */
$schedules = mysqli_query($conn,"
    SELECT 
        e.exam_name,
        s.subject_name,
        es.exam_date,
        es.exam_time
    FROM exam_schedule es
    JOIN exams e ON e.exam_id = es.exam_id
    JOIN subjects s ON s.subject_id = es.subject_id
    WHERE es.course_id='{$student['course_id']}'
      AND es.semester='{$student['semester']}'
      AND es.batch='{$student['batch']}'
    ORDER BY es.exam_date, es.exam_time
");

/* ===== UI INCLUDES ===== */
include "../includes/student_header.php";
include "../includes/student_sidebar.php";
?>

<!-- ✅ PERSONAL MAIN CONTENT CLASS -->
<div class="main-content student-exam-content">

    <div class="page-header">
        <h1>My Exam Schedule</h1>
        <p>View your upcoming exams</p>
    </div>

    <div class="card exam-card">
        <div class="card-body">

            <?php if(mysqli_num_rows($schedules) > 0){ ?>

            <div class="table-responsive">
                <table class="erp-table exam-table">
                    <thead>
                        <tr>
                            <th>Exam</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Time</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php while($r=mysqli_fetch_assoc($schedules)){ ?>
                        <tr>
                            <td class="fw-bold">
                                <?= htmlspecialchars($r['exam_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($r['subject_name']) ?>
                            </td>

                            <td class="exam-date">
                                <?= date("d M Y", strtotime($r['exam_date'])) ?>
                            </td>

                            <td class="exam-time">
                                <?= date("h:i A", strtotime($r['exam_time'])) ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>

                </table>
            </div>

            <?php } else { ?>

            <div class="no-data-box">
                📢 No Exam Schedule Available
            </div>

            <?php } ?>

        </div>
    </div>

</div>

<?php include "../includes/student_footer.php"; ?>
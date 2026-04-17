<?php
session_start();
define('INSIDE_TEACHER', true);
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= GET TEACHER ID ================= */
$q = mysqli_query($conn, "SELECT teacher_id FROM teachers WHERE user_id='$user_id'");
if (mysqli_num_rows($q) != 1) {
    die("Teacher record not found");
}
$teacher = mysqli_fetch_assoc($q);
$teacher_id = $teacher['teacher_id'];


/* =====================================================
   🔥 STUDENT LOAD FIX (GET + POST BOTH SUPPORT)
===================================================== */
$student_id = $_GET['student_id'] ?? $_POST['student_id'] ?? '';

$student = null;
$exams = null;
$msg = '';

if ($student_id) {

    $student = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT * FROM students WHERE student_id='$student_id'
    "));

    if ($student) {

        /* ===== LOAD EXAMS FROM ROUTINE / EXAM SCHEDULE ===== */
        $exams = mysqli_query($conn,"
            SELECT DISTINCT
                es.exam_id,
                es.subject_id,
                e.exam_name,
                s.subject_name,
                es.exam_date,
                e.result_published
            FROM exam_schedule es
            JOIN exams e ON e.exam_id = es.exam_id
            JOIN subjects s ON s.subject_id = es.subject_id
            WHERE es.course_id = '{$student['course_id']}'
            AND es.semester  = '{$student['semester']}'
            AND es.batch     = '{$student['batch']}'
            ORDER BY es.exam_date DESC
        ");
    }
}


/* =====================================================
   🔥 SAVE MARKS
===================================================== */
if (isset($_POST['save_marks'])) {

    $student_id = $_POST['student_id'];
    $exam_id    = $_POST['exam_id'];
    $subject_id = $_POST['subject_id'];
    $marks      = $_POST['marks_obtained'];

    /* RESULT LOCK CHECK */
    $chk = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT result_published FROM exams WHERE exam_id='$exam_id'
    "));

    if ($chk && $chk['result_published'] == 1) {

        $msg = "❌ Result already published. Marks locked.";

    } else {

        mysqli_query($conn,"
            INSERT INTO marks (student_id, exam_id, subject_id, marks_obtained)
            VALUES ('$student_id','$exam_id','$subject_id','$marks')
            ON DUPLICATE KEY UPDATE marks_obtained='$marks'
        ");

        $msg = "✅ Marks saved successfully";
    }
}


/* ================= UI INCLUDES ================= */
include "../includes/teacher_header.php";
include "../includes/teacher_sidebar.php";
?>

<div class="main-content">
<div class="teacher-page">

    <div class="teacher-header">
        <h1>Add / Update Marks</h1>
        <p>Enter marks for subject exams</p>
    </div>

    <?php if($msg){ ?>
        <div class="alert-success"><?= $msg ?></div>
    <?php } ?>

    <!-- ================= STUDENT SEARCH ================= -->
    <form method="get" class="card-form" style="max-width:400px;">
        <label>Student ID</label>
        <input type="number" name="student_id"
               value="<?= htmlspecialchars($student_id) ?>" required>
        <button type="submit" class="btn-primary">Load Student</button>
    </form>

    <?php if($student){ ?>

    <div class="info-box">
        <p><b>Name:</b> <?= htmlspecialchars($student['name']) ?></p>
        <p><b>Course:</b> <?= $student['course_id'] ?></p>
        <p><b>Semester:</b> <?= $student['semester'] ?></p>
        <p><b>Batch:</b> <?= $student['batch'] ?></p>
    </div>

    <!-- ================= MARKS FORM ================= -->
    <form method="post" class="card-form" style="max-width:500px;">

        <input type="hidden" name="student_id"
               value="<?= $student['student_id'] ?>">

        <label>Select Exam</label>

        <select required onchange="
            let v=this.value.split('|');
            exam_id.value=v[0];
            subject_id.value=v[1];

            if(v[2]==1){
                marks.disabled=true;
                saveBtn.style.display='none';
                lockMsg.style.display='block';
            }else{
                marks.disabled=false;
                saveBtn.style.display='inline-block';
                lockMsg.style.display='none';
            }
        ">

            <option value="">-- Select Exam --</option>

            <?php while($e=mysqli_fetch_assoc($exams)){ ?>
            <option value="<?= $e['exam_id'].'|'.$e['subject_id'].'|'.$e['result_published'] ?>">
                <?= $e['exam_name'] ?> - <?= $e['subject_name'] ?> (<?= $e['exam_date'] ?>)
            </option>
            <?php } ?>

        </select>

        <input type="hidden" name="exam_id" id="exam_id">
        <input type="hidden" name="subject_id" id="subject_id">

        <label>Marks Obtained</label>
        <input type="number" name="marks_obtained"
               id="marks" min="0" required>

        <p id="lockMsg" style="display:none;color:red">
            Result already published. Editing locked.
        </p>

        <button type="submit" name="save_marks"
                id="saveBtn" class="btn-success">
            Save Marks
        </button>

    </form>

    <?php } ?>

    <a href="dashboard.php" class="btn-back">⬅ Back</a>

</div>
</div>

<?php include "../includes/teacher_footer.php"; ?>
<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= GET TEACHER ID ================= */
$tq = mysqli_query($conn, "
    SELECT teacher_id 
    FROM teachers 
    WHERE user_id = '$user_id'
");

if (mysqli_num_rows($tq) != 1) {
    die("Teacher record not found");
}

$teacher = mysqli_fetch_assoc($tq);
$teacher_id = $teacher['teacher_id'];

/* ================= GET MARK ID ================= */
$mark_id = $_GET['mark_id'] ?? '';
if ($mark_id == '') {
    die("Invalid request");
}

/* ================= FETCH MARK (SECURE) ================= */
$q = mysqli_query($conn, "
    SELECT 
        m.mark_id,
        m.marks_obtained,
        s.student_id,
        s.name AS student_name,
        sub.subject_name,
        e.exam_name
    FROM marks m
    JOIN students s ON s.student_id = m.student_id
    JOIN subjects sub ON sub.subject_id = m.subject_id
    JOIN exams e ON e.exam_id = m.exam_id
    JOIN subject_teacher st ON st.subject_id = m.subject_id
    WHERE 
        m.mark_id = '$mark_id'
        AND st.teacher_id = '$teacher_id'
");

if (mysqli_num_rows($q) != 1) {
    die("You are not allowed to edit this mark");
}

$data = mysqli_fetch_assoc($q);

/* ================= UPDATE MARK ================= */
if (isset($_POST['update_marks'])) {

    $new_marks = $_POST['marks_obtained'];

    mysqli_query($conn, "
        UPDATE marks 
        SET marks_obtained = '$new_marks'
        WHERE mark_id = '$mark_id'
    ");

    header("Location: view_marks.php?updated=1");
    exit;
}

/* ================= TEACHER LAYOUT ================= */
define('INSIDE_TEACHER', true);
include "../includes/teacher_header.php";
include "../includes/teacher_sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Edit Marks</h1>
        <p>Update student marks</p>
    </div>

    <div class="card" style="max-width:600px">
        <div class="card-body">

            <p>
                <b>Student:</b> <?= htmlspecialchars($data['student_name']) ?> (<?= $data['student_id'] ?>)<br>
                <b>Subject:</b> <?= htmlspecialchars($data['subject_name']) ?><br>
                <b>Exam:</b> <?= htmlspecialchars($data['exam_name']) ?>
            </p>

            <form method="post">

                <label style="margin-top:10px;display:block;font-weight:600;">
                    Marks Obtained
                </label>

                <input type="number"
                       name="marks_obtained"
                       value="<?= $data['marks_obtained'] ?>"
                       required
                       style="width:100%;padding:8px;margin-top:5px">

                <br><br>

                <button type="submit" name="update_marks" class="btn-success">
                    Update Marks
                </button>

                <a href="view_marks.php" class="btn-secondary" style="margin-left:10px">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/teacher_footer.php"; ?>
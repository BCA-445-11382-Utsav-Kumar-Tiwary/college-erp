<?php
session_start();
require_once "../config/db.php";

/* ===== ADMIN AUTH ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";

/* ===== MESSAGE ===== */
$success_msg = '';

/* ===== FILTERS ===== */
$course_id = $_GET['course_id'] ?? '';
$semester  = $_GET['semester'] ?? '';
$batch     = $_GET['batch'] ?? '';
$exam_id   = $_GET['exam_id'] ?? '';

/* ===== LOAD DROPDOWNS ===== */
$courses = mysqli_query($conn,"SELECT * FROM courses");
$exams   = mysqli_query($conn,"SELECT * FROM exams");

/* ===== PUBLISH / UNPUBLISH (NO REDIRECT) ===== */
if (isset($_POST['toggle_publish'])) {
    $exam_id = (int)$_POST['exam_id'];
    $status  = (int)$_POST['new_status'];

    mysqli_query($conn,"
        UPDATE exams SET result_published='$status'
        WHERE exam_id='$exam_id'
    ");

    if ($status == 1) {
        $success_msg = "✅ Result published successfully";
    } else {
        $success_msg = "⚠ Result unpublished successfully";
    }
}

/* ===== LOAD EXAM INFO ===== */
$exam = null;
if ($exam_id) {
    $exam = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT exam_name, result_published FROM exams
        WHERE exam_id='$exam_id'
    "));
}

/* ===== LOAD RESULTS ===== */
$results = null;
if ($course_id && $semester && $batch && $exam_id) {

    $results = mysqli_query($conn,"
        SELECT
            s.student_id,
            s.name,
            IFNULL(SUM(m.marks_obtained),0) AS total_marks
        FROM students s
        LEFT JOIN marks m 
            ON m.student_id = s.student_id
           AND m.exam_id = '$exam_id'
        WHERE s.course_id='$course_id'
          AND s.semester='$semester'
          AND s.batch='$batch'
        GROUP BY s.student_id
        ORDER BY s.student_id
    ");
}
?>

<div class="main-content">

    <div class="page-header">
        <h1>Result Summary</h1>
        <p>Search, view & publish class exam results</p>
    </div>

    <!-- ✅ SUCCESS MESSAGE -->
    <?php if (!empty($success_msg)) { ?>
        <div class="alert-success" style="margin-bottom:15px;">
            <?= $success_msg ?>
        </div>
    <?php } ?>

    <!-- ================= FILTER FORM ================= -->
    <form method="get" class="card" style="margin-bottom:20px">
        <div class="card-body" style="display:grid;grid-template-columns:repeat(5,1fr);gap:15px">

            <select name="course_id" required>
                <option value="">Course</option>
                <?php while($c=mysqli_fetch_assoc($courses)){ ?>
                    <option value="<?= $c['course_id'] ?>" <?= $course_id==$c['course_id']?'selected':'' ?>>
                        <?= $c['course_name'] ?>
                    </option>
                <?php } ?>
            </select>

            <select name="semester" required>
                <option value="">Semester</option>
                <?php for($i=1;$i<=8;$i++){ ?>
                    <option value="<?= $i ?>" <?= $semester==$i?'selected':'' ?>>
                        Semester <?= $i ?>
                    </option>
                <?php } ?>
            </select>

            <select name="batch" required>
                <option value="">Batch</option>
                <option value="1" <?= $batch==1?'selected':'' ?>>Batch 1</option>
                <option value="2" <?= $batch==2?'selected':'' ?>>Batch 2</option>
                <option value="3" <?= $batch==3?'selected':'' ?>>Batch 3</option>
            </select>

            <select name="exam_id" required>
                <option value="">Exam</option>
                <?php mysqli_data_seek($exams,0); while($e=mysqli_fetch_assoc($exams)){ ?>
                    <option value="<?= $e['exam_id'] ?>" <?= $exam_id==$e['exam_id']?'selected':'' ?>>
                        <?= $e['exam_name'] ?>
                    </option>
                <?php } ?>
            </select>

            <button class="btn-primary">View Result</button>

        </div>
    </form>

    <!-- ================= PUBLISH CARD ================= -->
    <?php if ($exam) { ?>
    <div class="card" style="margin-bottom:20px">
        <div class="card-body" style="display:flex;justify-content:space-between;align-items:center">

            <b>Exam: <?= htmlspecialchars($exam['exam_name']) ?></b>

            <form method="post">
                <input type="hidden" name="exam_id" value="<?= $exam_id ?>">
                <input type="hidden" name="toggle_publish" value="1">
                <input type="hidden" name="new_status"
                       value="<?= $exam['result_published']==1 ? 0 : 1 ?>">

                <?php if ($exam['result_published']==1){ ?>
                    <button class="btn-danger">Unpublish Result</button>
                <?php } else { ?>
                    <button class="btn-success">Publish Result</button>
                <?php } ?>
            </form>

        </div>
    </div>
    <?php } ?>

    <!-- ================= RESULT TABLE ================= -->
    <div class="card">
        <div class="card-body">

            <table class="erp-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Total Marks</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($results && mysqli_num_rows($results)>0){ ?>
                    <?php while($r=mysqli_fetch_assoc($results)){ ?>
                    <tr>
                        <td><?= $r['student_id'] ?></td>
                        <td><?= htmlspecialchars($r['name']) ?></td>
                        <td><?= $r['total_marks'] ?></td>
                        <td>
                            <?= $r['total_marks'] >= 40
                                ? '<span style="color:green;font-weight:bold">PASS</span>'
                                : '<span style="color:red;font-weight:bold">FAIL</span>' ?>
                        </td>
                    </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="4" style="text-align:center">
                            No result data found
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
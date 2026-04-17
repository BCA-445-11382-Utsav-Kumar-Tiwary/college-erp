<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

define('INSIDE_TEACHER', true);
include "../includes/teacher_header.php";
include "../includes/teacher_sidebar.php";

/* ================= GET TEACHER ID ================= */
$user_id = $_SESSION['user_id'];

$tq = mysqli_query($conn, "
    SELECT teacher_id 
    FROM teachers 
    WHERE user_id = '$user_id'
    LIMIT 1
");

if (mysqli_num_rows($tq) !== 1) {
    die("Teacher record not found");
}

$teacher = mysqli_fetch_assoc($tq);
$teacher_id = $teacher['teacher_id'];

/* ================= FILTERS ================= */
$semester = $_GET['semester'] ?? '';
$batch    = $_GET['batch'] ?? '';
$keyword  = $_GET['keyword'] ?? '';

/* ================= ROUTINE-BASED QUERY ================= */
$where = "WHERE cr.teacher_id = '$teacher_id'";

if ($semester !== '') {
    $where .= " AND cr.semester = '$semester'";
}

if ($batch !== '') {
    $where .= " AND cr.batch = '$batch'";
}

if ($keyword !== '') {
    $safe = mysqli_real_escape_string($conn, $keyword);
    $where .= " AND sub.subject_name LIKE '%$safe%'";
}

$sql = "
    SELECT DISTINCT
        c.course_name,
        cr.semester,
        cr.batch,
        sub.subject_name
    FROM class_routine cr
    JOIN subjects sub ON sub.subject_id = cr.subject_id
    JOIN courses  c   ON c.course_id   = cr.course_id
    $where
    ORDER BY c.course_name, cr.semester, cr.batch, sub.subject_name
";

$subjects = mysqli_query($conn, $sql);
?>

<div class="main-content">

    <div class="page-header">
        <h1>My Teaching Subjects</h1>
        <p>Subjects & classes as per your routine</p>
    </div>

    <!-- ================= FILTER ================= -->
    <form method="get" class="card" style="margin-bottom:20px">
        <div class="card-body"
             style="display:grid;grid-template-columns:repeat(4,1fr);gap:15px">

            <select name="semester">
                <option value="">All Semesters</option>
                <?php for ($i=1; $i<=8; $i++) { ?>
                    <option value="<?= $i ?>" <?= ($semester==$i)?'selected':'' ?>>
                        Semester <?= $i ?>
                    </option>
                <?php } ?>
            </select>

            <select name="batch">
                <option value="">All Batches</option>
                <option value="1" <?= ($batch==1)?'selected':'' ?>>Batch 1</option>
                <option value="2" <?= ($batch==2)?'selected':'' ?>>Batch 2</option>
                <option value="3" <?= ($batch==3)?'selected':'' ?>>Batch 3</option>
            </select>

            <input type="text"
                   name="keyword"
                   placeholder="Search subject..."
                   value="<?= htmlspecialchars($keyword) ?>">

            <button class="btn-primary">Search</button>

        </div>
    </form>

    <!-- ================= TABLE ================= -->
    <div class="card">
        <div class="card-body" style="overflow-x:auto">

            <table class="erp-table" style="min-width:800px">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Batch</th>
                        <th>Subject</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                if ($subjects && mysqli_num_rows($subjects) > 0) {
                    $i = 1;
                    while ($row = mysqli_fetch_assoc($subjects)) {
                ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['course_name']) ?></td>
                        <td>Semester <?= $row['semester'] ?></td>
                        <td>Batch <?= $row['batch'] ?></td>
                        <td><?= htmlspecialchars($row['subject_name']) ?></td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="5" class="no-data">
                            No routine-based subjects found
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

<?php include "../includes/teacher_footer.php"; ?>
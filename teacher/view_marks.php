<?php
session_start();
require_once "../config/db.php";

/* ===== TEACHER AUTH ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

/* ================= DELETE MARK (LOGIC SAME) ================= */
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM marks WHERE mark_id='$delete_id'");
    header("Location: view_marks.php");
    exit;
}

/* ================= FILTER INPUT ================= */
$student_id = $_GET['student_id'] ?? '';
$exam_id    = $_GET['exam_id'] ?? '';
$subject_id = $_GET['subject_id'] ?? '';

/* ================= DROPDOWNS ================= */
$exams    = mysqli_query($conn,"SELECT exam_id, exam_name FROM exams");
$subjects = mysqli_query($conn,"SELECT subject_id, subject_name FROM subjects");

/* ================= FETCH MARKS (LOGIC SAME + FILTER) ================= */
$where = "WHERE 1=1";
if ($student_id) $where .= " AND s.student_id='$student_id'";
if ($exam_id)    $where .= " AND e.exam_id='$exam_id'";
if ($subject_id) $where .= " AND sub.subject_id='$subject_id'";

$marks_q = mysqli_query($conn, "
    SELECT 
        m.mark_id,
        s.student_id,
        s.name AS student_name,
        e.exam_name,
        sub.subject_name,
        m.marks_obtained
    FROM marks m
    JOIN students s ON s.student_id = m.student_id
    JOIN exams e ON e.exam_id = m.exam_id
    JOIN subjects sub ON sub.subject_id = m.subject_id
    $where
    ORDER BY m.mark_id DESC
");

/* ===== TEACHER LAYOUT ===== */
define('INSIDE_TEACHER', true);
include "../includes/teacher_header.php";
include "../includes/teacher_sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>View Marks</h1>
        <p>Search & manage student marks</p>
    </div>

    <!-- ================= ADVANCED FILTER ================= -->
    <form method="get" class="card" style="margin-bottom:20px">
        <div class="card-body"
             style="display:grid;grid-template-columns:repeat(4,1fr);gap:15px">

            <input type="number"
                   name="student_id"
                   placeholder="Student ID"
                   value="<?= htmlspecialchars($student_id) ?>">

            <select name="exam_id">
                <option value="">Select Exam</option>
                <?php while($e=mysqli_fetch_assoc($exams)){ ?>
                    <option value="<?= $e['exam_id'] ?>"
                        <?= $exam_id==$e['exam_id']?'selected':'' ?>>
                        <?= $e['exam_name'] ?>
                    </option>
                <?php } ?>
            </select>

            <select name="subject_id">
                <option value="">Select Subject</option>
                <?php while($s=mysqli_fetch_assoc($subjects)){ ?>
                    <option value="<?= $s['subject_id'] ?>"
                        <?= $subject_id==$s['subject_id']?'selected':'' ?>>
                        <?= $s['subject_name'] ?>
                    </option>
                <?php } ?>
            </select>

            <button class="btn-primary">Search</button>

        </div>
    </form>

    <!-- ================= MARKS TABLE ================= -->
    <div class="card">
        <div class="card-body">

            <table class="erp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Exam</th>
                        <th>Subject</th>
                        <th>Marks</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $i = 1;
                if ($marks_q && mysqli_num_rows($marks_q) > 0){
                    while ($row = mysqli_fetch_assoc($marks_q)) {
                ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= $row['student_id'] ?></td>
                        <td><?= htmlspecialchars($row['student_name']) ?></td>
                        <td><?= htmlspecialchars($row['exam_name']) ?></td>
                        <td><?= htmlspecialchars($row['subject_name']) ?></td>
                        <td><?= $row['marks_obtained'] ?></td>
                        <td class="action-col">
                            <a href="edit_marks.php?mark_id=<?= $row['mark_id'] ?>"
                               class="btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="view_marks.php?delete=<?= $row['mark_id'] ?>"
                               class="btn-delete"
                               onclick="return confirm('Delete this mark record?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="7" class="no-data">
                            No marks record found
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

<?php include "../includes/teacher_footer.php"; ?>
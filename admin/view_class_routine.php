<?php
session_start();
require_once "../config/db.php";

/* ===== ADMIN SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== DELETE ROUTINE ===== */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM class_routine WHERE id='$id'");
    header("Location: view_class_routine.php");
    exit;
}

/* ===== FILTERS ===== */
$course_id = $_GET['course_id'] ?? '';
$semester  = $_GET['semester'] ?? '';

/* ===== LOAD COURSES ===== */
$courses = mysqli_query($conn, "SELECT course_id, course_name FROM courses");

/* ===== FETCH ROUTINE ===== */
$sql = "
    SELECT 
        r.id,
        c.course_name,
        r.semester,
        r.day,
        r.time_from,
        r.time_to,
        s.subject_name,
        t.name AS teacher_name
    FROM class_routine r
    JOIN courses c  ON c.course_id = r.course_id
    JOIN subjects s ON s.subject_id = r.subject_id
    JOIN teachers t ON t.teacher_id = r.teacher_id
    WHERE 1
";

if ($course_id) {
    $sql .= " AND r.course_id='$course_id'";
}
if ($semester) {
    $sql .= " AND r.semester='$semester'";
}

$sql .= " ORDER BY FIELD(r.day,
    'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'
), r.time_from";

$routines = mysqli_query($conn, $sql);

/* ===== ERP LAYOUT ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Class Routine</h1>
        <a href="add_class_routine.php" class="btn-primary">➕ Add Routine</a>
    </div>

    <!-- FILTER -->
    <form method="get" class="card" style="margin-bottom:20px;">
        <div class="card-body" style="display:grid;grid-template-columns:repeat(3,1fr);gap:15px;">

            <select name="course_id">
                <option value="">All Courses</option>
                <?php while($c=mysqli_fetch_assoc($courses)){ ?>
                    <option value="<?= $c['course_id'] ?>" <?= $course_id==$c['course_id']?'selected':'' ?>>
                        <?= $c['course_name'] ?>
                    </option>
                <?php } ?>
            </select>

            <select name="semester">
                <option value="">All Semesters</option>
                <?php for($i=1;$i<=8;$i++){ ?>
                    <option value="<?= $i ?>" <?= $semester==$i?'selected':'' ?>>
                        Semester <?= $i ?>
                    </option>
                <?php } ?>
            </select>

            <button class="btn-secondary">Filter</button>
        </div>
    </form>

    <!-- ROUTINE TABLE -->
    <div class="card">
        <div class="card-body">

            <table class="erp-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Day</th>
                        <th>Time</th>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($routines && mysqli_num_rows($routines) > 0): ?>
                    <?php $i=1; while($r=mysqli_fetch_assoc($routines)): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($r['course_name']) ?></td>
                            <td>Sem <?= $r['semester'] ?></td>
                            <td><?= $r['day'] ?></td>
                            <td>
                                <?= date("h:i A", strtotime($r['time_from'])) ?>
                                -
                                <?= date("h:i A", strtotime($r['time_to'])) ?>
                            </td>
                            <td><?= htmlspecialchars($r['subject_name']) ?></td>
                            <td><?= htmlspecialchars($r['teacher_name']) ?></td>
                            <td class="action-btns">
                                <a href="edit_class_routine.php?id=<?= $r['id'] ?>" class="btn-edit">Edit</a>
                                <a href="?delete=<?= $r['id'] ?>"
                                   class="btn-delete"
                                   onclick="return confirm('Delete this routine?')">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="no-data">
                            No class routine found
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
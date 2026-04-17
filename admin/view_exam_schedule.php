<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== DELETE SCHEDULE (SAFE PREPARED) ===== */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM exam_schedule WHERE schedule_id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: view_exam_schedule.php?msg=deleted");
    exit;
}

/* ===== FETCH SCHEDULE ===== */
$schedules = $conn->query("
    SELECT 
        es.schedule_id,
        c.course_name,
        es.semester,
        e.exam_name,
        s.subject_name,
        es.batch,
        es.exam_date,
        es.exam_time
    FROM exam_schedule es
    JOIN courses c  ON c.course_id = es.course_id
    JOIN exams e    ON e.exam_id   = es.exam_id
    JOIN subjects s ON s.subject_id= es.subject_id
    ORDER BY es.exam_date, es.exam_time
");

/* ===== ERP LAYOUT ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Exam Schedule</h1>
        <a href="add_exam_schedule.php" class="btn-primary">➕ Add Exam Schedule</a>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg']=="deleted"): ?>
        <div class="alert success">Schedule Deleted Successfully</div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body table-responsive">

            <table class="erp-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Exam</th>
                        <th>Subject</th>
                        <th>Batch</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody>

                <?php if ($schedules && $schedules->num_rows > 0): ?>
                    <?php while ($r = $schedules->fetch_assoc()): ?>
                        <tr>
                            <td><?= $r['schedule_id'] ?></td>
                            <td><?= htmlspecialchars($r['course_name']) ?></td>
                            <td>Sem <?= $r['semester'] ?></td>
                            <td><?= htmlspecialchars($r['exam_name']) ?></td>
                            <td><?= htmlspecialchars($r['subject_name']) ?></td>
                            <td>Batch <?= $r['batch'] ?></td>
                            <td><?= date("d M Y", strtotime($r['exam_date'])) ?></td>
                            <td>
                                <?= $r['exam_time']
                                    ? date("h:i A", strtotime($r['exam_time']))
                                    : "—"
                                ?>
                            </td>
                            <td>
                                <a href="edit_exam_schedule.php?id=<?= $r['schedule_id'] ?>"
                                   class="btn-edit">Edit</a>

                                <a href="?delete=<?= $r['schedule_id'] ?>"
                                   class="btn-delete"
                                   onclick="return confirm('Delete this schedule?')">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="no-data">
                            No exam schedule found
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= CHECK ID ================= */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Schedule ID");
}

$id = intval($_GET['id']);

/* ================= FETCH SCHEDULE (SAFE) ================= */
$stmt = $conn->prepare("SELECT * FROM exam_schedule WHERE schedule_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$schedule = $stmt->get_result()->fetch_assoc();

if (!$schedule) {
    die("Schedule not found");
}

/* ================= FETCH EXAMS ================= */
$exams = $conn->query("SELECT exam_id, exam_name FROM exams");

/* ================= FETCH SUBJECTS ================= */
$subjects = $conn->query("SELECT subject_id, subject_name FROM subjects");

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {

    $exam_id    = intval($_POST['exam_id']);
    $subject_id = intval($_POST['subject_id']);
    $batch      = intval($_POST['batch']);
    $exam_date  = $_POST['exam_date'];
    $exam_time  = $_POST['exam_time'];

    $update = $conn->prepare("
        UPDATE exam_schedule SET
            exam_id=?,
            subject_id=?,
            batch=?,
            exam_date=?,
            exam_time=?
        WHERE schedule_id=?
    ");

    $update->bind_param("iiissi",
        $exam_id,
        $subject_id,
        $batch,
        $exam_date,
        $exam_time,
        $id
    );

    if ($update->execute()) {
        header("Location: view_exam_schedule.php?msg=updated");
        exit;
    } else {
        $error = "Update Failed!";
    }
}

/* ================= ERP LAYOUT ================= */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<div class="main-content">

    <div class="page-header">
        <h1>Edit Exam Schedule</h1>
        <a href="view_exam_schedule.php" class="erp-btn-light">← Back</a>
    </div>

    <?php if(isset($error)): ?>
        <div class="erp-alert erp-alert-error"><?= $error ?></div>
    <?php endif; ?>

    <div class="erp-card">

        <form method="post" class="erp-form">

            <div class="erp-form-group">
                <label>Exam</label>
                <select name="exam_id" required>
                    <?php while($e = $exams->fetch_assoc()): ?>
                        <option value="<?= $e['exam_id'] ?>"
                        <?= ($e['exam_id']==$schedule['exam_id'])?'selected':'' ?>>
                            <?= htmlspecialchars($e['exam_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="erp-form-group">
                <label>Subject</label>
                <select name="subject_id" required>
                    <?php while($s = $subjects->fetch_assoc()): ?>
                        <option value="<?= $s['subject_id'] ?>"
                        <?= ($s['subject_id']==$schedule['subject_id'])?'selected':'' ?>>
                            <?= htmlspecialchars($s['subject_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="erp-form-group">
                <label>Batch</label>
                <select name="batch" required>
                    <option value="1" <?= $schedule['batch']==1?'selected':'' ?>>Batch 1</option>
                    <option value="2" <?= $schedule['batch']==2?'selected':'' ?>>Batch 2</option>
                    <option value="3" <?= $schedule['batch']==3?'selected':'' ?>>Batch 3</option>
                </select>
            </div>

            <div class="erp-form-group">
                <label>Exam Date</label>
                <input type="date" name="exam_date"
                       value="<?= $schedule['exam_date'] ?>" required>
            </div>

            <div class="erp-form-group">
                <label>Exam Time</label>
                <input type="time" name="exam_time"
                       value="<?= $schedule['exam_time'] ?>" required>
            </div>

            <div class="erp-form-actions">
                <button type="submit" name="update" class="erp-btn-primary">
                    Update Schedule
                </button>

                <a href="dashboard.php" class="erp-btn-light">
                    Dashboard
                </a>
            </div>

        </form>

    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
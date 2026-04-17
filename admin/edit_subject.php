<?php
session_start();
include "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== GET ID ===== */
$id = $_GET['subject_id'] ?? 0;

if ($id == 0) {
    header("Location: view_subjects.php");
    exit;
}

/* ===== FETCH SUBJECT ===== */
$subject = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM subjects WHERE subject_id='$id'")
);

if (!$subject) {
    header("Location: view_subjects.php");
    exit;
}

/* ===== FETCH COURSES & TEACHERS ===== */
$courses  = mysqli_query($conn, "SELECT * FROM courses");
$teachers = mysqli_query($conn, "SELECT * FROM teachers");

/* ===== CURRENT TEACHER (DIRECT FROM subjects TABLE) ===== */
$current_teacher_id = $subject['teacher_id'] ?? '';

/* ===== UPDATE ===== */
if(isset($_POST['update'])){

    $name     = $_POST['subject_name'];
    $course   = $_POST['course_id'];
    $semester = $_POST['semester'];
    $batch    = $_POST['batch'];
    $teacher  = $_POST['teacher_id'];

    mysqli_query($conn,"
        UPDATE subjects SET
        subject_name='$name',
        course_id='$course',
        semester='$semester',
        batch='$batch',
        teacher_id='$teacher'
        WHERE subject_id='$id'
    ");

    header("Location: view_subjects.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-edit-subject.css">

<div class="main-content">
<div class="edit-subject-page">

    <div class="page-header">
        <h1>Edit Subject</h1>
        <a href="view_subjects.php" class="btn-secondary">← Back</a>
    </div>

    <div class="edit-subject-card">

        <form method="post" class="edit-subject-form">

            <div class="form-grid">

                <div class="form-group">
                    <label>Subject Name</label>
                    <input type="text"
                           name="subject_name"
                           value="<?= htmlspecialchars($subject['subject_name']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Course</label>
                    <select name="course_id" required>
                        <?php while($c=mysqli_fetch_assoc($courses)){ ?>
                            <option value="<?= $c['course_id'] ?>"
                                <?= $c['course_id']==$subject['course_id']?'selected':'' ?>>
                                <?= htmlspecialchars($c['course_name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Semester</label>
                    <select name="semester" required>
                        <?php for($i=1;$i<=6;$i++){ ?>
                            <option value="<?= $i ?>"
                                <?= $subject['semester']==$i?'selected':'' ?>>
                                Semester <?= $i ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Batch</label>
                    <select name="batch" required>
                        <option value="1" <?= $subject['batch']==1?'selected':'' ?>>Batch 1</option>
                        <option value="2" <?= $subject['batch']==2?'selected':'' ?>>Batch 2</option>
                        <option value="3" <?= $subject['batch']==3?'selected':'' ?>>Batch 3</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Assign Teacher</label>
                    <select name="teacher_id" required>
                        <?php while($t=mysqli_fetch_assoc($teachers)){ ?>
                            <option value="<?= $t['teacher_id'] ?>"
                                <?= ($current_teacher_id==$t['teacher_id'])?'selected':'' ?>>
                                <?= htmlspecialchars($t['name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" name="update" class="btn-save">
                    💾 Update Subject
                </button>

                <a href="view_subjects.php" class="btn-cancel">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
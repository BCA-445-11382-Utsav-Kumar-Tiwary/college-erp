<?php
session_start();
require_once "../config/db.php";

/* ===== ADMIN SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== INIT (WARNING SAFE) ===== */
$success = "";
$error   = "";

/* ===== FETCH DROPDOWNS ===== */
$courses  = mysqli_query($conn, "SELECT course_id, course_name FROM courses");
$subjects = mysqli_query($conn, "SELECT subject_id, subject_name FROM subjects");
$teachers = mysqli_query($conn, "SELECT teacher_id, name FROM teachers");

/* ===== ADD ROUTINE ===== */
if (isset($_POST['add_routine'])) {

    $course_id  = intval($_POST['course_id']);
    $semester   = intval($_POST['semester']);
    $batch      = trim($_POST['batch']);
    $day        = $_POST['day'];
    $time_from  = $_POST['time_from'];
    $time_to    = $_POST['time_to'];
    $subject_id = intval($_POST['subject_id']);
    $teacher_id = intval($_POST['teacher_id']);
    $is_break   = isset($_POST['is_break']) ? 1 : 0;

    if (
        !$course_id || !$semester || !$batch ||
        !$day || !$time_from || !$time_to ||
        (!$is_break && (!$subject_id || !$teacher_id))
    ) {
        $error = "All required fields must be filled";
    }
    elseif ($time_from >= $time_to) {
        $error = "Time From must be earlier than Time To";
    }
    else {

        $conflict_class = mysqli_query($conn, "
            SELECT id FROM class_routine
            WHERE course_id='$course_id'
            AND semester='$semester'
            AND batch='$batch'
            AND day='$day'
            AND (time_from < '$time_to' AND time_to > '$time_from')
        ");

        if (mysqli_num_rows($conflict_class) > 0) {
            $error = "Time conflict for this batch";
        }
        else {

            if (!$is_break) {
                $conflict_teacher = mysqli_query($conn, "
                    SELECT id FROM class_routine
                    WHERE teacher_id='$teacher_id'
                    AND day='$day'
                    AND (time_from < '$time_to' AND time_to > '$time_from')
                ");

                if (mysqli_num_rows($conflict_teacher) > 0) {
                    $error = "Teacher already assigned at this time";
                }
            }

            if (!$error) {

                mysqli_query($conn, "
                    INSERT INTO class_routine
                    (course_id, semester, batch, day, time_from, time_to, subject_id, teacher_id, is_break)
                    VALUES
                    (
                        '$course_id',
                        '$semester',
                        '$batch',
                        '$day',
                        '$time_from',
                        '$time_to',
                        ".($is_break ? "NULL" : "'$subject_id'").",
                        ".($is_break ? "NULL" : "'$teacher_id'").",
                        '$is_break'
                    )
                ");

                $success = "Class routine added successfully";
            }
        }
    }
}

/* ===== ERP LAYOUT ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<style>
/* ===== PAGE LEVEL CSS (NO GLOBAL CONFLICT) ===== */

.main-content{
padding:30px 35px;
}

.page-header h1{
font-size:30px;
margin-bottom:6px;
}

.page-header p{
color:#64748b;
margin-bottom:25px;
}

.routine-form{
width:100%;
max-width:1150px;
display:grid;
grid-template-columns:repeat(2, minmax(280px,1fr));
gap:22px;
}

.routine-form label{
font-weight:600;
font-size:14px;
margin-bottom:6px;
display:block;
}

.routine-form input,
.routine-form select{
width:100%;
padding:12px;
border:1px solid #e2e8f0;
border-radius:10px;
font-size:14px;
}

.break-row{
grid-column:1/-1;
}

.submit-row{
grid-column:1/-1;
margin-top:8px;
}

.submit-row button{
background:#2563eb;
color:white;
border:none;
padding:14px;
border-radius:12px;
font-weight:600;
cursor:pointer;
width:100%;
}

@media(max-width:900px){
.routine-form{
grid-template-columns:1fr;
}
}
</style>

<div class="main-content">

    <div class="page-header">
        <h1>Add Class Routine</h1>
        <p>Course • Semester • Batch • Day • Time</p>
    </div>

    <?php if(!empty($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <?php if(!empty($success)): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">

            <form method="post" class="routine-form">

                <div>
                    <label>Course</label>
                    <select name="course_id" required>
                        <option value="">Select Course</option>
                        <?php while($c=mysqli_fetch_assoc($courses)){ ?>
                        <option value="<?= $c['course_id'] ?>"><?= $c['course_name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label>Semester</label>
                    <select name="semester" required>
                        <?php for($i=1;$i<=8;$i++){ ?>
                        <option value="<?= $i ?>">Semester <?= $i ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label>Batch</label>
                    <select name="batch" required>
                        <option value="">Select Batch</option>
                        <option value="1">Batch 1</option>
                        <option value="2">Batch 2</option>
                        <option value="3">Batch 3</option>
                    </select>
                </div>

                <div>
                    <label>Day</label>
                    <select name="day" required>
                        <option>Monday</option>
                        <option>Tuesday</option>
                        <option>Wednesday</option>
                        <option>Thursday</option>
                        <option>Friday</option>
                        <option>Saturday</option>
                    </select>
                </div>

                <div>
                    <label>Time From</label>
                    <input type="time" name="time_from" required>
                </div>

                <div>
                    <label>Time To</label>
                    <input type="time" name="time_to" required>
                </div>

                <div class="break-row">
                    <label>
                        <input type="checkbox" name="is_break"> Break Period
                    </label>
                </div>

                <div>
                    <label>Subject</label>
                    <select name="subject_id">
                        <option value="">Select Subject</option>
                        <?php while($s=mysqli_fetch_assoc($subjects)){ ?>
                        <option value="<?= $s['subject_id'] ?>"><?= $s['subject_name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label>Teacher</label>
                    <select name="teacher_id">
                        <option value="">Select Teacher</option>
                        <?php while($t=mysqli_fetch_assoc($teachers)){ ?>
                        <option value="<?= $t['teacher_id'] ?>"><?= $t['name'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="submit-row">
                    <button type="submit" name="add_routine">➕ Add Routine</button>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
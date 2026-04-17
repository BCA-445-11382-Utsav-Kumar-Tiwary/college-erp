<?php
session_start();
require_once "../config/db.php";

/* ===== ADMIN SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? '';
if (!$id) die("Invalid request");

/* ===== FETCH DROPDOWNS ===== */
$courses  = mysqli_query($conn, "SELECT course_id, course_name FROM courses");
$subjects = mysqli_query($conn, "SELECT subject_id, subject_name FROM subjects");
$teachers = mysqli_query($conn, "SELECT teacher_id, name FROM teachers");

$success = "";
$error   = "";

/* ===== FETCH ROUTINE ===== */
$rq = mysqli_query($conn,"SELECT * FROM class_routine WHERE id='$id'");
if (mysqli_num_rows($rq) != 1) die("Routine not found");

$routine = mysqli_fetch_assoc($rq);

/* ===== UPDATE ===== */
if (isset($_POST['update_routine'])) {

    $course_id  = intval($_POST['course_id']);
    $semester   = intval($_POST['semester']);
    $batch      = $_POST['batch'];
    $day        = $_POST['day'];
    $time_from  = $_POST['time_from'];
    $time_to    = $_POST['time_to'];
    $subject_id = intval($_POST['subject_id']);
    $teacher_id = intval($_POST['teacher_id']);
    $is_break   = isset($_POST['is_break']) ? 1 : 0;

    if (
        !$course_id || !$semester || !$batch || !$day ||
        !$time_from || !$time_to ||
        (!$is_break && (!$subject_id || !$teacher_id))
    ){
        $error = "All required fields must be filled";
    }
    elseif ($time_from >= $time_to){
        $error = "Invalid time range";
    }
    else{

        $conflict = mysqli_query($conn,"
            SELECT id FROM class_routine
            WHERE id != '$id'
            AND course_id='$course_id'
            AND semester='$semester'
            AND batch='$batch'
            AND day='$day'
            AND (time_from < '$time_to' AND time_to > '$time_from')
        ");

        if(mysqli_num_rows($conflict)>0){
            $error="Class time conflict for this batch";
        } else {

            if(!$is_break){
                $tconflict=mysqli_query($conn,"
                    SELECT id FROM class_routine
                    WHERE id!='$id'
                    AND teacher_id='$teacher_id'
                    AND day='$day'
                    AND (time_from<'$time_to' AND time_to>'$time_from')
                ");

                if(mysqli_num_rows($tconflict)>0){
                    $error="Teacher already assigned at this time";
                }
            }

            if(!$error){

                mysqli_query($conn,"
                    UPDATE class_routine SET
                        course_id='$course_id',
                        semester='$semester',
                        batch='$batch',
                        day='$day',
                        time_from='$time_from',
                        time_to='$time_to',
                        subject_id=".($is_break?"NULL":"'".$subject_id."'").",
                        teacher_id=".($is_break?"NULL":"'".$teacher_id."'").",
                        is_break='$is_break'
                    WHERE id='$id'
                ");

                $success="Class routine updated successfully";

                $rq=mysqli_query($conn,"SELECT * FROM class_routine WHERE id='$id'");
                $routine=mysqli_fetch_assoc($rq);
            }
        }
    }
}

/* ===== ERP LAYOUT ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/edit_class_routine.css">

<div class="main-content edit-routine-page">

<div class="page-header">
    <h1>Edit Class Routine</h1>
    <a href="view_class_routine.php" class="back-btn">← Back</a>
</div>

<?php if($error): ?>
<div class="alert error"><?= $error ?></div>
<?php endif; ?>

<?php if($success): ?>
<div class="alert success"><?= $success ?></div>
<?php endif; ?>

<div class="routine-card">

<form method="post" class="routine-grid">

<div>
<label>Course</label>
<select name="course_id">
<?php while($c=mysqli_fetch_assoc($courses)){ ?>
<option value="<?= $c['course_id'] ?>"
<?= $routine['course_id']==$c['course_id']?'selected':'' ?>>
<?= $c['course_name'] ?>
</option>
<?php } ?>
</select>
</div>

<div>
<label>Semester</label>
<select name="semester">
<?php for($i=1;$i<=8;$i++){ ?>
<option value="<?= $i ?>" <?= $routine['semester']==$i?'selected':'' ?>>
Semester <?= $i ?>
</option>
<?php } ?>
</select>
</div>

<div>
<label>Batch</label>
<select name="batch">
<option value="1" <?= $routine['batch']==1?'selected':'' ?>>Batch 1</option>
<option value="2" <?= $routine['batch']==2?'selected':'' ?>>Batch 2</option>
<option value="3" <?= $routine['batch']==3?'selected':'' ?>>Batch 3</option>
</select>
</div>

<div>
<label>Day</label>
<select name="day">
<?php
$days=["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"];
foreach($days as $d){
echo "<option ".($routine['day']==$d?'selected':'').">$d</option>";
}
?>
</select>
</div>

<div>
<label>Time From</label>
<input type="time" name="time_from" value="<?= $routine['time_from'] ?>">
</div>

<div>
<label>Time To</label>
<input type="time" name="time_to" value="<?= $routine['time_to'] ?>">
</div>

<div class="full">
<label>
<input type="checkbox" name="is_break"
<?= $routine['is_break']==1?'checked':'' ?>>
Break Period
</label>
</div>

<div>
<label>Subject</label>
<select name="subject_id">
<option value="">Select Subject</option>
<?php while($s=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?= $s['subject_id'] ?>"
<?= $routine['subject_id']==$s['subject_id']?'selected':'' ?>>
<?= $s['subject_name'] ?>
</option>
<?php } ?>
</select>
</div>

<div>
<label>Teacher</label>
<select name="teacher_id">
<option value="">Select Teacher</option>
<?php while($t=mysqli_fetch_assoc($teachers)){ ?>
<option value="<?= $t['teacher_id'] ?>"
<?= $routine['teacher_id']==$t['teacher_id']?'selected':'' ?>>
<?= $t['name'] ?>
</option>
<?php } ?>
</select>
</div>

<div class="full">
<button type="submit" name="update_routine" class="save-btn">
💾 Update Routine
</button>
</div>

</form>
</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
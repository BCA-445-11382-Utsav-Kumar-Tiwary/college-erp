<?php
session_start();
include "../config/db.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role']!='admin') {
    header("Location: ../login.php"); exit;
}

$subjects=mysqli_query($conn,"SELECT * FROM subjects");
$courses=mysqli_query($conn,"SELECT * FROM courses");

if(isset($_POST['add'])){
    mysqli_query($conn,"
        INSERT INTO class_routine
        (course_id, semester, subject_id, day, time)
        VALUES
        ('$_POST[course_id]','$_POST[semester]',
         '$_POST[subject_id]','$_POST[day]','$_POST[time]')
    ");
}
?>
<form method="post">
<h3>Add Class Routine</h3>

<select name="course_id" required>
<option>Course</option>
<?php while($c=mysqli_fetch_assoc($courses)){ ?>
<option value="<?= $c['course_id'] ?>"><?= $c['course_name'] ?></option>
<?php } ?>
</select><br><br>

<select name="semester" required>
<option>Semester</option>
<option>1</option><option>2</option><option>3</option>
<option>4</option><option>5</option><option>6</option>
</select><br><br>

<select name="subject_id" required>
<option>Subject</option>
<?php while($s=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?= $s['subject_id'] ?>"><?= $s['subject_name'] ?></option>
<?php } ?>
</select><br><br>

<input name="day" placeholder="Day (Mon)" required><br><br>
<input name="time" placeholder="Time (10-11 AM)" required><br><br>

<button name="add">Add Routine</button>
</form>

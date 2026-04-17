<?php
session_start();
include "../config/db.php";
if (!isset($_SESSION['user_id']) || $_SESSION['role']!='admin') {
    header("Location: ../login.php"); exit;
}

$subjects = mysqli_query($conn,"SELECT * FROM subjects");
$teachers = mysqli_query($conn,"SELECT * FROM teachers");

if(isset($_POST['assign'])){
    $subject=$_POST['subject_id'];
    $teacher=$_POST['teacher_id'];

    mysqli_query($conn,"
        INSERT INTO subject_teacher (subject_id, teacher_id)
        VALUES ('$subject','$teacher')
    ");
}
?>
<form method="post">
<h3>Assign Subject</h3>

<select name="subject_id" required>
<option value="">Subject</option>
<?php while($s=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?= $s['subject_id'] ?>"><?= $s['subject_name'] ?></option>
<?php } ?>
</select><br><br>

<select name="teacher_id" required>
<option value="">Teacher</option>
<?php while($t=mysqli_fetch_assoc($teachers)){ ?>
<option value="<?= $t['teacher_id'] ?>"><?= $t['name'] ?></option>
<?php } ?>
</select><br><br>

<button name="assign">Assign</button>
</form>

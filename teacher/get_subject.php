<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['teacher_id'])) {
    echo "<option value=''>Session expired</option>";
    exit;
}

$teacher_id = $_SESSION['teacher_id'];
$course_id  = $_GET['course_id'];
$semester   = $_GET['semester'];
$batch      = $_GET['batch'];

$q = mysqli_query($conn, "
    SELECT subject_id, subject_name 
    FROM subjects
    WHERE course_id='$course_id'
    AND semester='$semester'
    AND batch='$batch'
    AND teacher_id='$teacher_id'
");

echo "<option value=''>Select Subject</option>";

while ($row = mysqli_fetch_assoc($q)) {
    echo "<option value='{$row['subject_id']}'>
            {$row['subject_name']}
          </option>";
}
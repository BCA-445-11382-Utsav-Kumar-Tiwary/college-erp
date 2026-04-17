<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['teacher_id'])) {
    exit;
}

$teacher_id = $_SESSION['teacher_id'];

$course_id = $_GET['course_id'] ?? '';
$semester  = $_GET['semester'] ?? '';
$batch     = $_GET['batch'] ?? '';

$sql = "SELECT subject_id, subject_name 
        FROM subjects
        WHERE course_id = ?
          AND semester = ?
          AND batch = ?
          AND teacher_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iiii", $course_id, $semester, $batch, $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

echo "<option value=''>Select Subject</option>";

while ($row = $result->fetch_assoc()) {
    echo "<option value='{$row['subject_id']}'>
            {$row['subject_name']}
          </option>";
}
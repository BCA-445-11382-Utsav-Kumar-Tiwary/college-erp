
<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

// FK-safe: first unlink user if needed
mysqli_query($conn, "UPDATE students SET user_id=NULL WHERE student_id='$id'");
mysqli_query($conn, "DELETE FROM students WHERE student_id='$id'");

header("Location: view_students.php");
exit;

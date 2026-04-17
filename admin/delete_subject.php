<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= GET SUBJECT ID ================= */
$subject_id = $_GET['subject_id'] ?? '';

if ($subject_id == '') {
    die("Invalid Subject ID");
}

/* ================= DELETE SUBJECT ================= */
$delete = mysqli_query($conn, "
    DELETE FROM subjects 
    WHERE subject_id='$subject_id'
");

/* ================= ERROR CHECK ================= */
if (!$delete) {
    die("Delete Error: " . mysqli_error($conn));
}

/* ================= REDIRECT ================= */
header("Location: view_subjects.php");
exit;
?>
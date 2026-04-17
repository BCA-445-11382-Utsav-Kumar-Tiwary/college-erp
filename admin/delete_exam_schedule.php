<?php
require_once "../config/db.php";

/* ================= CHECK ID ================= */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Schedule ID not provided");
}

$id = intval($_GET['id']);

/* ================= DELETE ================= */
mysqli_query($conn, "
    DELETE FROM exam_schedule 
    WHERE schedule_id = '$id'
");

/* ================= REDIRECT ================= */
header("Location: view_exam_schedule.php");
exit;
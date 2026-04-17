<?php
require_once "../config/db.php";

$fee_id = $_GET['fee_id'];
$student_id = $_GET['student_id'];

mysqli_query($conn, "DELETE FROM fees WHERE fee_id='$fee_id'");

header("Location: view_fee.php?student_id=$student_id");
exit;

<?php
define('BASE_URL', '/college_erp/');
$host = "localhost";
$user = "root";
$pass = "";
$db   = "project";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}
?>

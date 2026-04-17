<?php
include "../config/db.php";
require_once "../config/mail.php";

$title = $_GET['title'] ?? '';
$description = $_GET['desc'] ?? '';

$res = mysqli_query($conn, "
    SELECT students.email 
    FROM students 
    JOIN users ON users.user_id = students.user_id
    WHERE users.role='student' 
    AND students.email IS NOT NULL 
    AND students.email != ''
");

while ($row = mysqli_fetch_assoc($res)) {

    $to = $row['email'];

    $subject = "📢 New Notice: $title";

    $message = "
        <div style='font-family:Arial;padding:10px'>
            <h2 style='color:#2563eb;'>New Notice Published</h2>
            <p><strong>Title:</strong> $title</p>
            <p><strong>Description:</strong><br>$description</p>
            <p><strong>Date:</strong> " . date('Y-m-d') . "</p>
        </div>
    ";

    sendMail($to, $subject, $message);
}
<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

/* ===== FETCH NOTICES ===== */
$notices = mysqli_query($conn, "
SELECT 
notice_id,
title,
description,
date,
posted_by
FROM notices
ORDER BY date DESC
");

/* ===== ERP UI ===== */
define('INSIDE_STUDENT', true);
include "../includes/student_header.php";
include "../includes/student_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/student_notices.css">

<div class="main-content">

<div class="notice-container">

<div class="page-header">
<h2>📢 College Notices</h2>
<p>Latest announcements & updates</p>
</div>

<div class="notice-list">

<?php if (mysqli_num_rows($notices) == 0): ?>

<div class="no-data">
No notices available
</div>

<?php else: ?>

<?php while ($n = mysqli_fetch_assoc($notices)): ?>

<div class="notice-card">

<div class="notice-title">
<?= htmlspecialchars($n['title']) ?>
</div>

<div class="notice-meta">
📅 <?= date("d M Y", strtotime($n['date'])) ?>
<?php if (!empty($n['posted_by'])): ?>
 | 👤 <?= htmlspecialchars($n['posted_by']) ?>
<?php endif; ?>
</div>

<div class="notice-desc">
<?= nl2br(htmlspecialchars($n['description'])) ?>
</div>

</div>

<?php endwhile; ?>

<?php endif; ?>

</div>

</div>

</div>

<?php include "../includes/student_footer.php"; ?>
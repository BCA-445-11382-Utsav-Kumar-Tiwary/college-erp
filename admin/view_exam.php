<?php
session_start();
require_once "../config/db.php";

/* ===== ADMIN AUTH CHECK ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== PUBLISH RESULT ===== */
if (isset($_GET['publish'])) {
    $id = (int) $_GET['publish'];
    mysqli_query($conn,"UPDATE exams SET result_published=1 WHERE exam_id=$id");
    header("Location: view_exam.php");
    exit;
}

/* ===== UNPUBLISH RESULT ===== */
if (isset($_GET['unpublish'])) {
    $id = (int) $_GET['unpublish'];
    mysqli_query($conn,"UPDATE exams SET result_published=0 WHERE exam_id=$id");
    header("Location: view_exam.php");
    exit;
}

/* ===== DELETE EXAM ===== */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    mysqli_query($conn,"DELETE FROM exams WHERE exam_id=$id");
    header("Location: view_exam.php");
    exit;
}

/* ===== FETCH EXAMS ===== */
$exams = mysqli_query($conn,"
SELECT e.*, c.course_name
FROM exams e
JOIN courses c ON c.course_id=e.course_id
ORDER BY e.exam_date DESC
");

define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-exam.css">

<div class="main-content">

<div class="admin-page-header">
    <h2>Exam Results</h2>
    <a href="add_exam.php" class="admin-btn-primary">+ Add Exam</a>
</div>

<div class="admin-card">
<div class="admin-card-body">

<table class="admin-table">

<thead>
<tr>
<th>Exam</th>
<th>Course</th>
<th>Semester</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php if($exams && mysqli_num_rows($exams)>0){ 
while($e=mysqli_fetch_assoc($exams)){ ?>

<tr>

<td><?= htmlspecialchars($e['exam_name']) ?></td>
<td><?= htmlspecialchars($e['course_name']) ?></td>
<td><?= $e['semester'] ?></td>
<td><?= date("d M Y", strtotime($e['exam_date'])) ?></td>

<td>
<?php if($e['result_published']==1){ ?>
<span class="admin-badge success">Published</span>
<?php } else { ?>
<span class="admin-badge warning">Unpublished</span>
<?php } ?>
</td>

<td class="admin-actions">

<a href="edit_exam.php?exam_id=<?= $e['exam_id'] ?>" 
class="admin-btn-edit">
<i class="fas fa-edit"></i>
</a>

<?php if($e['result_published']==0){ ?>
<a href="?publish=<?= $e['exam_id'] ?>"
class="admin-btn-publish"
onclick="return confirm('Publish result?')">
Publish
</a>
<?php } else { ?>
<a href="?unpublish=<?= $e['exam_id'] ?>"
class="admin-btn-unpublish"
onclick="return confirm('Unpublish result?')">
Unpublish
</a>
<?php } ?>

<a href="?delete=<?= $e['exam_id'] ?>"
class="admin-btn-delete"
onclick="return confirm('Delete exam?')">
<i class="fas fa-trash"></i>
</a>

</td>

</tr>

<?php }} else { ?>

<tr>
<td colspan="6" class="admin-no-data">
No exams found
</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</div>

<?php include "../includes/admin_footer.php"; ?>
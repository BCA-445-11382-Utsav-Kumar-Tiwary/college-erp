<?php
require_once "../config/db.php";

/* ================= GET MARK ID ================= */
if (!isset($_GET['id'])) {
    die("Mark ID not provided");
}

$mark_id = intval($_GET['id']);

/* ================= FETCH MARK DATA ================= */
$mark_q = mysqli_query($conn, "
    SELECT * FROM marks WHERE mark_id='$mark_id'
");

if (mysqli_num_rows($mark_q) == 0) {
    die("Record not found");
}

$mark = mysqli_fetch_assoc($mark_q);

/* ================= UPDATE MARK ================= */
if (isset($_POST['update'])) {

    $marks_obtained = intval($_POST['marks_obtained']);

    mysqli_query($conn, "
        UPDATE marks 
        SET marks_obtained='$marks_obtained'
        WHERE mark_id='$mark_id'
    ");

    header("Location: view_marks.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Marks</title>
    <style>
        label { display: block; margin-top: 10px; }
        input { padding: 5px; width: 200px; }
    </style>
</head>
<body>

<h2>Edit Marks</h2>

<form method="post">
    <label>Student ID:</label>
    <input type="text" value="<?= $mark['student_id'] ?>" readonly>

    <label>Exam ID:</label>
    <input type="text" value="<?= $mark['exam_id'] ?>" readonly>

    <label>Subject ID:</label>
    <input type="text" value="<?= $mark['subject_id'] ?>" readonly>

    <label>Marks Obtained:</label>
    <input type="number" name="marks_obtained"
           value="<?= $mark['marks_obtained'] ?>" required>

    <br><br>
    <button type="submit" name="update">Update Marks</button>
</form>

<br>
<a href="view_marks.php">⬅ Back</a>

</body>
</html>
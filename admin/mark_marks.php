<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

require_once "../config/db.php";

/* ================= INPUT ================= */
$course_id = $_GET['course_id'] ?? '';
$semester  = $_GET['semester'] ?? '';
$batch     = $_GET['batch'] ?? '';
$exam_id   = $_GET['exam_id'] ?? '';

$msg = "";

/* ================= COURSES ================= */
$courses = mysqli_query($conn, "SELECT course_id, course_name FROM courses");

/* ================= EXAMS (FIXED) ================= */
$exams = [];
if ($course_id && $semester && $batch) {
    $stmt = $conn->prepare("
        SELECT DISTINCT e.exam_id, e.exam_name
        FROM exam_schedule es
        JOIN exams e ON e.exam_id = es.exam_id
        WHERE es.course_id = ?
          AND es.semester  = ?
          AND es.batch     = ?
    ");
    $stmt->bind_param("iii", $course_id, $semester, $batch);
    $stmt->execute();
    $exams = $stmt->get_result();
}

/* ================= SUBJECTS ================= */
$subjects = [];
if ($exam_id) {
    $stmt = $conn->prepare("
        SELECT s.subject_id, s.subject_name
        FROM exam_subjects es
        JOIN subjects s ON s.subject_id = es.subject_id
        WHERE es.exam_id = ?
    ");
    $stmt->bind_param("i", $exam_id);
    $stmt->execute();
    $subjects = $stmt->get_result();
}

/* ================= STUDENTS ================= */
$students = [];
if ($course_id && $semester && $batch) {
    $stmt = $conn->prepare("
        SELECT student_id, name
        FROM students
        WHERE course_id = ?
          AND semester  = ?
          AND batch     = ?
        ORDER BY student_id
    ");
    $stmt->bind_param("iii", $course_id, $semester, $batch);
    $stmt->execute();
    $students = $stmt->get_result();
}

/* ================= SAVE MARKS ================= */
if (isset($_POST['save_marks'])) {

    $exam_id    = $_POST['exam_id'];
    $subject_id = $_POST['subject_id'];

    foreach ($_POST['marks'] as $student_id => $marks) {
        $stmt = $conn->prepare("
            INSERT INTO marks (student_id, exam_id, subject_id, marks_obtained)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE marks_obtained = ?
        ");
        $stmt->bind_param("iiiii", $student_id, $exam_id, $subject_id, $marks, $marks);
        $stmt->execute();
    }

    $msg = "✅ Marks saved successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher – Marks Entry</title>
<style>
table { border-collapse: collapse; width: 90%; }
th, td { border: 1px solid #000; padding: 6px; text-align: center; }
th { background: #eee; }
</style>
</head>
<body>

<h2>Teacher – Marks Entry</h2>
<a href="dashboard.php">⬅ Back</a>
<hr>

<?php if ($msg) echo "<b>$msg</b><br><br>"; ?>

<form method="get">

Course:
<select name="course_id" required>
<option value="">-- Select Course --</option>
<?php while($c=mysqli_fetch_assoc($courses)){ ?>
<option value="<?= $c['course_id'] ?>" <?= ($course_id==$c['course_id'])?'selected':'' ?>>
<?= $c['course_name'] ?>
</option>
<?php } ?>
</select>

Semester:
<select name="semester" required>
<option value="">-- Select --</option>
<?php for($i=1;$i<=6;$i++){ ?>
<option value="<?= $i ?>" <?= ($semester==$i)?'selected':'' ?>><?= $i ?></option>
<?php } ?>
</select>

Batch:
<select name="batch" required>
<option value="">-- Select --</option>
<option value="1" <?= ($batch=='1')?'selected':'' ?>>Batch 1</option>
<option value="2" <?= ($batch=='2')?'selected':'' ?>>Batch 2</option>
<option value="3" <?= ($batch=='3')?'selected':'' ?>>Batch 3</option>
</select>

Exam:
<select name="exam_id" required>
<option value="">-- Select Exam --</option>
<?php if($exams) while($e=mysqli_fetch_assoc($exams)){ ?>
<option value="<?= $e['exam_id'] ?>" <?= ($exam_id==$e['exam_id'])?'selected':'' ?>>
<?= $e['exam_name'] ?>
</option>
<?php } ?>
</select>

<button type="submit">Load</button>
</form>

<hr>

<?php if ($exam_id && $subjects && $students) { ?>

<form method="post">
<input type="hidden" name="exam_id" value="<?= $exam_id ?>">

Subject:
<select name="subject_id" required>
<option value="">-- Select Subject --</option>
<?php while($s=mysqli_fetch_assoc($subjects)){ ?>
<option value="<?= $s['subject_id'] ?>"><?= $s['subject_name'] ?></option>
<?php } ?>
</select>

<br><br>

<table>
<tr>
<th>Student ID</th>
<th>Name</th>
<th>Marks</th>
</tr>

<?php while($st=mysqli_fetch_assoc($students)){ ?>
<tr>
<td><?= $st['student_id'] ?></td>
<td><?= $st['name'] ?></td>
<td><input type="number" name="marks[<?= $st['student_id'] ?>]" required></td>
</tr>
<?php } ?>
</table>

<br>
<button type="submit" name="save_marks">Save Marks</button>
</form>

<?php } ?>

</body>
</html>
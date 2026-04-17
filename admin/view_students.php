<?php  
session_start();  
require_once "../config/db.php";  

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {  
    header("Location: ../login.php");  
    exit;  
}

/* ================= FILTER INPUT ================= */
$student_id = $_GET['student_id'] ?? '';  
$name       = $_GET['name'] ?? '';  
$course_id  = $_GET['course_id'] ?? '';  
$semester   = $_GET['semester'] ?? '';  
$batch      = $_GET['batch'] ?? '';  

/* ================= QUERY ================= */
$sql = "
SELECT s.student_id, s.name, s.email, c.course_name,
       s.semester, s.batch
FROM students s
JOIN courses c ON s.course_id = c.course_id
WHERE 1
";

if ($student_id != '') {  
    $sql .= " AND s.student_id LIKE '%$student_id%'";  
}  
if ($name != '') {  
    $sql .= " AND s.name LIKE '%$name%'";  
}  
if ($course_id != '') {  
    $sql .= " AND s.course_id = '$course_id'";  
}  
if ($semester != '') {  
    $sql .= " AND s.semester = '$semester'";  
}  
if ($batch != '') {  
    $sql .= " AND s.batch = '$batch'";  
}  

$sql .= " ORDER BY s.student_id";  
$result = mysqli_query($conn, $sql);  

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);  
include "../includes/admin_header.php";  
include "../includes/admin_sidebar.php";  
?>

<link rel="stylesheet" href="../assets/css/view-students.css">

<div class="main-content view-students-page">

    <!-- HEADER -->
    <div class="erp-page-header">
        <h1>Students</h1>
        <a href="add_student.php" class="erp-btn-primary">➕ Add Student</a>
    </div>

    <!-- FILTER -->
    <div class="erp-card">
        <form method="get" class="erp-filter-grid">

            <input type="text" name="student_id" placeholder="Student ID"
                   value="<?= htmlspecialchars($student_id) ?>">

            <input type="text" name="name" placeholder="Student Name"
                   value="<?= htmlspecialchars($name) ?>">

            <!-- COURSE DROPDOWN -->
            <select name="course_id">
                <option value="">Course</option>
                <?php
                $c = mysqli_query($conn,"SELECT * FROM courses");
                while($row=mysqli_fetch_assoc($c)){
                    $sel = ($course_id==$row['course_id']) ? "selected" : "";
                    echo "<option value='{$row['course_id']}' $sel>"
                        .htmlspecialchars($row['course_name'])."</option>";
                }
                ?>
            </select>

            <!-- SEMESTER -->
            <select name="semester">
                <option value="">Semester</option>
                <?php for($i=1;$i<=8;$i++){  
                    $sel = ($semester==$i)?"selected":"";  
                    echo "<option value='$i' $sel>Semester $i</option>";  
                } ?>
            </select>

            <!-- BATCH -->
            <select name="batch">
                <option value="">Batch</option>
                <option value="1" <?= $batch=="1"?"selected":"" ?>>Batch 1</option>
                <option value="2" <?= $batch=="2"?"selected":"" ?>>Batch 2</option>
                <option value="3" <?= $batch=="3"?"selected":"" ?>>Batch 3</option>
            </select>

            <button class="erp-btn-dark">🔍 Apply</button>

        </form>
    </div>

    <!-- TABLE -->
    <div class="erp-card">
        <div class="erp-table-wrap">

            <table class="erp-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Batch</th>
                        <th width="180">Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if(mysqli_num_rows($result)>0): ?>
                    <?php while($row=mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['course_name']) ?></td>
                            <td><?= htmlspecialchars($row['semester']) ?></td>
                            <td>Batch <?= htmlspecialchars($row['batch']) ?></td>

                            <td class="action-btns">

                                <!-- EDIT -->
                                <a class="erp-btn-sm erp-btn-edit"
                                   href="edit_student.php?student_id=<?= urlencode($row['student_id']) ?>">
                                   ✏ Edit
                                </a>

                                <!-- DELETE -->
                                <a class="erp-btn-sm erp-btn-delete"
                                   href="delete_student.php?student_id=<?= urlencode($row['student_id']) ?>"
                                   onclick="return confirm('Delete this student?')">
                                   🗑 Delete
                                </a>

                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center">
                            No records found
                        </td>
                    </tr>
                <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
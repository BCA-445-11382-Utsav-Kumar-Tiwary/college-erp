<?php  
session_start();  
require_once "../config/db.php";  

/* ===== SECURITY ===== */  
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {  
    header("Location: ../login.php");  
    exit;  
}  

define("INSIDE_PARENT", true);  

$user_id = $_SESSION['user_id'];  

/* ===== GET CHILD ===== */  
$p = mysqli_fetch_assoc(mysqli_query($conn,"  
SELECT student_id FROM parents WHERE user_id='$user_id'  
"));  

$student_id = $p['student_id'] ?? 0;  

/* ===== FETCH EXAMS ===== */  
$exams = mysqli_query($conn,"  
SELECT exam_id, exam_name  
FROM exams  
ORDER BY exam_id DESC  
");  

/* ===== SELECTED EXAM ===== */  
$exam_id = $_GET['exam_id'] ?? '';  

/* ===== RESULT DATA ===== */  
$rows = [];  
$total = 0;  
$max = 0;  
$subjects = [];  
$marks = [];  

if($exam_id){  

$result = mysqli_query($conn,"  
SELECT   
    s.subject_name,  
    m.marks_obtained,  
    100 AS max_marks  
FROM marks m  
JOIN subjects s ON s.subject_id = m.subject_id  
WHERE m.student_id = '$student_id'  
AND m.exam_id = '$exam_id'  
");  

while($r = mysqli_fetch_assoc($result)){  
    $rows[] = $r;  
    $subjects[] = $r['subject_name'];  
    $marks[] = $r['marks_obtained'];  
    $total += $r['marks_obtained'];  
    $max += $r['max_marks'];  
}  

}  

$percentage = ($max > 0) ? ($total / $max * 100) : 0;  
?>  


<?php include "../includes/parent_header.php"; ?>  
<?php include "../includes/parent_sidebar.php"; ?>  

<link rel="stylesheet" href="../assets/css/parent_exam_result.css">  

<div class="main-content">  

<div class="exam-result-wrapper">  

<div class="exam-card">  

<h2>📄 Exam Wise Result</h2>  

<!-- ===== EXAM DROPDOWN ===== -->  
<form method="get" class="exam-filter">  

<select name="exam_id" required>  
<option value="">Select Exam</option>  

<?php while($e = mysqli_fetch_assoc($exams)){ ?>  
<option value="<?= $e['exam_id'] ?>"  
<?= ($exam_id == $e['exam_id']) ? 'selected' : '' ?>>  
<?= htmlspecialchars($e['exam_name']) ?>  
</option>  
<?php } ?>  

</select>  

<button class="btn-primary">Show Result</button>  

</form>  


<!-- ===== RESULT TABLE ===== -->  
<?php if($exam_id && count($rows) > 0){ ?>  

<table class="result-table">  
<tr>  
<th>Subject</th>  
<th>Marks</th>  
<th>Max</th>  
</tr>  

<?php foreach($rows as $r){ ?>  
<tr>  
<td><?= htmlspecialchars($r['subject_name']) ?></td>  
<td><?= $r['marks_obtained'] ?></td>  
<td><?= $r['max_marks'] ?></td>  
</tr>  
<?php } ?>  

<tr class="total-row">  
<th>Total</th>  
<th><?= $total ?></th>  
<th><?= $max ?></th>  
</tr>  

</table>  


<div class="result-box <?= ($percentage >= 40) ? 'pass' : 'fail' ?>">  
<?= ($percentage >= 40) ? "PASS ✅" : "FAIL ❌" ?>  
(<?= round($percentage,2) ?>%)  
</div>  

<canvas id="chart"></canvas>  

<?php } elseif($exam_id){ ?>  

<p style="margin-top:20px;color:#888;">No result found for this exam</p>  

<?php } ?>  

</div>  
</div>  
</div>  


<?php include "../includes/parent_footer.php"; ?>  


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>  

<script>  
<?php if(count($rows) > 0){ ?>  
new Chart(document.getElementById("chart"),{  
type:"bar",  
data:{  
labels: <?= json_encode($subjects) ?>,  
datasets:[{  
label:"Marks",  
data: <?= json_encode($marks) ?>,  
backgroundColor:"#3b82f6"  
}]  
},  
options:{  
responsive:true,  
plugins:{  
legend:{display:false}  
}  
}  
});  
<?php } ?>  
</script>
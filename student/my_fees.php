<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* ================= FETCH STUDENT ================= */
$student_q = mysqli_query($conn, "
    SELECT student_id, name, course_id, semester, batch
    FROM students
    WHERE user_id = '$user_id'
");

if (mysqli_num_rows($student_q) == 0) {
    die("<h3>Student record not found</h3>");
}

$student = mysqli_fetch_assoc($student_q);
$student_id = $student['student_id'];

/* ================= TOTAL FEE ================= */
$fs = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT total_fee 
    FROM fee_structure
    WHERE course_id='{$student['course_id']}'
      AND semester='{$student['semester']}'
      AND batch='{$student['batch']}'
    LIMIT 1
"));

$total_fee = $fs['total_fee'] ?? 0;

/* ================= PAID ================= */
$paid = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT 
        SUM(paid_amount) AS total_paid,
        MAX(payment_date) AS last_payment
    FROM fees
    WHERE student_id='$student_id'
"));

$total_paid   = $paid['total_paid'] ?? 0;
$last_payment = $paid['last_payment'] ?? 'N/A';

$due_amount = max(0, $total_fee - $total_paid);

/* ================= HISTORY ================= */
$history = mysqli_query($conn, "
    SELECT paid_amount, payment_date
    FROM fees
    WHERE student_id='$student_id'
    ORDER BY payment_date DESC
");

/* ===== UI ===== */
define('INSIDE_STUDENT', true);
include "../includes/student_header.php";
include "../includes/student_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/student_fee.css">

<div class="main-content">

<div class="fee-container">

<div class="page-header">
<h2>💳 My Fees</h2>
<p>View fee payment details</p>
</div>

<div class="fee-summary-card">

<div class="student-info">
<p><b>Student ID:</b> <?= $student_id ?></p>
<p><b>Name:</b> <?= htmlspecialchars($student['name']) ?></p>
</div>

<div class="fee-grid">

<div class="fee-box total">
<h4>Total Fee</h4>
<p>₹ <?= number_format($total_fee) ?></p>
</div>

<div class="fee-box paid">
<h4>Total Paid</h4>
<p>₹ <?= number_format($total_paid) ?></p>
</div>

<div class="fee-box due">
<h4>Due Amount</h4>
<p>₹ <?= number_format($due_amount) ?></p>
</div>

<div class="fee-box status">
<h4>Status</h4>
<p><?= ($due_amount==0) ? "PAID" : "DUE" ?></p>
</div>

</div>

<div class="last-payment">
<b>Last Payment:</b> <?= $last_payment ?>
</div>

</div>

<div class="history-card">

<div class="card-header">
<h3>Payment History</h3>
<button onclick="window.print()" class="print-btn">
🖨 Print
</button>
</div>

<div class="table-responsive">

<table class="fee-table">
<thead>
<tr>
<th>#</th>
<th>Paid Amount</th>
<th>Date</th>
</tr>
</thead>

<tbody>

<?php
$i=1;
if(mysqli_num_rows($history)>0){
while($h=mysqli_fetch_assoc($history)){
?>
<tr>
<td><?= $i++ ?></td>
<td>₹ <?= number_format($h['paid_amount']) ?></td>
<td><?= $h['payment_date'] ?></td>
</tr>
<?php } } else { ?>
<tr>
<td colspan="3">No payment record found</td>
</tr>
<?php } ?>

</tbody>
</table>

</div>
</div>

<a href="dashboard.php" class="back-btn">
← Back to Dashboard
</a>

</div>

</div>

<?php include "../includes/student_footer.php"; ?>
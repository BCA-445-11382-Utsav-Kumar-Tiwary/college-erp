<?php
session_start();
include "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header("Location: ../login.php");
    exit;
}

define("INSIDE_PARENT", true);

$user_id = $_SESSION['user_id'];

/* ===== GET STUDENT LINKED WITH PARENT ===== */
$pq = mysqli_query($conn,"
    SELECT student_id 
    FROM parents 
    WHERE user_id='$user_id'
");

if (mysqli_num_rows($pq) == 0) {
    die("<h3>No student linked with this parent.</h3>");
}

$p = mysqli_fetch_assoc($pq);
$student_id = $p['student_id'];

/* ===== FETCH FEES ===== */
$fees = mysqli_query($conn,"
    SELECT total_amount, paid_amount, due_amount
    FROM fees
    WHERE student_id='$student_id'
");
?>

<?php include "../includes/parent_header.php"; ?>
<?php include "../includes/parent_sidebar.php"; ?>

<link rel="stylesheet" href="../assets/css/parent_fees.css">

<div class="main-content">

<div class="fees-wrapper">

<div class="fees-card">

<h2>💰 Student Fee Details</h2>

<?php if(mysqli_num_rows($fees)==0){ ?>

<div class="no-data">
No fee record found
</div>

<?php } else { ?>

<table class="fees-table">

<tr>
<th>Total Amount</th>
<th>Paid Amount</th>
<th>Due Amount</th>
<th>Status</th>
</tr>

<?php while($f=mysqli_fetch_assoc($fees)){ ?>

<tr>
<td>₹ <?= number_format($f['total_amount']) ?></td>
<td>₹ <?= number_format($f['paid_amount']) ?></td>
<td class="due">₹ <?= number_format($f['due_amount']) ?></td>

<td>
<?php if($f['due_amount'] > 0){ ?>
<span class="badge due-badge">Due</span>
<?php } else { ?>
<span class="badge paid-badge">Paid</span>
<?php } ?>
</td>

</tr>

<?php } ?>

</table>

<?php } ?>

<a href="dashboard.php" class="back-btn">⬅ Back to Dashboard</a>

</div>
</div>

</div>

<?php include "../includes/parent_footer.php"; ?>
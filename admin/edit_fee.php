<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== GET FEE ID ===== */
$fee_id = $_GET['fee_id'] ?? '';
if (!$fee_id) {
    die("Invalid Request");
}

/* ===== FETCH DATA ===== */
$fee = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT * FROM fees WHERE fee_id='$fee_id'
"));

if (!$fee) {
    die("Fee record not found");
}

/* ===== UPDATE ===== */
if (isset($_POST['update'])) {

    $paid_amount  = $_POST['paid_amount'];
    $payment_date = $_POST['payment_date'];

    mysqli_query($conn,"
        UPDATE fees SET
        paid_amount='$paid_amount',
        payment_date='$payment_date'
        WHERE fee_id='$fee_id'
    ");

    header("Location: view_fee.php?student_id=".$fee['student_id']);
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/edit_fee_personal.css">

<div class="main-content">

<div class="editfee-page">

    <div class="editfee-header">
        <h1>Edit Fee Payment</h1>

        <a href="view_fee.php?student_id=<?= $fee['student_id'] ?>"
           class="editfee-back-btn">
           ← Back
        </a>
    </div>

    <div class="editfee-card">

        <form method="post" class="editfee-form">

            <div class="editfee-group">
                <label>Paid Amount</label>
                <input type="number"
                       name="paid_amount"
                       value="<?= $fee['paid_amount'] ?>"
                       required>
            </div>

            <div class="editfee-group">
                <label>Payment Date</label>
                <input type="date"
                       name="payment_date"
                       value="<?= $fee['payment_date'] ?>"
                       required>
            </div>

            <button type="submit" name="update" class="editfee-submit">
                💾 Update Payment
            </button>

        </form>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
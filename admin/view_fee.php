<?php
session_start();
require_once "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";

/* ================= STUDENT LIST ================= */
$students = mysqli_query($conn, "
    SELECT student_id, name 
    FROM students
");

/* ================= GET STUDENT ID ================= */
$student_id = $_GET['student_id'] ?? '';

$student = null;
$total_fee = 0;
$total_paid = 0;
$due_amount = 0;
$last_payment = null;
$payments = [];

if ($student_id != '') {

    $student = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT * FROM students 
        WHERE student_id='$student_id'
    "));

    if ($student) {

        $fee_structure = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT total_fee 
            FROM fee_structure
            WHERE course_id='{$student['course_id']}'
              AND semester='{$student['semester']}'
              AND batch='{$student['batch']}'
            LIMIT 1
        "));

        $total_fee = $fee_structure['total_fee'] ?? 0;

        $paid_row = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT 
                SUM(paid_amount) AS total_paid,
                MAX(payment_date) AS last_payment
            FROM fees
            WHERE student_id='$student_id'
        "));

        $total_paid   = $paid_row['total_paid'] ?? 0;
        $last_payment = $paid_row['last_payment'];
        $due_amount   = max(0, $total_fee - $total_paid);

        $payments = mysqli_query($conn, "
            SELECT fee_id, paid_amount, payment_date
            FROM fees
            WHERE student_id='$student_id'
            ORDER BY payment_date DESC
        ");
    }
}
?>

<!-- =========================
     MAIN CONTENT
========================= -->
<div class="main-content">

    <h1 class="page-title">Fee Report</h1>

    <!-- SEARCH CARD -->
    <form method="get" class="fee-search-card">
        <label>Select Student</label>
        <select name="student_id" required>
            <option value="">-- Select Student --</option>
            <?php while ($s = mysqli_fetch_assoc($students)) { ?>
                <option value="<?= $s['student_id'] ?>"
                    <?= ($student_id == $s['student_id']) ? 'selected' : '' ?>>
                    <?= $s['student_id'] ?> - <?= htmlspecialchars($s['name']) ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">
            🔍 View
        </button>
    </form>

    <?php if ($student): ?>

    <!-- SUMMARY -->
    <div class="fee-summary">

        <div class="fee-box fee-total">
            <span>Total Fee</span>
            <h3>₹ <?= number_format($total_fee) ?></h3>
        </div>

        <div class="fee-box fee-paid">
            <span>Total Paid</span>
            <h3>₹ <?= number_format($total_paid) ?></h3>
        </div>

        <div class="fee-box fee-due">
            <span>Due Amount</span>
            <h3>₹ <?= number_format($due_amount) ?></h3>
        </div>

    </div>

    <!-- STUDENT SUMMARY -->
    <div class="card">
        <div class="card-body">

            <h2 class="section-title">Student Fee Summary</h2>

            <table class="erp-table">
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Total Fee</th>
                    <th>Total Paid</th>
                    <th>Due</th>
                    <th>Status</th>
                    <th>Last Payment</th>
                </tr>
                <tr>
                    <td><?= $student['student_id'] ?></td>
                    <td><?= htmlspecialchars($student['name']) ?></td>
                    <td>₹ <?= $total_fee ?></td>
                    <td>₹ <?= $total_paid ?></td>
                    <td>₹ <?= $due_amount ?></td>
                    <td>
                        <span class="<?= ($due_amount == 0) ? 'badge-success' : 'badge-danger' ?>">
                            <?= ($due_amount == 0) ? 'Paid' : 'Due' ?>
                        </span>
                    </td>
                    <td><?= $last_payment ?></td>
                </tr>
            </table>

        </div>
    </div>

    <!-- PAYMENT HISTORY -->
    <div class="card">
        <div class="card-body">

            <h2 class="section-title">Payment History</h2>

            <table class="erp-table">
                <tr>
                    <th>#</th>
                    <th>Paid Amount</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>

                <?php $i=1; while ($p = mysqli_fetch_assoc($payments)) { ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td>₹ <?= $p['paid_amount'] ?></td>
                    <td><?= $p['payment_date'] ?></td>
                    <td>
                        <a href="edit_fee.php?fee_id=<?= $p['fee_id'] ?>"
                           class="btn-action btn-edit">✏ Edit</a>

                        <a href="delete_fee.php?fee_id=<?= $p['fee_id'] ?>&student_id=<?= $student_id ?>"
                           onclick="return confirm('Delete this payment?')"
                           class="btn-action btn-delete">🗑 Delete</a>
                    </td>
                </tr>
                <?php } ?>
            </table>

        </div>
    </div>

    <?php endif; ?>

</div>

<?php include "../includes/admin_footer.php"; ?>
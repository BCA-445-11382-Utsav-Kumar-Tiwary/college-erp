<?php
require_once "../config/db.php";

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

    /* ================= STUDENT DETAILS ================= */
    $student = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT * FROM students 
        WHERE student_id='$student_id'
    "));

    if ($student) {

        /* ================= TOTAL FEE ================= */
        $fee_structure = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT total_fee 
            FROM fee_structure
            WHERE course_id='{$student['course_id']}'
              AND semester='{$student['semester']}'
              AND batch='{$student['batch']}'
            LIMIT 1
        "));

        $total_fee = $fee_structure['total_fee'] ?? 0;

        /* ================= TOTAL PAID ================= */
        $paid_row = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT 
                SUM(paid_amount) AS total_paid,
                MAX(payment_date) AS last_payment
            FROM fees
            WHERE student_id='$student_id'
        "));

        $total_paid   = $paid_row['total_paid'] ?? 0;
        $last_payment = $paid_row['last_payment'];

        /* ================= DUE ================= */
        $due_amount = max(0, $total_fee - $total_paid);

        /* ================= PAYMENT HISTORY ================= */
        $payments = mysqli_query($conn, "
            SELECT fee_id, paid_amount, payment_date
            FROM fees
            WHERE student_id='$student_id'
            ORDER BY payment_date DESC
        ");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Fee Report</title>
    <style>
        table { border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }

        @media print {
            body * { visibility: hidden; }
            .print-area, .print-area * { visibility: visible; }
            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()">🖨 Print</button>
</div>

<div class="print-area">

<h2>Admin – Fee Report</h2>

<form method="get" class="no-print">
    Select Student:
    <select name="student_id" required>
        <option value="">-- Select Student --</option>
        <?php while ($s = mysqli_fetch_assoc($students)) { ?>
            <option value="<?= $s['student_id'] ?>"
                <?= ($student_id == $s['student_id']) ? 'selected' : '' ?>>
                <?= $s['student_id'] ?> - <?= $s['name'] ?>
            </option>
        <?php } ?>
    </select>
    <button type="submit">View</button>
</form>

<hr>

<?php if ($student) { ?>

<h3>Student Fee Summary</h3>

<table>
<tr>
    <th>Student ID</th>
    <th>Name</th>
    <th>Total Fee</th>
    <th>Total Paid</th>
    <th>Due Amount</th>
    <th>Status</th>
    <th>Last Payment</th>
</tr>
<tr>
    <td><?= $student['student_id'] ?></td>
    <td><?= $student['name'] ?></td>
    <td><?= $total_fee ?></td>
    <td><?= $total_paid ?></td>
    <td><?= $due_amount ?></td>
    <td><?= ($due_amount == 0) ? 'Paid' : 'Due' ?></td>
    <td><?= $last_payment ?></td>
</tr>
</table>

<br>

<h3>Payment History</h3>

<table>
<tr>
    <th>#</th>
    <th>Paid Amount</th>
    <th>Date</th>
    <th class="no-print">Action</th>
</tr>

<?php $i=1; while ($p = mysqli_fetch_assoc($payments)) { ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= $p['paid_amount'] ?></td>
    <td><?= $p['payment_date'] ?></td>
    <td class="no-print">
        <a href="edit_fee.php?fee_id=<?= $p['fee_id'] ?>">✏️ Edit</a> |
        <a href="delete_fee.php?fee_id=<?= $p['fee_id'] ?>&student_id=<?= $student_id ?>"
           onclick="return confirm('Are you sure?')">
           🗑 Delete
        </a>
    </td>
</tr>
<?php } ?>

</table>

<?php } ?>

<br>
<a href="dashboard.php" class="no-print">⬅ Back</a>

</div>

</body>
</html>

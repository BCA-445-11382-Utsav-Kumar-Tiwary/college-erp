<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= STUDENT LIST ================= */
$students = mysqli_query($conn, "
    SELECT student_id, name, course_id, semester, batch
    FROM students
");

/* ================= SAVE FEE ================= */
if (isset($_POST['save'])) {

    $student_id  = $_POST['student_id'];
    $paid_amount = $_POST['paid_amount'];

    /* STUDENT DETAILS */
    $st = mysqli_fetch_assoc(
        mysqli_query($conn, "
            SELECT course_id, semester, batch
            FROM students
            WHERE student_id='$student_id'
        ")
    );

    /* TOTAL FEE FROM STRUCTURE */
    $fs = mysqli_fetch_assoc(
        mysqli_query($conn, "
            SELECT total_fee
            FROM fee_structure
            WHERE course_id='{$st['course_id']}'
              AND semester='{$st['semester']}'
              AND batch='{$st['batch']}'
        ")
    );

    if (!$fs) {
        die("Fee structure not found for this student");
    }

    $total_fee = $fs['total_fee'];

    /* ALREADY PAID */
    $paidRow = mysqli_fetch_assoc(
        mysqli_query($conn, "
            SELECT SUM(paid_amount) AS total_paid
            FROM fees
            WHERE student_id='$student_id'
        ")
    );

    $already_paid = $paidRow['total_paid'] ?? 0;

    /* VALIDATION */
    if (($already_paid + $paid_amount) > $total_fee) {
        die("Paid amount exceeds total fee");
    }

    $due_amount = $total_fee - ($already_paid + $paid_amount);

    /* INSERT PAYMENT */
    mysqli_query($conn, "
        INSERT INTO fees
        (student_id, total_amount, paid_amount, due_amount, payment_date)
        VALUES
        ('$student_id', '$total_fee', '$paid_amount', '$due_amount', CURDATE())
    ");

    header("Location: view_fee.php?student_id=$student_id");
    exit;
}

/* ================= ERP LAYOUT ================= */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<!-- =========================
     MAIN CONTENT
========================= -->
<div class="main-content">

    <div class="page-header">
        <h1>Add Fee</h1>
        <a href="view_fee.php" class="btn-secondary">← View Fees</a>
    </div>

    <div class="card">
        <div class="card-body">

            <form method="post" class="erp-form">

                <div class="form-group">
                    <label>Select Student</label>
                    <select name="student_id" required>
                        <option value="">-- Select Student --</option>
                        <?php while ($s = mysqli_fetch_assoc($students)): ?>
                            <option value="<?= $s['student_id'] ?>">
                                <?= $s['student_id'] ?> - <?= htmlspecialchars($s['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Paid Amount</label>
                    <input type="number"
                           name="paid_amount"
                           placeholder="Enter paid amount"
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="save" class="btn-primary">
                        <i class="fas fa-save"></i> Save Fee
                    </button>

                    <a href="dashboard.php" class="btn-light">
                        Back to Dashboard
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
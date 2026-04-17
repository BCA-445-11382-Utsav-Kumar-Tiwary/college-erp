<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$msg = "";
$error = "";

/* ===== FETCH STUDENTS ===== */
$students = mysqli_query($conn,"SELECT student_id,name FROM students");

if (isset($_POST['add'])) {

    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = mysqli_query($conn,"
        SELECT user_id FROM users WHERE username='$username'
    ");

    if (mysqli_num_rows($check) > 0) {
        $error = "Username already exists. Please choose another.";
    } else {

        mysqli_query($conn,"
            INSERT INTO users(username,password,role)
            VALUES('$username','$password','parent')
        ");
        $user_id = mysqli_insert_id($conn);

        mysqli_query($conn,"
            INSERT INTO parents
            (user_id, student_id, relation, name, mobile, email, address)
            VALUES(
                '$user_id',
                '{$_POST['student_id']}',
                '{$_POST['relation']}',
                '{$_POST['name']}',
                '{$_POST['mobile']}',
                '{$_POST['email']}',
                '{$_POST['address']}'
            )
        ");

        $msg = "Parent added successfully";
    }
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<!-- PAGE SPECIFIC CSS -->
<link rel="stylesheet" href="../assets/css/admin-parent.css">

<div class="main-content">

    <div class="page-header">
        <h1>Add Parent</h1>
        <a href="view_parents.php" class="btn-secondary">← Back</a>
    </div>

    <div class="card form-wrapper">
        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert-error"><?= $error ?></div>
            <?php endif; ?>

            <?php if ($msg): ?>
                <div class="alert-success"><?= $msg ?></div>
            <?php endif; ?>

            <form method="post">

                <div class="form-grid">

                    <div class="form-group full">
                        <label>Select Student</label>
                        <select name="student_id" required>
                            <option value="">-- Select Student --</option>
                            <?php while($s=mysqli_fetch_assoc($students)){ ?>
                                <option value="<?= $s['student_id'] ?>">
                                    <?= $s['student_id']." - ".$s['name'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Relation</label>
                        <select name="relation" required>
                            <option value="">-- Select --</option>
                            <option>Father</option>
                            <option>Mother</option>
                            <option>Guardian</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Parent Name</label>
                        <input name="name" required>
                    </div>

                    <div class="form-group">
                        <label>Mobile</label>
                        <input name="mobile" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email">
                    </div>

                    <div class="form-group full">
                        <label>Address</label>
                        <textarea name="address" rows="3"></textarea>
                    </div>

                </div>

                <div class="section-title">Login Credentials</div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Username</label>
                        <input name="username" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                </div>

                <div class="actions">
                    <button name="add" class="btn-primary">➕ Add Parent</button>
                    <a href="view_parents.php" class="btn-light">Cancel</a>
                </div>

            </form>

        </div>
    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
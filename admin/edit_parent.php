<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];

$p = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT p.*, u.username
        FROM parents p
        JOIN users u ON p.user_id = u.user_id
        WHERE p.parent_id = $id
    ")
);

if (isset($_POST['update'])) {

    mysqli_query($conn,"
        UPDATE parents SET
            name='{$_POST['name']}',
            mobile='{$_POST['mobile']}',
            email='{$_POST['email']}',
            address='{$_POST['address']}'
        WHERE parent_id=$id
    ");

    header("Location:view_parents.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-parent-edit.css">

<div class="main-content">
<div class="parent-edit-page">

    <div class="page-header">
        <h1>Edit Parent</h1>
        <a href="view_parents.php" class="btn-secondary">← Back</a>
    </div>

    <div class="parent-edit-card">

        <form method="post" class="parent-edit-form">

            <div class="form-grid">

                <div class="form-group">
                    <label>Parent Name</label>
                    <input type="text"
                           name="name"
                           value="<?= htmlspecialchars($p['name']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text"
                           value="<?= htmlspecialchars($p['username']) ?>"
                           disabled>
                </div>

                <div class="form-group">
                    <label>Mobile</label>
                    <input type="text"
                           name="mobile"
                           value="<?= htmlspecialchars($p['mobile']) ?>">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           value="<?= htmlspecialchars($p['email']) ?>">
                </div>

                <div class="form-group full">
                    <label>Address</label>
                    <textarea name="address"><?= htmlspecialchars($p['address']) ?></textarea>
                </div>

            </div>

            <div class="form-actions">
                <button class="btn-save" name="update">
                    💾 Update Parent
                </button>

                <a href="view_parents.php" class="btn-cancel">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
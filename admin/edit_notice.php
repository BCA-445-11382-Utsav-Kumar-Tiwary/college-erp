<?php
session_start();
include "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= ID CHECK ================= */
if (!isset($_GET['id'])) {
    header("Location: view_notices.php");
    exit;
}

$id = intval($_GET['id']);

/* ================= FETCH NOTICE ================= */
$notice = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM notices WHERE notice_id='$id'")
);

if (!$notice) {
    header("Location: view_notices.php");
    exit;
}

/* ================= UPDATE NOTICE ================= */
if (isset($_POST['update_notice'])) {

    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    mysqli_query($conn,"
        UPDATE notices SET
            title='$title',
            description='$description'
        WHERE notice_id='$id'
    ");

    header("Location: view_notices.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-edit-notice.css">

<div class="main-content">
<div class="edit-notice-page">

    <div class="page-header">
        <h1>Edit Notice</h1>
        <a href="view_notices.php" class="btn-secondary">← Back</a>
    </div>

    <div class="edit-notice-card">

        <form method="post" class="edit-notice-form">

            <div class="form-group">
                <label>Notice Title</label>
                <input
                    type="text"
                    name="title"
                    value="<?= htmlspecialchars($notice['title']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea
                    name="description"
                    rows="6"
                    required><?= htmlspecialchars($notice['description']) ?></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" name="update_notice" class="btn-save">
                    💾 Update Notice
                </button>

                <a href="view_notices.php" class="btn-cancel">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
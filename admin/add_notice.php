<?php
session_start();
include "../config/db.php";

/* ===== SECURITY ===== */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ===== ADD NOTICE ===== */
if (isset($_POST['add_notice'])) {

    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $date        = date('Y-m-d');
    $posted_by   = $_SESSION['user_id'];

    $sql = "
        INSERT INTO notices (title, description, date, posted_by)
        VALUES ('$title', '$description', '$date', '$posted_by')
    ";

    if (mysqli_query($conn, $sql)) {

        /* 🚀 BACKGROUND MAIL TRIGGER (FAST) */
        $title_enc = urlencode($title);
        $desc_enc  = urlencode($description);
        $url = "http://localhost/college_erp/admin/send_notice_mail.php?title=$title_enc&desc=$desc_enc";

        // background call (non-blocking)
        @file_get_contents($url);

        /* 🔁 REDIRECT INSTANT */
        header("Location: view_notices.php");
        exit;

    } else {
        $error = mysqli_error($conn);
    }
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-add-notice.css">

<div class="main-content">
<div class="add-notice-page">

    <div class="page-header">
        <h1>Add Notice</h1>
        <a href="view_notices.php" class="btn-secondary">← Back</a>
    </div>

    <div class="notice-card">

        <?php if (!empty($error)): ?>
            <div class="notice-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="notice-form">

            <div class="form-group">
                <label>Notice Title</label>
                <input type="text" name="title" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="5" required></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" name="add_notice" class="btn-save">
                    📢 Publish Notice
                </button>

                <a href="dashboard.php" class="btn-cancel">
                    Cancel
                </a>
            </div>

        </form>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
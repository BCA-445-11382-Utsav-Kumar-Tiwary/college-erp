<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header("Location: ../login.php");
    exit;
}

$notices = mysqli_query($conn,"
    SELECT title, description, date
    FROM notices
    ORDER BY date DESC
");

/* ===== LAYOUT ===== */
define('INSIDE_PARENT', true);
include "../includes/parent_header.php";
include "../includes/parent_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/parent_notice_cards.css">

<div class="main-content">

    <div class="page-header">
        <h1>📢 Notices</h1>
        <p>Latest announcements from college</p>
    </div>

    <div class="notice-list">

        <?php if(mysqli_num_rows($notices)>0){ ?>
            <?php while($n=mysqli_fetch_assoc($notices)){ ?>

            <div class="notice-card">

                <div class="notice-header">
                    <h3><?= htmlspecialchars($n['title']) ?></h3>
                    <span class="notice-date">
                        <?= date("d M Y", strtotime($n['date'])) ?>
                    </span>
                </div>

                <div class="notice-body">
                    <?= nl2br(htmlspecialchars($n['description'])) ?>
                </div>

            </div>

            <?php } ?>
        <?php } else { ?>

            <div class="no-notice">
                No notices available
            </div>

        <?php } ?>

    </div>

    <a href="dashboard.php" class="btn-back">⬅ Back to Dashboard</a>

</div>

<?php include "../includes/parent_footer.php"; ?>
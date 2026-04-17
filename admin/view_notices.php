<?php  
session_start();  
include "../config/db.php";  

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {  
    header("Location: ../login.php");  
    exit;  
}

/* ================= DELETE NOTICE ================= */
if (isset($_GET['delete'])) {  
    $id = intval($_GET['delete']);  
    mysqli_query($conn, "DELETE FROM notices WHERE notice_id=$id");  
    header("Location: view_notices.php");  
    exit;  
}

/* ================= FETCH NOTICES ================= */
$notices = mysqli_query($conn,"  
    SELECT n.*, u.username  
    FROM notices n  
    LEFT JOIN users u ON n.posted_by = u.user_id  
    ORDER BY n.notice_id DESC  
");  

define('INSIDE_ADMIN', true);  
include "../includes/admin_header.php";  
include "../includes/admin_sidebar.php";  
?>

<div class="main-content">

    <!-- HEADER -->
    <div style="
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
    ">
        <h2 style="margin:0;">📢 Notices</h2>

        <a href="add_notice.php" style="
            background:#2563eb;
            color:#fff;
            padding:10px 16px;
            border-radius:8px;
            text-decoration:none;
            font-size:14px;
        ">
            ➕ Add Notice
        </a>
    </div>

    <!-- CARD -->
    <div style="
        background:#fff;
        border-radius:14px;
        box-shadow:0 10px 25px rgba(0,0,0,.08);
        overflow:hidden;
    ">

        <div style="overflow-x:auto;">

            <table style="
                width:100%;
                border-collapse:collapse;
                font-size:14px;
            ">

                <!-- HEADER -->
                <thead>
                    <tr style="background:#0f172a;color:#fff;">
                        <th style="padding:12px;">Title</th>
                        <th style="padding:12px;">Description</th>
                        <th style="padding:12px;">Date</th>
                        <th style="padding:12px;">Posted By</th>
                        <th style="padding:12px;">Action</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody>

                <?php if (mysqli_num_rows($notices) > 0): ?>  
                    <?php while ($n = mysqli_fetch_assoc($notices)): ?>  

                    <tr style="border-bottom:1px solid #e5e7eb;">

                        <td style="padding:12px;font-weight:600;">
                            <?= htmlspecialchars($n['title']) ?>
                        </td>

                        <td style="padding:12px; max-width:300px; line-height:1.5;">
                            <?= nl2br(htmlspecialchars($n['description'])) ?>
                        </td>

                        <td style="padding:12px;">
                            <?= $n['date'] ?>
                        </td>

                        <td style="padding:12px;">
                            <span style="
                                background:#e0f2fe;
                                color:#0369a1;
                                padding:4px 10px;
                                border-radius:20px;
                                font-size:12px;
                            ">
                                <?= htmlspecialchars($n['username'] ?? 'Admin') ?>
                            </span>
                        </td>

                        <!-- ACTION -->
                        <td style="padding:12px;">

                            <a href="edit_notice.php?id=<?= $n['notice_id'] ?>"
                               style="
                                background:#16a34a;
                                color:#fff;
                                padding:6px 10px;
                                border-radius:6px;
                                font-size:13px;
                                text-decoration:none;
                               ">
                               ✏ Edit
                            </a>

                            <a href="?delete=<?= $n['notice_id'] ?>"
                               onclick="return confirm('Delete this notice?')"
                               style="
                                background:#dc2626;
                                color:#fff;
                                padding:6px 10px;
                                border-radius:6px;
                                font-size:13px;
                                text-decoration:none;
                                margin-left:6px;
                               ">
                               🗑 Delete
                            </a>

                        </td>

                    </tr>

                    <?php endwhile; ?>  

                <?php else: ?>  

                    <tr>
                        <td colspan="5" style="
                            text-align:center;
                            padding:20px;
                            color:#64748b;
                        ">
                            No notices found
                        </td>
                    </tr>

                <?php endif; ?>  

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
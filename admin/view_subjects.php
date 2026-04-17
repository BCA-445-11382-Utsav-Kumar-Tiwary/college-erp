<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= FETCH SUBJECTS ================= */
$query = "
SELECT 
    s.subject_id,
    s.subject_name,
    c.course_name,
    s.semester,
    s.batch,
    t.name AS teacher_name
FROM subjects s
JOIN courses c ON s.course_id = c.course_id
LEFT JOIN teachers t ON s.teacher_id = t.teacher_id
ORDER BY s.subject_id DESC
";

$result = mysqli_query($conn, $query);

/* ===== ERP INCLUDES ===== */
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
        <h2 style="margin:0;">📘 Subjects</h2>

        <a href="add_subject.php" style="
            background:#2563eb;
            color:#fff;
            padding:10px 16px;
            border-radius:8px;
            text-decoration:none;
            font-size:14px;
        ">
            ➕ Add Subject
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
                        <th style="padding:12px;">Subject</th>
                        <th style="padding:12px;">Course</th>
                        <th style="padding:12px;">Semester</th>
                        <th style="padding:12px;">Batch</th>
                        <th style="padding:12px;">Teacher</th>
                        <th style="padding:12px;">Action</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody>

                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>

                        <tr style="border-bottom:1px solid #e5e7eb;">

                            <td style="padding:12px;font-weight:500;">
                                <?= htmlspecialchars($row['subject_name']) ?>
                            </td>

                            <td style="padding:12px;">
                                <?= htmlspecialchars($row['course_name']) ?>
                            </td>

                            <td style="padding:12px;">
                                Sem <?= $row['semester'] ?>
                            </td>

                            <td style="padding:12px;">
                                Batch <?= $row['batch'] ?>
                            </td>

                            <!-- TEACHER -->
                            <td style="padding:12px;">
                                <?php if ($row['teacher_name']): ?>
                                    <span style="
                                        background:#dcfce7;
                                        color:#166534;
                                        padding:4px 10px;
                                        border-radius:20px;
                                        font-size:12px;
                                        font-weight:600;
                                    ">
                                        <?= htmlspecialchars($row['teacher_name']) ?>
                                    </span>
                                <?php else: ?>
                                    <span style="
                                        background:#e5e7eb;
                                        color:#374151;
                                        padding:4px 10px;
                                        border-radius:20px;
                                        font-size:12px;
                                    ">
                                        Not Assigned
                                    </span>
                                <?php endif; ?>
                            </td>

                            <!-- ACTION -->
                            <td style="padding:12px;">

                                <a href="edit_subject.php?subject_id=<?= $row['subject_id'] ?>"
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

                                <a href="delete_subject.php?subject_id=<?= $row['subject_id'] ?>"
                                   onclick="return confirm('Delete this subject?')"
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
                        <td colspan="6" style="text-align:center;padding:20px;color:#64748b;">
                            No subjects found
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php include "../includes/admin_footer.php"; ?>
<?php
session_start();
require_once "../config/db.php";

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* ================= SEARCH ================= */
$where = "";
$search = $_GET['search'] ?? '';

if ($search !== '') {
    $s = mysqli_real_escape_string($conn, $search);
    $where = "WHERE t.name LIKE '%$s%' OR t.teacher_id LIKE '%$s%'";
}

/* ================= DELETE ================= */
if (isset($_GET['del'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del']);
    mysqli_query($conn, "DELETE FROM teachers WHERE teacher_id='$id'");
    header("Location: view_teachers.php");
    exit;
}

/* ================= FETCH ================= */
$data = mysqli_query($conn,"
    SELECT t.teacher_id, t.name, t.department, u.username
    FROM teachers t
    JOIN users u ON t.user_id = u.user_id
    $where
    ORDER BY t.teacher_id
");

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/view_teachers.css">

<!-- =========================
     MAIN CONTENT
========================= -->
<div class="main-content">

<div class="view-teachers-wrapper">

    <!-- HEADER -->
    <div class="view-teachers-header">
        <h1>Teachers</h1>
        <a href="add_teacher.php" class="view-teachers-add-btn">
            ➕ Add Teacher
        </a>
    </div>

    <!-- SEARCH -->
    <div class="view-teachers-search-card">
        <form method="get" class="view-teachers-search-form">

            <input
                type="text"
                name="search"
                class="view-teachers-search-input"
                placeholder="Search by Teacher ID or Name"
                value="<?= htmlspecialchars($search) ?>"
            >

            <button class="view-teachers-add-btn">
                🔎 Search
            </button>

        </form>
    </div>

    <!-- TABLE -->
    <div class="view-teachers-card">

        <table class="view-teachers-table">

            <thead>
                <tr>
                    <th>Teacher ID</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Username</th>
                    <th width="160">Action</th>
                </tr>
            </thead>

            <tbody>

            <?php if (mysqli_num_rows($data) > 0): ?>

                <?php while($r = mysqli_fetch_assoc($data)): ?>

                <tr>
                    <td><?= htmlspecialchars($r['teacher_id']) ?></td>
                    <td><?= htmlspecialchars($r['name']) ?></td>
                    <td><?= htmlspecialchars($r['department']) ?></td>
                    <td><?= htmlspecialchars($r['username']) ?></td>

                    <td>

                        <a class="view-teachers-btn view-teachers-edit"
                           href="edit_teacher.php?id=<?= $r['teacher_id'] ?>">
                           ✏ Edit
                        </a>

                        <a class="view-teachers-btn view-teachers-delete"
                           href="?del=<?= $r['teacher_id'] ?>"
                           onclick="return confirm('Delete this teacher?')">
                           🗑 Delete
                        </a>

                    </td>

                </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5" class="view-teachers-no-data">
                        No teachers found
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
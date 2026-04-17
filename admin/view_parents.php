<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}

$where = "WHERE 1";

if (!empty($_GET['search'])) {
    $s = mysqli_real_escape_string($conn, $_GET['search']);
    $where .= " AND (
        p.name LIKE '%$s%' OR
        p.mobile LIKE '%$s%' OR
        p.email LIKE '%$s%' OR
        u.username LIKE '%$s%' OR
        s.name LIKE '%$s%' OR
        s.student_id LIKE '%$s%'
    )";
}

/* ===== FETCH ===== */
$q = "
SELECT 
    p.parent_id,
    p.name,
    p.mobile,
    p.email,
    u.username,
    s.student_id,
    s.name AS student_name
FROM parents p
JOIN users u    ON p.user_id = u.user_id
JOIN students s ON p.student_id = s.student_id
$where
ORDER BY p.parent_id DESC
";

$data = mysqli_query($conn, $q);

/* ===== DELETE ===== */
if (isset($_GET['del'])) {
    $pid = intval($_GET['del']);

    $u = mysqli_fetch_assoc(
        mysqli_query($conn,"SELECT user_id FROM parents WHERE parent_id=$pid")
    );

    mysqli_query($conn,"DELETE FROM parents WHERE parent_id=$pid");

    if ($u) {
        mysqli_query($conn,"DELETE FROM users WHERE user_id=".$u['user_id']);
    }

    header("Location:view_parents.php");
    exit;
}

/* ===== ERP INCLUDES ===== */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/admin-parent-view.css">

<div class="main-content">
<div class="parent-view-page">

    <div class="page-header">
        <h1>Parents</h1>
        <a href="add_parent.php" class="btn-primary">➕ Add Parent</a>
    </div>

    <!-- SEARCH -->
    <div class="parent-search-card">
        <form method="get" class="parent-search-form">
            <input
                type="text"
                name="search"
                class="parent-search-input"
                placeholder="Search parent / student / username"
                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
            >
            <button class="parent-search-btn">🔍 Search</button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="parent-table-card">
        <div class="parent-table-wrap">
        <table class="parent-table">
            <thead>
                <tr>
                    <th>Parent Name</th>
                    <th>Username</th>
                    <th>Student</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th width="140">Action</th>
                </tr>
            </thead>
            <tbody>

            <?php if(mysqli_num_rows($data)>0): ?>
                <?php while($r=mysqli_fetch_assoc($data)): ?>
                <tr>

                    <td><?= htmlspecialchars($r['name']) ?></td>

                    <td><?= htmlspecialchars($r['username']) ?></td>

                    <td><?= $r['student_id']." – ".htmlspecialchars($r['student_name']) ?></td>

                    <td><?= htmlspecialchars($r['mobile']) ?></td>

                    <td><?= htmlspecialchars($r['email']) ?></td>

                    <td>
                        <div class="action-btns">
                            <a class="btn-edit" href="edit_parent.php?id=<?= $r['parent_id'] ?>">Edit</a>
                            <a class="btn-delete"
                               onclick="return confirm('Delete this parent?')"
                               href="?del=<?= $r['parent_id'] ?>">Delete</a>
                        </div>
                    </td>

                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align:center;">No parents found</td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
        </div>
    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
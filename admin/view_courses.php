<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

/* SEARCH */
$search = $_GET['search'] ?? '';
$where = "";
if ($search !== '') {
    $s = mysqli_real_escape_string($conn, $search);
    $where = "WHERE course_name LIKE '%$s%'";
}

/* DELETE */
if (isset($_GET['del'])) {
    $id = mysqli_real_escape_string($conn, $_GET['del']);
    mysqli_query($conn, "DELETE FROM courses WHERE course_id='$id'");
    header("Location: view_courses.php");
    exit;
}

/* FETCH */
$data = mysqli_query($conn,"
    SELECT * FROM courses
    $where
    ORDER BY course_id DESC
");

/* ERP INCLUDES */
define('INSIDE_ADMIN', true);
include "../includes/admin_header.php";
include "../includes/admin_sidebar.php";
?>

<link rel="stylesheet" href="../assets/css/view_courses.css">

<div class="main-content">
<div class="view-courses-page">

    <div class="page-header">
        <h1>Courses</h1>
        <a href="add_course.php" class="btn-add">➕ Add Course</a>
    </div>

    <div class="list-wrapper">

        <!-- SEARCH -->
        <div class="list-search">
            <form method="get" class="search-form">
                <input type="text"
                       name="search"
                       placeholder="Search course name"
                       value="<?= htmlspecialchars($search) ?>">
                <button type="submit">Search</button>
            </form>
        </div>

        <!-- TABLE -->
        <div class="table-wrap">
        <table class="erp-table">
            <thead>
                <tr>
                    <th>Course Name</th>
                    <th width="140">Duration</th>
                    <th width="170">Action</th>
                </tr>
            </thead>
            <tbody>

            <?php if(mysqli_num_rows($data)>0): ?>
                <?php while($r=mysqli_fetch_assoc($data)): ?>
                <tr>

                    <td><?= htmlspecialchars($r['course_name']) ?></td>

                    <td><?= htmlspecialchars($r['duration']) ?> Years</td>

                    <td>
                        <div class="action-buttons">
                            <a href="edit_course.php?id=<?= $r['course_id'] ?>" class="btn-edit">Edit</a>
                            <a href="?del=<?= $r['course_id'] ?>"
                               class="btn-delete"
                               onclick="return confirm('Delete this course?')">
                               Delete
                            </a>
                        </div>
                    </td>

                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="no-data">No courses found</td>
                </tr>
            <?php endif; ?>

            </tbody>
        </table>
        </div>

    </div>

</div>
</div>

<?php include "../includes/admin_footer.php"; ?>
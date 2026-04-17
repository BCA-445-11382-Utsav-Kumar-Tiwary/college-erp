<?php
if (!defined('INSIDE_ADMIN')) die('No direct access');
?>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <i class="fas fa-graduation-cap"></i>
        <span>College ERP</span>
    </div>

    <ul class="sidebar-menu">

        <li>
            <a href="dashboard.php">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- ATTENDANCE -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-calendar-check"></i>
                <span>Attendance</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="view_attendance.php">View Attendance</a></li>
            </ul>
        </li>

        <!-- EXAMS -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-file-alt"></i>
                <span>Exams</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="view_exam.php">Exam List</a></li>
                <li><a href="add_exam.php">Add Exam</a></li>
                <li><a href="add_exam_schedule.php">Exam Schedule</a></li>
                <li><a href="result_summary.php">Results</a></li>
                <li><a href="view_exam_schedule.php">View Exam Schedule</a></li>
                <li><a href="add_exam_subject.php">Add Exam Subject</a></li>
                
            </ul>
        </li>
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-file-alt"></i>
                <span>Routine</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add_class_routine.php">Add Routine</a></li>
                <li><a href="view_class_routine.php">View Routine</a></li>
            </ul>
        </li>

        <!-- FEES -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-wallet"></i>
                <span>Fees</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add_fee.php">Add Fee</a></li>
                <li><a href="view_fee.php">View Fees</a></li>
                <li><a href="set_fee_structure.php">Fee Structure</a></li>
            </ul>
        </li>

        <!-- STUDENTS -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-user-graduate"></i>
                <span>Students</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add_student.php">Add Student</a></li>
                <li><a href="view_students.php">View Students</a></li>
            </ul>
        </li>

        <!-- TEACHERS -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-chalkboard-teacher"></i>
                <span>Teachers</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add_teacher.php">Add Teacher</a></li>
                <li><a href="view_teachers.php">View Teachers</a></li>
            </ul>
        </li>

        <!-- PARENTS -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-users"></i>
                <span>Parents</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add_parent.php">Add Parent</a></li>
                <li><a href="view_parents.php">View Parents</a></li>
            </ul>
        </li>

        <!-- COURSES -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-book"></i>
                <span>Courses</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add_course.php">Add Course</a></li>
                <li><a href="view_courses.php">View Courses</a></li>
            </ul>
        </li>

        <!-- SUBJECTS -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-book-open"></i>
                <span>Subjects</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add_subject.php">Add Subject</a></li>
                <li><a href="view_subjects.php">View Subjects</a></li>
            </ul>
        </li>

        <!-- NOTICES -->
        <li class="has-submenu">
            <a href="#" class="submenu-toggle">
                <i class="fas fa-bullhorn"></i>
                <span>Notices</span>
                <i class="fas fa-chevron-down arrow"></i>
            </a>
            <ul class="submenu">
                <li><a href="add_notice.php">Add Notice</a></li>
                <li><a href="view_notices.php">View Notices</a></li>
            </ul>
        </li>

        <li>
            <a href="/college_erp/logout.php" class="logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>
</aside>
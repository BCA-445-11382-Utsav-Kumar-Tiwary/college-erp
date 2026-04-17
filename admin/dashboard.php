<?php  
session_start();  
define('INSIDE_ADMIN', true);  
  
/* DB CONNECTION */  
include "../config/db.php";  
  
/* UI INCLUDES */  
include "../includes/admin_header.php";  
include "../includes/admin_sidebar.php";  
  
/* ======================  
   DYNAMIC COUNTS  
====================== */  
  
// students  
$students = mysqli_fetch_assoc(  
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM students")  
)['total'] ?? 0;  
  
// teachers  
$teachers = mysqli_fetch_assoc(  
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM teachers")  
)['total'] ?? 0;  
  
// courses  
$courses = mysqli_fetch_assoc(  
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM courses")  
)['total'] ?? 0;  
  
// subjects  
$subjects = mysqli_fetch_assoc(  
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM subjects")  
)['total'] ?? 0;  
  
// notices  
$notices = mysqli_fetch_assoc(  
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM notices")  
)['total'] ?? 0;  
?>  <!-- ======================  
     MAIN CONTENT  
====================== -->  <div class="main-content">  <h1 style="margin-bottom:20px;">Dashboard</h1>  

<!-- DASHBOARD CARDS -->  
<div style="  
    display:grid;  
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));  
    gap:20px;  
    margin-bottom:30px;  
">  

    <div class="card">  
        <h3><?= $students ?></h3>  
        <p>Total Students</p>  
    </div>  

    <div class="card">  
        <h3><?= $teachers ?></h3>  
        <p>Total Teachers</p>  
    </div>  

    <div class="card">  
        <h3><?= $courses ?></h3>  
        <p>Total Courses</p>  
    </div>  

    <div class="card">  
        <h3><?= $subjects ?></h3>  
        <p>Total Subjects</p>  
    </div>  

    <div class="card">  
        <h3><?= $notices ?></h3>  
        <p>Total Notices</p>  
    </div>  

</div>  

<!-- CHART SECTION -->  
<div class="card" style="padding:20px;">  
    <h3 style="margin-bottom:15px;">Overview</h3>  
    <canvas id="dashboardChart" height="100"></canvas>  
</div>

</div>  <!-- ======================  
     CHART JS  
====================== -->  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>  <script>  
const ctx = document.getElementById('dashboardChart');  
  
new Chart(ctx, {  
    type: 'bar',  
    data: {  
        labels: ['Students', 'Teachers', 'Courses', 'Subjects', 'Notices'],  
        datasets: [{  
            label: 'College Data',  
            data: [  
                <?= $students ?>,  
                <?= $teachers ?>,  
                <?= $courses ?>,  
                <?= $subjects ?>,  
                <?= $notices ?>  
            ],  
            backgroundColor: [  
                '#4caf50',  
                '#2196f3',  
                '#ff9800',  
                '#9c27b0',  
                '#f44336'  
            ]  
        }]  
    },  
    options: {  
        responsive: true,  
        plugins: {  
            legend: { display: false }  
        }  
    }  
});  
</script>  <?php include "../includes/admin_footer.php"; ?>
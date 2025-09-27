

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Industro - Industrial HTML Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Rubik:wght@500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <div class="container-fluid bg-dark px-0">
        <div class="row g-0 d-none d-lg-flex">
            <div class="col-lg-6 ps-5 text-start">
                <div class="h-100 d-inline-flex align-items-center text-white">
                    <span>Follow Us:</span>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-link text-light" href=""><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-lg-6 text-end">
                <div class="h-100 topbar-right d-inline-flex align-items-center text-white py-2 px-5">
                    <span class="fs-5 fw-bold me-2"><i class="fa fa-phone-alt me-2"></i>Call Us:</span>
                    <span class="fs-5 fw-bold">+012 345 6789</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top py-0 pe-5">
        
        <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="adminhome.php" class="nav-item nav-link ">Add manager</a>
                <a href="ad_tl.php" class="nav-item nav-link">Add TL</a>
                <a href="ad_emp.php" class="nav-item nav-link">Add Employee</a>
				<a href="view_d.php" class="nav-item nav-link">View Details</a>
				<a href="view_cc.php" class="nav-item nav-link">View CCTV</a>
				<a href="view_ad.php" class="nav-item nav-link active">View attendance</a>
				<a href="view_m.php" class="nav-item nav-link">View Machinery</a>
				
				<a href="add_msg.php" class="nav-item nav-link">Add Important MSG</a>
				<a href="index.php" class="nav-item nav-link">Logout</a>
                
                
            </div>
</div>
    </nav>
    <!-- Navbar End -->
<br>
<br>
<br>
<br>

<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "1_indust_tb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();



// Initialize variables
$from_date = "";
$to_date = "";
$show_table = false;

// Check if the form is submitted
if (isset($_POST['search_attendance'])) {
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $show_table = true;  // Show table only after search

    // Fetch Team Leader Attendance (From 'attendance' table)
    $teamleader_query = "SELECT attendance.id, teamleader.name, attendance.attendance_status, attendance.attendance_date 
                         FROM attendance 
                         INNER JOIN teamleader ON attendance.team_member_id = teamleader.id
                         WHERE attendance.attendance_date BETWEEN '$from_date' AND '$to_date'
                         ORDER BY attendance.attendance_date DESC";
    
    $teamleader_result = mysqli_query($conn, $teamleader_query);
    
    if (!$teamleader_result) {
        die("Error in Team Leader Query: " . mysqli_error($conn));
    }

    // Fetch Employee Attendance (From 'attendance_1' table)
    $employee_query = "SELECT attendance_1.id, employee.name AS employee_name, attendance_1.attendance_status, attendance_1.attendance_date 
                       FROM attendance_1 
                       INNER JOIN employee ON attendance_1.employee_id = employee.id
                       WHERE attendance_1.attendance_date BETWEEN '$from_date' AND '$to_date'
                       ORDER BY attendance_1.attendance_date DESC";
    
    $employee_result = mysqli_query($conn, $employee_query);
    
    if (!$employee_result) {
        die("Error in Employee Query: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Leader & Employee Attendance</title>
    <style>
        body { text-align: center; }
        h2 { color: #333; }
        table { width: 80%; margin: 20px auto; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background: #0413d3; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        button {
            background: #0413d3;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover { background: #0413d3; }
    </style>
</head>
<body>

<h2>Search Team Leader & Employee Attendance</h2>

<!-- Attendance Date Filter -->
<form method="post">
    <label>From Date:</label>
    <input type="date" name="from_date" value="<?php echo $from_date; ?>" required>
    <label>To Date:</label>
    <input type="date" name="to_date" value="<?php echo $to_date; ?>" required>
    <button type="submit" name="search_attendance">Search</button>
</form>

<!-- Show Attendance Tables Only After Search -->
<?php if ($show_table) { ?>
    

    <!-- Team Leader Attendance -->
    <h2>Team Leader Attendance</h2>
    <table>
        <tr><th>ID</th><th>Team Leader Name</th><th>Attendance Status</th><th>Date</th></tr>
        <?php while ($row = mysqli_fetch_assoc($teamleader_result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['attendance_status']; ?></td>
                <td><?php echo $row['attendance_date']; ?></td>
            </tr>
        <?php } ?>
    </table>

    <!-- Employee Attendance -->
    <h2>Employee Attendance</h2>
    <table>
        <tr><th>ID</th><th>Employee Name</th><th>Attendance Status</th><th>Date</th></tr>
        <?php while ($row = mysqli_fetch_assoc($employee_result)) { ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['employee_name']; ?></td>
                <td><?php echo $row['attendance_status']; ?></td>
                <td><?php echo $row['attendance_date']; ?></td>
            </tr>
        <?php } ?>
    </table>
	<?php if ($show_table) { ?>
    <h2>Download Attendance Report</h2>
    <form method="get" action="download_attendance_1.php">
        <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
        <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
        <button type="submit">Download PDF</button>
    </form>
<?php } ?>

<?php } ?>

</body>
</html>


<br>
<br>


   <!-- Footer Start -->
<div class="container-fluid bg-dark footer mt-5 py-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container py-5 text-center text-white">
        <h3 class="fw-bold text-warning"></h3>
        <p class="mb-2">All Rights Reserved &copy; <span class="fw-bold text-light">2025</span></p>
    </div>
</div>



    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>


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
        <a href="index.php" class="navbar-brand ps-5 me-0">
            <h1 class="text-white m-0">Industro</h1>
        </a>
        <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
			<a href="employeehome.php" class="nav-item nav-link active">Profile</a>
                <a href="view_ts_1.php" class="nav-item nav-link ">View Task</a>
                <a href="add_ad_1.php" class="nav-item nav-link ">Add Attendance</a>
				<a href="msg_2.php" class="nav-item nav-link ">View Msg</a>
				<a href="index.php" class="nav-item nav-link">Logout</a>
                
                
            </div>
</div>
    </nav>
    <!-- Navbar End -->
<br>

<?php
// Start session and check if the employee is logged in
session_start();

if (!isset($_SESSION['employee_id'])) {
    echo "<script>alert('Access Denied! Please login first.'); window.location.href='emp.php';</script>";
    exit();
}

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

// Fetch employee details from session
$employee_id = $_SESSION['employee_id'];
$employee_name = $_SESSION['employee_name'];
$employee_email = $_SESSION['employee_email'];
$employee_contact = $_SESSION['employee_contact'];
$employee_address = $_SESSION['employee_address'];
$employee_department = $_SESSION['employee_department'];
$employee_joining_date = $_SESSION['employee_joining_date'];
$employee_salary = $_SESSION['employee_salary'];
$employee_role = $_SESSION['employee_role'];
$employee_status = $_SESSION['employee_status'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<style>
/* Global styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
}

/* Title and Section Styles */
h2, h3 {
    text-align: center;
    margin-top: 20px;
    font-size: 28px;
    color: #333;
}

/* Table styles */
table {
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

/* Table headers style */
th {
    background-color: #040b8c;
    color: white;
    padding: 12px;
    text-align: left;
    font-weight: bold;
}

/* Table data style */
td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

/* Table row hover effect */
tr:hover {
    background-color: #f1f1f1;
}

/* Table row alternate background color */
tr:nth-child(even) {
    background-color: #f9f9f9;
}

/* Make sure table is responsive */
@media (max-width: 768px) {
    table {
        width: 100%;
        margin: 10px 0;
    }
    th, td {
        padding: 8px;
    }
}
</style>
<br>
<br>

    <h2>Welcome, <?php echo $employee_name; ?> ( Employee)</h2>

<table border="1" width="80%" align="center">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Address</th>
        <th>Department</th>
        <th>Joining Date</th>
        <th>Salary</th>
        <th>Role</th>
        <th>Status</th>
    </tr>
    <tr align="center">
        <td><?php echo htmlspecialchars($employee_id); ?></td>
        <td><?php echo htmlspecialchars($employee_name); ?></td>
        <td><?php echo htmlspecialchars($employee_email); ?></td>
        <td><?php echo htmlspecialchars($employee_contact); ?></td>
        <td><?php echo htmlspecialchars($employee_address); ?></td>
        <td><?php echo htmlspecialchars($employee_department); ?></td>
        <td><?php echo htmlspecialchars($employee_joining_date); ?></td>
        <td><?php echo htmlspecialchars($employee_salary); ?></td>
        <td><?php echo htmlspecialchars($employee_role); ?></td>
        <td><?php echo htmlspecialchars($employee_status); ?></td>
    </tr>
</table>

</body>
</html>


<br>
<br>

<br>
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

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

if(isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $joining_date = mysqli_real_escape_string($conn, $_POST['joining_date']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    
    // Secure password hashing
    $password = mysqli_real_escape_string($conn, $_POST['password']); 

    $role = "Manager"; // Default role
    $status = "Active"; // Default status

    $query = "INSERT INTO manager (name, email, contact, address, department, joining_date, salary, password, role, status) 
              VALUES ('$name', '$email', '$contact', '$address', '$department', '$joining_date', '$salary', '$password', '$role', '$status')";
    
    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Manager added successfully!'); window.location.href='adminhome.php';</script>";
    } else {
        echo "<script>alert('Error adding manager. Try again.');</script>";
    }
}
?>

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
                <a href="adminhome.php" class="nav-item nav-link active">Add manager</a>
                <a href="ad_tl.php" class="nav-item nav-link">Add TL</a>
                <a href="ad_emp.php" class="nav-item nav-link">Add Employee</a>
				<a href="view_d.php" class="nav-item nav-link">View Details</a>
				<a href="view_cc.php" class="nav-item nav-link">View CCTV</a>
				<a href="view_ad.php" class="nav-item nav-link">View attendance</a>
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


   <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Manager</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f4f4f4;
        }
        h2 {
            color: #0413d3;
            margin-bottom: 20px;
        }
        table {
            width: 50%;
            margin: auto;
            border-collapse: collapse;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center; /* Center align text in th & td */
        }
        th {
            background-color: #0413d3;
            color: white;
            text-transform: uppercase;
        }
        input, button {
            width: 90%;
            padding: 10px;
            margin: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        button {
            background: #0413d3;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #021099;
        }
        a {
            display: block;
            margin-top: 10px;
            text-decoration: none;
            color: #0413d3;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Add Manager</h2>
    <form method="POST" action="">
        <table>
            <tr><th>Field</th><th>Input</th></tr>
            <tr>
                <td><b>Name:</b></td>
                <td><input type="text" name="name" required></td>
            </tr>
            <tr>
                <td><b>Email:</b></td>
                <td><input type="email" name="email" required></td>
            </tr>
            <tr>
                <td><b>Contact:</b></td>
                <td> <input type="text" name="contact" pattern="[0-9]{10}" title="Enter a valid 10-digit phone number" required></td>
            </tr>
            <tr>
                <td><b>Address:</b></td>
                <td><input type="text" name="address" required></td>
            </tr>
            <tr>
                <td><b>Department:</b></td>
                <td><input type="text" name="department" required></td>
            </tr>
            <tr>
                <td><b>Joining Date:</b></td>
                <td><input type="date" name="joining_date" required></td>
            </tr>
            <tr>
                <td><b>Salary:</b></td>
                <td><input type="number" name="salary" required></td>
            </tr>
            <tr>
                <td><b>Password:</b></td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" name="add">Add Manager</button>
                    
                </td>
            </tr>
        </table>
    </form><br>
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
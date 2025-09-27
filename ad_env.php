<?php
        if (isset($_POST['submit'])) {
            $conn = new mysqli('localhost', 'root', '', '1_indust_tb');

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $humidity = $_POST['humidity'];
            $temperature = $_POST['temperature'];
            $air_quality = $_POST['air_quality'];
            $noise_level = $_POST['noise_level'];
            $lighting = $_POST['lighting'];
            $work_environment = $_POST['work_environment'];

            $sql = "INSERT INTO work_conditions (humidity, temperature, air_quality, noise_level, lighting, work_environment) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("dddiss", $humidity, $temperature, $air_quality, $noise_level, $lighting, $work_environment);

            if ($stmt->execute()) {
               echo "<script>alert('Record Added successfully!')</script>";
            } else {
                echo "<p>Error: " . $stmt->error . "</p>";
            }

            $stmt->close();
            $conn->close();
        }
        ?>
    </div>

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
        
        <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
			<a href="teamleaderhome.php" class="nav-item nav-link ">Profile</a>
                <a href="view_ts.php" class="nav-item nav-link ">ViewTask</a>
                <a href="add_ad.php" class="nav-item nav-link ">AddAttendance</a>
                <a href="ad_tas.php" class="nav-item nav-link ">AssignTask Employee</a>
				<a href="view_ad_2.php" class="nav-item nav-link ">Viewattendance</a>
				<a href="view_s2.php" class="nav-item nav-link ">ViewStatus</a>
				<a href="ad_mac.php" class="nav-item nav-link ">Machinery</a>
				<a href="ad_env.php" class="nav-item nav-link active">WorkEnvironment</a>
				<a href="msg_1.php" class="nav-item nav-link ">Msg</a>
				<a href="index.php" class="nav-item nav-link">Logout</a>
                
                
            </div>
</div>
    </nav>
    <!-- Navbar End -->
<br>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Work Environment & Conditions Form</title>
    <style>
        body {
            
            justify-content: center;
            align-items: center;
           
        }
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        button {
            background-color: #28a745;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="form-container">
          <h2>Work Environment & Conditions Entry</h2>
        <form action="" method="post">
            <table>
                <tr>
                    <th>Humidity (%)</th>
                    <td><input type="number" id="humidity" name="humidity" step="0.1" required></td>
                </tr>
                <tr>
                    <th>Temperature (&deg;C)</th>
                    <td><input type="number" id="temperature" name="temperature" step="0.1" required></td>
                </tr>
                <tr>
                    <th>Air Quality Index</th>
                    <td><input type="number" id="air_quality" name="air_quality" required></td>
                </tr>
                <tr>
                    <th>Noise Level (dB)</th>
                    <td><input type="number" id="noise_level" name="noise_level" required></td>
                </tr>
                <tr>
                    <th>Lighting Condition</th>
                    <td>
                        <select id="lighting" name="lighting" required>
                            <option value="Bright">Bright</option>
                            <option value="Normal">Normal</option>
                            <option value="Dim">Dim</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Work Environment Type</th>
                    <td>
                        <select id="work_environment" name="work_environment" required>
                            <option value="Office">Office</option>
                            <option value="Factory">Factory</option>
                            <option value="Outdoor">Outdoor</option>
                            <option value="Laboratory">Laboratory</option>
                        </select>
                    </td>
                </tr>
            </table>
            <button type="submit" name="submit">Submit</button>
        </form>

       
    </div>
</body>
</html>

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

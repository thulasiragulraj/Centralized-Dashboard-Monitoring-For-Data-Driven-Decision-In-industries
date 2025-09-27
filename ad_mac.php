<?php
        if (isset($_POST['submit'])) {
            $conn = new mysqli('localhost', 'root', '', '1_indust_tb');

            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            $start_time = $_POST['start_time'];
            $on_time = $_POST['on_time'];
            $end_time = $_POST['end_time'];
            $temperature = $_POST['temperature'];
            $load_type = $_POST['load_type'];

            $sql = "INSERT INTO time_temperature (start_time, on_time, end_time, temperature, load_type) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssds", $start_time, $on_time, $end_time, $temperature, $load_type);

            if ($stmt->execute()) {
                echo "<script>alert('Record Added successfully!')</script>";
            } else {
                echo "<p>Error: " . $stmt->error . "</p>";
            }

            $stmt->close();
            $conn->close();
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
				<a href="ad_mac.php" class="nav-item nav-link active">Machinery</a>
				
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
    <title>Time & Temperature Form</title>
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
    <?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "1_indust_tb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Show latest ON duration (when 1 turned to 0) ---
$sql0 = "SELECT time FROM hwdata WHERE sta = 0 ORDER BY id DESC LIMIT 1";
$result0 = $conn->query($sql0);

if ($result0->num_rows > 0) {
    $row0 = $result0->fetch_assoc();
    $off_time = $row0['time'];

    $sql1 = "SELECT time FROM hwdata WHERE sta = 1 AND time < '$off_time' ORDER BY id DESC LIMIT 1";
    $result1 = $conn->query($sql1);

    if ($result1->num_rows > 0) {
        $row1 = $result1->fetch_assoc();
        $on_time = $row1['time'];

        $start_timestamp = strtotime($on_time);
        $end_timestamp = strtotime($off_time);
        $duration = $end_timestamp - $start_timestamp;

        $hours = floor($duration / 3600);
        $minutes = floor(($duration % 3600) / 60);
        $seconds = $duration % 60;

        echo "<h3>Status was <span style='color: green;'>ON</span> for: <strong>{$hours} hrs {$minutes} mins {$seconds} secs</strong></h3>";
    } else {
       echo "<h3>No previous ON state found before last OFF.</h3>";
    }
} else {
    echo "<h3>No OFF (sta = 0) status found yet.</h3>";
}

// --- Fetch and display last 10 entries ---
$sql = "SELECT voltage, current, temp, humi, light, sta FROM hwdata ORDER BY id DESC LIMIT 10";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; margin-top: 20px;'>
            <tr style='background-color: #f2f2f2;'>
                <th>Voltage</th>
                <th>Current</th>
                <th>Temperature</th>
                <th>Humidity</th>
                <th>Light</th>
                <th>Status</th>
            </tr>";
    
    while($row = $result->fetch_assoc()) {
        $status = $row["sta"] == 1
            ? "<span style='color: green; font-weight: bold;'>ON</span>"
            : "<span style='color: red;'>OFF</span>";

        echo "<tr>
                <td>" . $row["voltage"] . "</td>
                <td>" . $row["current"] . "</td>
                <td>" . $row["temp"] . "</td>
                <td>" . $row["humi"] . "</td>
                <td>" . $row["light"] . "</td>
                <td>" . $status . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No data found";
}

$conn->close();
?>



<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "1_indust_tb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 1: Get the latest row where sta = 0
$sql0 = "SELECT time FROM hwdata WHERE sta = 0 ORDER BY id DESC LIMIT 1";
$result0 = $conn->query($sql0);

if ($result0->num_rows > 0) {
    $row0 = $result0->fetch_assoc();
    $off_time = $row0['time'];

    // Step 2: Find the latest sta = 1 *before* this
    $sql1 = "SELECT time FROM hwdata WHERE sta = 1 AND time < '$off_time' ORDER BY id DESC LIMIT 1";
    $result1 = $conn->query($sql1);

    if ($result1->num_rows > 0) {
        $row1 = $result1->fetch_assoc();
        $on_time = $row1['time'];

        // Step 3: Calculate manually
        $start_timestamp = strtotime($on_time);
        $end_timestamp = strtotime($off_time);

        $duration = $end_timestamp - $start_timestamp;

        $hours = floor($duration / 3600);
        $minutes = floor(($duration % 3600) / 60);
        $seconds = $duration % 60;

        echo "<h3>Status was ON for: {$hours} hrs {$minutes} mins {$seconds} secs</h3>";
    } else {
        echo "No ON state found before last OFF.";
    }
} else {
    echo "No OFF (sta=0) status found.";
}

$conn->close();
?>
        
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

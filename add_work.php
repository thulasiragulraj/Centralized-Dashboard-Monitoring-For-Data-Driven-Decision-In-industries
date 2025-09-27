<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "1_indust_tb";  // Make sure the database name is correct

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
if (!isset($_SESSION['manager_id'])) {
    echo "<script>alert('Access Denied! Please login first.'); window.location.href='index.php';</script>";
    exit();
}

// Fetch team leader details
$teamleader_query = "SELECT * FROM teamleader WHERE status='Active'";
$teamleader_result = mysqli_query($conn, $teamleader_query);

// Assign task to team leader
if(isset($_POST['assign_task'])) {
    $task_title = mysqli_real_escape_string($conn, $_POST['task_title']);
    $task_description = mysqli_real_escape_string($conn, $_POST['task_description']);
    $assigned_to = $_POST['assigned_to']; // Team Leader ID
    $deadline = $_POST['deadline'];
    $priority = $_POST['priority'];

    // Insert task into tasks table
    $query = "INSERT INTO tasks (task_title, task_description, assigned_to, deadline, priority, status)
              VALUES ('$task_title', '$task_description', '$assigned_to', '$deadline', '$priority', 'Pending')";

    if(mysqli_query($conn, $query)) {
        echo "<script>alert('Task assigned successfully!'); window.location.href='add_work.php';</script>";
    } else {
        echo "<script>alert('Error assigning task.');</script>";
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
			<a href="managerhome.php" class="nav-item nav-link ">Profile</a>
                <a href="add_work.php" class="nav-item nav-link active">AssignTL Work</a>
                <a href="view_task.php" class="nav-item nav-link ">viewTask</a>
                <a href="view_status.php" class="nav-item nav-link ">ViewStatus</a>
				<a href="view_w.php" class="nav-item nav-link ">view Workers</a>
				<a href="view_cc_1.php" class="nav-item nav-link ">ViewCCTV</a>
				<a href="view_ad_1.php" class="nav-item nav-link">View attendance</a>
				<a href="view_m_1.php" class="nav-item nav-link ">View Machinery</a>
				
				<a href="msg.php" class="nav-item nav-link ">Msg</a>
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
    <title>Assign Task to Team Leader</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Assign Task to Team Leader</h2>

<form method="post" action="">
    <label>Task Title:</label>
    <input type="text" name="task_title" required><br>

    <label>Task Description:</label>
    <textarea name="task_description" required></textarea><br>

    <label>Assign To:</label>
    <select name="assigned_to" required>
        <?php while($teamleader = mysqli_fetch_assoc($teamleader_result)) { ?>
            <option value="<?php echo $teamleader['id']; ?>"><?php echo $teamleader['name']; ?></option>
        <?php } ?>
    </select><br>

    <label>Deadline:</label>
    <input type="date" name="deadline" required><br>

    <label>Priority:</label>
    <select name="priority" required>
        <option value="Low">Low</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
    </select><br>

    <button type="submit" name="assign_task">Assign Task</button>
</form>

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
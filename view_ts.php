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

// Ensure the user is logged in as a Team Leader
if (!isset($_SESSION['teamleader_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch the Team Leader's details from the session
$teamleader_id = $_SESSION['teamleader_id'];
$teamleader_name = $_SESSION['teamleader_name'];

// Fetch the Team Leader's assigned tasks from the database
$query = "SELECT * FROM tasks WHERE assigned_to = '$teamleader_id'";
$result = mysqli_query($conn, $query);

// Fetch the Team Leader's personal details
$teamleader_query = "SELECT * FROM teamleader WHERE id = '$teamleader_id'";
$teamleader_result = mysqli_query($conn, $teamleader_query);
$teamleader_data = mysqli_fetch_assoc($teamleader_result);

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
			<a href="teamleaderhome.php" class="nav-item nav-link ">Profile</a>
                <a href="view_ts.php" class="nav-item nav-link active">ViewTask</a>
                <a href="add_ad.php" class="nav-item nav-link ">AddAttendance</a>
                <a href="ad_tas.php" class="nav-item nav-link ">AssignTask Employee</a>
				<a href="view_ad_2.php" class="nav-item nav-link ">Viewattendance</a>
				<a href="view_s2.php" class="nav-item nav-link ">ViewStatus</a>
				<a href="ad_mac.php" class="nav-item nav-link ">Machinery</a>
				
				<a href="msg_1.php" class="nav-item nav-link ">Msg</a>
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

// Check if the form for updating status is submitted
if (isset($_POST['update_status'])) {
    $task_id = mysqli_real_escape_string($conn, $_POST['task_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);
    
    // Update task status in the database
    $update_query = "UPDATE tasks SET status = '$new_status' WHERE id = '$task_id'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Task status updated successfully!'); window.location.href='teamleaderhome.php';</script>";
    } else {
        echo "<script>alert('Error updating status. Please try again.');</script>";
    }
}
?>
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

 <h3>Your Assigned Tasks:</h3>
<table border="1" width="80%" align="center">
    <tr>
	<th>Task Id</th>
        <th>Task Title</th>
        <th>Task Description</th>
        <th>Deadline</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Update Status</th>
    </tr>

    <?php 
    // Assuming $result contains tasks for the logged-in team leader
    while ($task = mysqli_fetch_assoc($result)) { ?>
        <tr align="center">
		<td><?php echo $task['id']; ?></td>
            <td><?php echo $task['task_title']; ?></td>
            <td><?php echo $task['task_description']; ?></td>
            <td><?php echo $task['deadline']; ?></td>
            <td><?php echo $task['priority']; ?></td>
            <td><?php echo $task['status']; ?></td>
            <td>
                <form method="POST" action="">
                    <select name="new_status" required>
                        <option value="Pending" <?php if ($task['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="In Progress" <?php if ($task['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                        <option value="Completed" <?php if ($task['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                    </select>
                    <input type="hidden" name="task_id" value="<?php echo $task['id']; ?>" />
                    <button type="submit" name="update_status">Update</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>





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
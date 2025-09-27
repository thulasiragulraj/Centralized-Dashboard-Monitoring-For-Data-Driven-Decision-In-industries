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

if (isset($_POST['btn'])) {
    $uname = mysqli_real_escape_string($conn, $_POST['uname']);
    $password = mysqli_real_escape_string($conn, $_POST['password']); // Plaintext password

    // Fetch team leader details from the "teamleader" table
    $qry = mysqli_query($conn, "SELECT * FROM teamleader WHERE name='$uname' AND password='$password'");
    $row = mysqli_fetch_assoc($qry);

    if ($row) {
        // Store team leader details in the session
        $_SESSION['teamleader_id'] = $row['id'];
        $_SESSION['teamleader_name'] = $row['name'];
        $_SESSION['teamleader_email'] = $row['email'];
        $_SESSION['teamleader_contact'] = $row['contact'];
        
        // Ensure the address is properly fetched and stored
        $_SESSION['teamleader_address'] = trim($row['address']);
        
        $_SESSION['teamleader_department'] = $row['department'];
        $_SESSION['teamleader_joining_date'] = $row['joining_date'];
        $_SESSION['teamleader_salary'] = $row['salary'];
        $_SESSION['teamleader_role'] = $row['role'];
        $_SESSION['teamleader_status'] = $row['status'];

        // Redirect to team leader home page after successful login
        echo "<script>alert('Login Successfully..'); window.location.href='teamleaderhome.php';</script>";
    } else {
        echo "<script>alert('Invalid Username or Password.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="css/login.css">
    <title>Login | Team Leader</title>
</head>
<body>
<style>
.button {
    width: 100%;
    padding: 12px;
    background: #0413d3 !important;
    color: white !important;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    text-transform: uppercase;
    transition: 0.3s ease-in-out;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    margin-top: 10px;
}
.button:hover { background: #021099 !important; }
.button:active { transform: scale(0.98); }
.back-button { background: #6c757d !important; }
.back-button:hover { background: #5a6268 !important; }
</style>

<div class="container" id="container">
    <div class="form-container sign-in">
       <form method="post" action="">
            <h1>TEAM LEADER LOGIN</h1>
            <div class="social-icons">
                <a href="#" class="icon"><i class="fa-brands fa-google-plus-g"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-github"></i></a>
                <a href="#" class="icon"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
            <span>or use your username password</span>
            <input name="uname" type="text" placeholder="Username" required />
            <input name="password" type="password" placeholder="Password" required/> 
            <a href="#">Forget Your Password?</a>
            <input name="btn" type="submit" value="Login" class="button"/>
            <input type="button" value="Back" class="button back-button" onClick="history.back()"/>
        </form>
    </div>
<div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Hello, Team Leader!</h1>
                    <p>Enter your  details correctly</p>
                    
                </div>
            </div>
        </div>
    </div>

<script src="js/login.js"></script>
</body>
</html>
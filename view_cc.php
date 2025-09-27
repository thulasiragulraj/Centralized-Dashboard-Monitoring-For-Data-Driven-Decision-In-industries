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

// Delete user
if(isset($_GET['delete_id']) && isset($_GET['role'])) {
    $delete_id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    $role = mysqli_real_escape_string($conn, $_GET['role']);

    // Determine table based on role
    $table = "";
    if ($role == "Manager") {
        $table = "manager";
    } elseif ($role == "Team Leader") {
        $table = "team_leader";
    } elseif ($role == "Employee") {
        $table = "employee";
    }

    if ($table != "") {
        $delete_query = "DELETE FROM $table WHERE id='$delete_id'";
        if(mysqli_query($conn, $delete_query)) {
            echo "<script>alert('$role deleted successfully!'); window.location.href='view_d.php';</script>";
        } else {
            echo "<script>alert('Error deleting $role. Try again.');</script>";
        }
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
                <a href="adminhome.php" class="nav-item nav-link ">Add manager</a>
                <a href="ad_tl.php" class="nav-item nav-link">Add TL</a>
                <a href="ad_emp.php" class="nav-item nav-link">Add Employee</a>
				<a href="view_d.php" class="nav-item nav-link">View Details</a>
				<a href="view_cc.php" class="nav-item nav-link active">View CCTV</a>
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
    <title>Camera & Video Recorder</title>
    <style>
        video {
            width: 100%;
            max-width: 600px;
            border: 3px solid #000;
            border-radius: 10px;
        }
        button {
            padding: 10px;
            margin: 5px;
            background: #0413d3;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .video-container {
            margin-top: 20px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }
        .video-item {
            background: #f9f9f9;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .video-item video {
            width: 100%;
            border-radius: 10px;
        }
        .delete-btn {
            background: red;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        #recordingIndicator {
            display: none;
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Live Camera & Video Recording</h2>
    
    <video id="video" autoplay></video>
    <br>
    <button onClick="startRecording()">Start Recording</button>
    <button onClick="stopRecording()">Stop Recording</button>
    <p id="recordingIndicator">Recording...</p>
    <br>
    <h3>Recorded Videos</h3>
    <div id="videoList" class="video-container"></div>

    <script>
        let mediaRecorder;
        let recordedChunks = [];
        let recordingIndicator = document.getElementById('recordingIndicator');
        let videoStorage = [];  // Store videos in script

        // Access camera
        navigator.mediaDevices.getUserMedia({ video: true, audio: true })
            .then(stream => {
                document.getElementById('video').srcObject = stream;
                mediaRecorder = new MediaRecorder(stream);

                mediaRecorder.ondataavailable = event => recordedChunks.push(event.data);

                mediaRecorder.onstop = () => {
                    const blob = new Blob(recordedChunks, { type: 'video/webm' });
                    recordedChunks = [];
                    saveVideo(blob);
                    recordingIndicator.style.display = 'none';
                };
            })
            .catch(error => console.error("Camera access denied: ", error));

        function startRecording() {
            recordedChunks = [];
            mediaRecorder.start();
            recordingIndicator.style.display = 'block';
        }

        function stopRecording() {
            mediaRecorder.stop();
        }

        function saveVideo(blob) {
            const reader = new FileReader();
            reader.readAsDataURL(blob);
            reader.onloadend = () => {
                const videoData = {
                    url: reader.result,
                    timestamp: new Date().toLocaleString()
                };
                videoStorage.push(videoData);  // Store video in global array
                displaySavedVideo(videoData);
            };
        }

        function displaySavedVideo(videoData) {
            const videoList = document.getElementById('videoList');
            
            const videoItem = document.createElement('div');
            videoItem.classList.add('video-item');
            
            const videoElement = document.createElement('video');
            videoElement.src = videoData.url;
            videoElement.controls = true;
            
            const timeLabel = document.createElement('p');
            timeLabel.textContent = `Recorded on: ${videoData.timestamp}`;
            
            const deleteButton = document.createElement('button');
            deleteButton.textContent = 'Delete';
            deleteButton.classList.add('delete-btn');
            deleteButton.onclick = () => deleteVideo(videoItem, videoData);
            
            videoItem.appendChild(videoElement);
            videoItem.appendChild(timeLabel);
            videoItem.appendChild(deleteButton);
            videoList.appendChild(videoItem);
        }

        function deleteVideo(videoItem, videoData) {
            videoItem.remove();
            videoStorage = videoStorage.filter(video => video.url !== videoData.url); // Remove from storage
        }
    </script>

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
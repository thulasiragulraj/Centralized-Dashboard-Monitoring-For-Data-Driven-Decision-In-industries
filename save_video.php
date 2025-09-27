<?php
// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$database = "1_indust_tb";

// Create a connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set target directory for uploads
$targetDir = "uploads/";

// Ensure the folder exists and has correct permissions
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Debugging - Print received file details
if (!isset($_FILES['videoFile'])) {
    die("Error: No file uploaded!");
}
print_r($_FILES);  // Debugging output

// Process the uploaded video file
if ($_FILES['videoFile']['error'] === 0) {
    $videoFile = $_FILES['videoFile'];
    $videoName = "video_" . time() . ".webm"; // Generate unique file name
    $videoPath = $targetDir . $videoName;

    // Move uploaded file to the uploads folder
    if (move_uploaded_file($videoFile["tmp_name"], $videoPath)) {
        
        // Insert video details into the database
        $stmt = $conn->prepare("INSERT INTO videos (video_name, video_path) VALUES (?, ?)");

        // Check if statement is prepared successfully
        if (!$stmt) {
            die("SQL Error: " . $conn->error);
        }

        // Bind parameters and execute query
        $stmt->bind_param("ss", $videoName, $videoPath);
        
        if ($stmt->execute()) {
            echo "Video Saved Successfully!";
        } else {
            echo "Error Saving to Database: " . $stmt->error;
        }

        // Close statement
        $stmt->close();
    } else {
        echo "Error Moving File to Uploads Folder!";
    }
} else {
    echo "File Upload Error: " . $_FILES['videoFile']['error'];
}

// Close database connection
$conn->close();
?>

<?php
require('fpdf.php');

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "1_indust_tb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();
if (!isset($_SESSION['teamleader_id'])) {
    header('Location: login.php');
    exit();
}

// Fetch date range
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : "";
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : "";

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Team Leader & Employee Attendance Report', 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 12);

// Function to generate a table
function generateTable($pdf, $title, $query, $conn, $headers) {
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 10, $title, 0, 1, 'C');
    $pdf->Ln(5);

    // Table Headers
    $pdf->SetFont('Arial', 'B', 10);
    foreach ($headers as $col) {
        $pdf->Cell(45, 10, $col, 1, 0, 'C');
    }
    $pdf->Ln();

    // Fetch Data
    $result = mysqli_query($conn, $query);
    if (!$result) {
        $pdf->Cell(0, 10, 'No records found', 1, 1, 'C');
        return;
    }

    $pdf->SetFont('Arial', '', 10);
    while ($row = mysqli_fetch_assoc($result)) {
        $pdf->Cell(45, 10, $row['id'], 1);
        $pdf->Cell(45, 10, $row['name'], 1);
        $pdf->Cell(45, 10, $row['attendance_status'], 1);
        $pdf->Cell(45, 10, $row['attendance_date'], 1);
        $pdf->Ln();
    }
    $pdf->Ln(5);
}

// Queries for Attendance
$teamleader_query = "SELECT attendance.id, teamleader.name, attendance.attendance_status, attendance.attendance_date 
                     FROM attendance 
                     INNER JOIN teamleader ON attendance.team_member_id = teamleader.id
                     WHERE attendance.attendance_date BETWEEN '$from_date' AND '$to_date'
                     ORDER BY attendance.attendance_date DESC";

$employee_query = "SELECT attendance_1.id, employee.name AS name, attendance_1.attendance_status, attendance_1.attendance_date 
                   FROM attendance_1 
                   INNER JOIN employee ON attendance_1.employee_id = employee.id
                   WHERE attendance_1.attendance_date BETWEEN '$from_date' AND '$to_date'
                   ORDER BY attendance_1.attendance_date DESC";

// Generate tables for Team Leader & Employee Attendance
generateTable($pdf, "Team Leader Attendance", $teamleader_query, $conn, array("ID", "Name", "Status", "Date"));
generateTable($pdf, "Employee Attendance", $employee_query, $conn, array("ID", "Name", "Status", "Date"));

// Output PDF
$pdf->Output('D', 'Attendance_Report.pdf');
?>

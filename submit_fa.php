<?php
$conn = new mysqli("localhost", "root", "", "mydb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_attendance'])) {
    $date = $_POST['attendance_date'] ?? null;
    $statuses = $_POST['status'] ?? null;
    $department = $_POST['department'] ?? '';

    if ($date && $statuses) {
        foreach ($statuses as $faculty_name => $status) {
            $faculty_name = $conn->real_escape_string($faculty_name);
            $status = $conn->real_escape_string($status);
            $insert = "INSERT INTO attendancefa (faculty_name, department, date, status) 
                       VALUES ('$faculty_name', '$department', '$date', '$status')";
            mysqli_query($conn, $insert);
        }
        echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin-bottom: 10px; text-align:center'>
        Attendance submitted successfully!</div>";
    } else {
        echo "<p style='color:red;'>Missing attendance data.</p>";
    }
}
?>

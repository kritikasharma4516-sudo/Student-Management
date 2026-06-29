<?php
$conn = new mysqli("localhost", "root", "", "mydb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_attendance'])) {
    $date = $_POST['attendance_date'] ?? null;
    $statuses = $_POST['status'] ?? null;
    $course = $_POST['course'] ?? '';

    if ($date && $statuses) 
        {
        foreach ($statuses as $student_name => $status) {
            $student_name = $conn->real_escape_string($student_name);
            $status = $conn->real_escape_string($status);
            $insert = "INSERT INTO attendance (student_name, course, date, status) 
                       VALUES ('$student_name', '$course', '$date', '$status')";
            mysqli_query($conn, $insert);
        }
        echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin-bottom: 10px; text-align:center'>
        Attendance submitted successfully!</div>";
    } else {
        echo "<p style='color:red;'>Missing attendance data.</p>";
    }
}
?>

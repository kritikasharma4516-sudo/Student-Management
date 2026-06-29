<?php 
session_start();
$conn = new mysqli("localhost", "root", "", "mydb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mark Student Attendance</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #fff8e1, #e1f5fe);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            padding: 40px;
        }

        .container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 700px;
            animation: fadeIn 0.6s ease;
        }

        h2 {
            color: #d84315;
            margin-bottom: 25px;
            text-align: center;
        }

        h3 {
            margin-top: 20px;
            color: #444;
        }

        label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: #333;
        }

        select, input[type="date"] {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        select:hover, input[type="date"]:hover {
            border-color: #fb8c00;
            background-color: #fffaf2;
        }

        .student-row {
            display: flex;
            justify-content: space-around;
            align-items: center;
            margin-bottom: 15px;
        }

        .student-row label {
            margin-bottom: 0;
            font-weight: bold;
            flex: 1;
        }

        .student-row select {
            flex: 1;
            margin-left: 15px;
        }

        button {
            width: 100%;
            background-color: #ef6c00;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #bf360c;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        p {
            text-align: center;
            margin-top: 20px;
            font-style: italic;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Mark Student Attendance</h2>

    <!-- Course Selection -->
    <form method="POST">
        <label for="Courses">Select Course:</label>
        <select name="Courses" required>
            <option value="" disabled selected>Select</option>
            <option value="MCA">MCA</option>
            <option value="MBA">MBA</option>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="B.TECH">B.TECH</option>
        </select>
        <button type="submit" name="filter">Show Students</button>
    </form>

    <?php
    if (isset($_POST['filter'])) {
        $selected_course = $_POST['Courses'];
        $students = mysqli_query($conn, "SELECT * FROM student WHERE Courses = '$selected_course' AND status='accepted'");

        if (mysqli_num_rows($students) > 0) {
            echo "<form method='POST' action='submit.php'>";
            echo "<label for='attendance_date'>Select Date:</label>";
            echo "<input type='date' name='attendance_date' required>";
            echo "<h3>Course: $selected_course</h3>";

            while ($student = mysqli_fetch_assoc($students)) {
                $name = htmlspecialchars($student['Name']);
                echo "<div class='student-row'>";
                echo "<label>$name</label>";
                echo "<select name='status[$name]' required>
                        <option value='Present'>Present</option>
                        <option value='Absent'>Absent</option>
                        <option value='Late'>Late</option>
                        <option value='Excused'>Excused</option>
                      </select>";
                echo "</div>";
            }

            echo "<input type='hidden' name='course' value='$selected_course'>";
            echo "<button type='submit' name='submit_attendance'>Submit Attendance</button>";
            echo "</form>";
        } else {
            echo "<p>No students found for course: <strong>$selected_course</strong></p>";
        }
    }
    ?>
</div>

</body>
</html>

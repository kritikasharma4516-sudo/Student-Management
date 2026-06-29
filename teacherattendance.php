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
    <title>Mark Attendance</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #fce4ec);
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
            color: #1565c0;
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
            border-color: #1976d2;
            background-color: #f3faff;
        }

        .faculty-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .faculty-row label {
            margin-bottom: 0;
            font-weight: bold;
            flex: 1;
        }

        .faculty-row select {
            flex: 1;
            margin-left: 15px;
        }

        button {
            width: 100%;
            background-color: #1976d2;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #0d47a1;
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
    <h2>Mark Faculty Attendance</h2>

    <!-- Department Selection -->
    <form method="POST">
        <label for="department">Select Department:</label>
        <select name="department" required>
            <option disabled selected>Department</option>
            <option>Science</option>
            <option>Finance</option>
            <option>Hindi</option>
            <option>English</option>
            <option>Maths</option>
        </select>
        <button type="submit" name="filter">Show Faculty</button>
    </form>

    <?php
    if (isset($_POST['filter'])) {
        $selected_dep = $_POST['department'];
        $facultys = mysqli_query($conn, "SELECT * FROM faculty WHERE Department = '$selected_dep'");

        if (mysqli_num_rows($facultys) > 0) {
            echo "<form method='POST' action='submit_fa.php'>";
            echo "<label for='attendance_date'>Select Date:</label>";
            echo "<input type='date' name='attendance_date' required>";

            echo "<h3>Department: $selected_dep</h3>";

            while ($faculty = mysqli_fetch_assoc($facultys)) {
                $name = htmlspecialchars($faculty['Name']);
                echo "<div class='faculty-row'>";
                echo "<label>$name</label>";
                echo "<select name='status[$name]' required>
                        <option value='Present'>Present</option>
                        <option value='Absent'>Absent</option>
                        <option value='Late'>Late</option>
                        <option value='Excused'>Excused</option>
                      </select>";
                echo "</div>";
            }

            echo "<input type='hidden' name='department' value='$selected_dep'>";
            echo "<button type='submit' name='submit_attendance'>Submit Attendance</button>";
            echo "</form>";
        } else {
            echo "<p>No faculty found for department: <strong>$selected_dep</strong></p>";
        }
    }
    ?>
</div>

</body>
</html>

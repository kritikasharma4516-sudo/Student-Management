<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Timetable Entry</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e0f7fa, #f1f8e9);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        form {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 500px;
            animation: fadeIn 1s ease forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        label, select {
            opacity: 0;
            transform: translateX(-30px);
            animation: slideIn 0.6s ease forwards;
            display: block;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        select {
            width: 100%;
            padding: 8px 12px;
            margin-top: 5px;
            margin-bottom: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            transition: 0.3s ease;
        }

        select:hover {
            border-color: #26a69a;
            background-color: #f0fdfc;
        }

        input[type="submit"], .back {
            width: 100%;
            background-color: #26a69a;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 20px;
            transition: 0.3s ease;
            animation: pulse 1.5s infinite ease-in-out;
        }

        input[type="submit"]:hover,
        .back:hover {
            background-color: #00796b;
            animation: none;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.03); }
            100% { transform: scale(1); }
        }

        .message {
            text-align: center;
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<?php
session_start();
$conn = new mysqli("localhost", "root", "", "mydb");

$selected_teacher = $_POST['teach_name'] ?? ($_SESSION['selected_teacher'] ?? '');
$selected_day = $_POST['day'] ?? '';

$courses = [];
$course_options = "";

$result = $conn->query("SELECT course_name FROM courses");
while ($row = $result->fetch_assoc()) {
    $course = $row['course_name'];
    $courses[] = $course;
    $course_options .= "<option value='$course'>$course</option>";
}

$teacher_name = "";
$faculty = $conn->query("SELECT Name FROM faculty");
while ($row = $faculty->fetch_assoc()) {
    $facultyy = $row['Name'];
    $selected = ($facultyy === $selected_teacher) ? "selected" : "";
    $teacher_name .= "<option value='$facultyy' $selected>$facultyy</option>";
}
$periods = array_fill(1, 5, "");
$existing_timetable_found = false;

if ($selected_teacher && $selected_day) {
    $stmt = $conn->prepare("SELECT period1, period2, period3, period4, period5 FROM timetable WHERE teacher_name = ? AND day = ?");
    $stmt->bind_param("ss", $selected_teacher, $selected_day);
    $stmt->execute();
    $stmt->bind_result($period1, $period2, $period3, $period4, $period5);
    if ($stmt->fetch()) {
        $periods = [1 => $period1, 2 => $period2, 3 => $period3, 4 => $period4, 5 => $period5];
        $existing_timetable_found = true;
    }
    $stmt->close();
}
?>
<form method="POST" action="insert_timetable.php" onsubmit="return validateForm()">
    <?php if ($existing_timetable_found): ?>
        <p class="message">Timetable found for <strong><?= htmlspecialchars($selected_teacher) ?></strong> on <strong><?= htmlspecialchars($selected_day) ?></strong>.</p>
    <?php endif; ?>

    <label>Teacher Name:</label>
    <select name="teach_name" id="teacherSelect" required>
        <option value='' >-- Select Teacher --</option>
        <?= $teacher_name ?>
    </select>   

    <label>Day:</label>
    <select name="day" id="daySelect" required>
       <option value='' >-- Select Day --</option>>
        <?php
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
        foreach ($days as $day) {
            $selected = ($selected_day == $day) ? 'selected' : '';
            echo "<option value='$day' $selected>$day</option>";
        }
        ?>
    </select>

    <?php
    for ($i = 1; $i <= 5; $i++) {
    echo "<label>Period $i:</label>";
    echo "<select name='period$i' required>";
    echo "<option value=''>-- Select Course --</option>"; 
    foreach ($courses as $course) {
        $selected = ($existing_timetable_found && $periods[$i] === $course) ? "selected" : "";
        echo "<option value='$course' $selected>$course</option>";
    }
    echo "</select>";
}

    ?>

    <input type="submit" formaction="insert_timetable.php" value="Add Timetable">
    <button class="back" type="button" onclick="window.location.href ='admin.php';">Back</button>
</form>

<script>
function validateForm() {
    const teacher = document.getElementById('teacherSelect').value;
    const day = document.getElementById('daySelect').value;
    if (!teacher || !day) {
        alert("Please select both a teacher and a day.");
        return false;
    }
    return true;
}



</script>
</body>
</html>

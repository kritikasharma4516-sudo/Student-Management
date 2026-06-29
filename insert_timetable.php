<?php
$conn = new mysqli("localhost", "root", "", "mydb");
session_start();

$teacher_name = $_POST['teach_name'] ?? '';
$day = $_POST['day'] ?? '';
$period1 = $_POST['period1'] ?? '';
$period2 = $_POST['period2'] ?? '';
$period3 = $_POST['period3'] ?? '';
$period4 = $_POST['period4'] ?? '';
$period5 = $_POST['period5'] ?? '';

$_SESSION['selected_teacher'] = $teacher_name;



$check = $conn->prepare("SELECT COUNT(*) FROM timetable WHERE teacher_name = ? AND day = ?");
$check->bind_param("ss", $teacher_name, $day);
$check->execute();
$check->bind_result($count);
$check->fetch();
$check->close();

if ($count > 0) {
 
    $stmt = $conn->prepare("UPDATE timetable SET period1 = ?, period2 = ?, period3 = ?, period4 = ?, period5 = ? WHERE teacher_name = ? AND day = ?");
    $stmt->bind_param("sssssss", $period1, $period2, $period3, $period4, $period5, $teacher_name, $day);
    $action = "updated";
} else {
    
    $stmt = $conn->prepare("INSERT INTO timetable (teacher_name, day, period1, period2, period3, period4, period5) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $teacher_name, $day, $period1, $period2, $period3, $period4, $period5);
    $action = "added";
}

if ($stmt->execute()) {
    echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin: 20px auto; width: 60%; text-align: center; font-family: Arial, sans-serif; font-size: 18px;'>
        Timetable <strong>$action</strong> successfully for <strong>$teacher_name</strong> on <strong>$day</strong>!
    </div>";
   
} else {
    echo "<div style='padding: 10px; background-color: #ffe6e6; color: #990000; border: 1px solid #ff0000; border-radius: 5px; margin: 20px auto; width: 60%; text-align: center; font-family: Arial, sans-serif; font-size: 16px;'>
        Error: " . htmlspecialchars($stmt->error) . "
    </div>";
}

$stmt->close();
$conn->close();
?>

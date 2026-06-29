<?php
$Name = ($_POST['Name']);
$Email = ($_POST['Email']);
$PhoneNumber = ($_POST['PhoneNumber']);
$dob=($_POST['dob']);
$Courses=($_POST['Courses']);
$sem=($_POST['sem']);
if (empty($Name) || empty($Email) || empty($PhoneNumber) || empty($dob) || empty($Courses) || empty($sem))
{
    echo "Please fill in all fields.";
    exit;
}
if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) 
{
    echo "Invalid email format.";
    exit;
}
if (strlen($PhoneNumber) != 10 || !is_numeric($PhoneNumber))
 {
    echo "Phone number must be exactly 10 digits.";
    exit;
}
$conn = new mysqli("localhost", "root", "", "mydb");
if ($conn->connect_error) 
{
    die("Connection failed: " . $conn->connect_error);
}
$query="INSERT INTO registers (Name,Email,PhoneNumber,dob,Courses,sem) VALUES (?,?,?,?,?,?)";
$stmtinsert= $conn->prepare($query);
$stmtinsert->bind_param("ssssss", $Name, $Email, $PhoneNumber, $dob, $Courses, $sem);
$result = $stmtinsert->execute();
if ($result) {
    echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin-bottom: 10px; text-align:center'>
Request sent successfully</div>";
} else {
    echo "Error in values: " . $stmtinsert->error;
}
?>

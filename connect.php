<?php
session_start();
$Name = trim($_POST['Name']);
$Email = trim($_POST['Email']);
$Password = trim($_POST['Password']); // from form input

if (empty($Name) || empty($Email) || empty($Password)) {
    echo "<script>alert('Please fill in all fields.'); window.history.back();</script>";
    exit;
}

if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Invalid email format.'); window.history.back();</script>";
    exit;
}

$conn = new mysqli("localhost", "root", "", "mydb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to check user details
function checkLogin($conn, $table, $Email, $Name, $Password) {
    $stmt = $conn->prepare("SELECT * FROM $table WHERE Email = ?");
    $stmt->bind_param("s", $Email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Email exists, now check Name
        if ($row['Name'] !== $Name) {
            echo "<script>alert('Name does not match.'); window.history.back();</script>";
            exit;
        }
        // Check password (hashed version recommended)
       if ($row['Password'] !== $Password) {
    echo "<script>alert('Incorrect password.'); window.history.back();</script>";
    exit;
}

        // ✅ All correct
        return true;
    }
    return false; // email not found in this table
}

// ✅ Check Admin
if (checkLogin($conn, "admin", $Email, $Name, $Password)) {
    $_SESSION['Email'] = $Email;
    $_SESSION['Role'] = 'admin';
    $_SESSION['Name'] = $Name;
    header("Location: admin.php");
    exit;
}

// ✅ Check Faculty
if (checkLogin($conn, "faculty", $Email, $Name, $Password)) {
    $_SESSION['Email'] = $Email;
    $_SESSION['Role'] = 'faculty';
    $_SESSION['Name'] = $Name;
    header("Location: faculty.php");
    exit;
}

// ✅ Check Student
if (checkLogin($conn, "student", $Email, $Name, $Password)) {
    $_SESSION['Email'] = $Email;
    $_SESSION['Role'] = 'student';
    $_SESSION['Name'] = $Name;
    header("Location: student.php");
    exit;
}

// ❌ If no email in any table
echo "<script>alert('No account found with this Email.'); window.history.back();</script>";
exit;
?>

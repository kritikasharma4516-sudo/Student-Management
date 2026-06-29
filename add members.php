<?php
session_start();
$conn = new mysqli("localhost", "root", "", "mydb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['role'])) {
    $role = $_POST['role'];

    if ($role === 'student') 
        {      
        $s_name = $_POST['s_Name'] ;
        $s_email = $_POST['s_Email'];
        $s_phone = $_POST['s_PhoneNumber'] ;
        $dob = $_POST['DOB'] ;
        $course = $_POST['Courses'];
        $semester = $_POST['Semester'] ;
        $year = date('Y', strtotime($dob));
        $password = $s_name . $year;
     $insert_query = "INSERT INTO student (Name, Email, PhoneNumber, dob, Courses, Semester, status, password)
                         VALUES ('$s_name', '$s_email', '$s_phone', '$dob', '$course', '$semester', 'accepted', '$password')";
        $insert_run = mysqli_query($conn, $insert_query);
    
        if ($insert_run) {
            echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin-bottom: 10px; text-align:center'>
            Student registered successfully!</div>";
        } else {
            echo "Error registering student.  ".mysqli_error($conn);
        }
       

    } elseif ($role === 'faculty') {
          $dep_id = $_POST['f_id'] ;
        $name = $_POST['f_Name'] ;
        $email = $_POST['f_Email'] ;
        $phone = $_POST['f_PhoneNumber'] ;
        $department = $_POST['department'] ;
        $password = $_POST['f_password'] ;
       $insert_query = "INSERT INTO faculty (Name, Email, PhoneNumber, Department, DepartmentID, Password)
                         VALUES ('$name', '$email', '$phone','$department','$dep_id','$password')";
        $insert_run = mysqli_query($conn, $insert_query);
    
        if ($insert_run) {
            echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin-bottom: 10px; text-align:center'>
            Faculty registered successfully!</div>";
        } else {
            echo "Error registering faculty." .mysqli_error($conn);
        }
       


    } elseif ($role === 'admin') {
              $name = $_POST['a_Name'];
        $email = $_POST['a_Email'];
        $phone = $_POST['a_PhoneNumber'] ;
        $password = $_POST['a_password'];

     $insert_query = "INSERT INTO admin (Name, Email, PhoneNumber, password)
                         VALUES ('$name', '$email', '$phone','$password')";
        $insert_run = mysqli_query($conn, $insert_query);
    
        if ($insert_run) {
            echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin-bottom: 10px; text-align:center'>
            Admin registered successfully!</div>";
        } else {
            echo "Error registering admin.";
        }
      

    } else {
        echo "Invalid role selected.";
    }
} else {
    echo "No role selected.";
}

$conn->close();
?>

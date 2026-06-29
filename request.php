<?php
$Email = ($_POST['Email']);
$conn = new mysqli("localhost", "root", "", "mydb");
if ($conn->connect_error) 
{
    die("Connection failed: " . $conn->connect_error);
}
if (isset($_POST['accept'])) 
    {
         $query = "UPDATE registers SET status = 'accepted' WHERE Email = '$Email'";
    $query_run = mysqli_query($conn, $query);
    $fetch_student = "SELECT Name, Email, PhoneNumber, dob, Courses, sem FROM registers WHERE Email = '$Email'";
    $result = mysqli_query($conn, $fetch_student);
    $row = mysqli_fetch_assoc($result);
    if ($row) {
        $name = $row['Name'];
        $email = $row['Email'];
        $phone = $row['PhoneNumber'];
        $dob = $row['dob'];
        $course = $row['Courses'];
        $sem = $row['sem'];
        $year = date('Y', strtotime($dob));
        $password = $name . $year;
            $insert_query = "INSERT INTO student (Name, Email, PhoneNumber, dob, Courses, Semester, status, password)
                         VALUES ('$name', '$email', '$phone', '$dob', '$course', '$sem', 'accepted', '$password')";
        $insert_run = mysqli_query($conn, $insert_query);
    
        if ($insert_run) {
           echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin-bottom: 10px;  text-align:center'>
        Student accepted and inserted successfully.
      </div>";

        }}

    $delete_query = "DELETE FROM registers WHERE status = 'accepted'";
    $delete_query_run = mysqli_query($conn, $delete_query);

    if ($delete_query_run) {
       echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin-bottom: 10px;  text-align:center'>
        Deleted accepted records from register table.
      </div>";
    }

}
if (isset($_POST['reject'])) {
   $Email = ($_POST['Email']);
    $query = "UPDATE registers SET status = 'rejected' WHERE Email = '$Email'";
    $query_run= mysqli_query($conn, $query);
   if($query_run)
    {
    echo "Student request has been rejected<br>";
   }
    $delete_query = "DELETE FROM registers WHERE status = 'rejected'";
    $delete_query_run = mysqli_query($conn, $delete_query);

    if ($delete_query_run) {
        echo "Deleted rejected records from register table.";
    }
}
?>
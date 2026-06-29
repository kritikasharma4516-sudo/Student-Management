<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/regular.min.css">
    <link rel="stylesheet" href="dash.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <title>admin</title>
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <img src="images/logo.jpg">
                <button class="toggle-btn" onclick="togglesidebar()">☰</button>
                <p>PreroGative (Group of Computer Institute)</p>
            </div>
            <ul>
                <li><a href="timetable.php"><i class="fa-solid fa-list-check"></i></a></li>
                <li><a href="https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.whatsapp.com%2F&psig=AOvVaw2pT9Oho0QLrH-BV_lyu4Sr&ust=1753516883265000&source=images&cd=vfe&opi=89978449&ved=0CAQQn5wMahcKEwi4oMnIxdeOAxUAAAAAHQAAAAAQBA">
                <i class="fa-brands fa-whatsapp"></i></a></li>
                 <li><a href="courses.html"><i class="fa-solid fa-book-open"></i></a></li>
                 <li><a href="logout.php"><i class="fa-solid fa-power-off"></i></a></li>
            </ul>
        </nav>
    </header>
    <div class="sidebar" id=sidebar>
        <ul>
           
            <br><br>
            <li><a href="admin.php"> <i class="fa-solid fa-house-user"></i> Dashboard</a></li><br>
       
                         <li><a href="add student.php"><i class="fa-solid fa-user-plus"></i>Add Members</a></li>
                          <li><a href="displaytimetable.php"><i class="fa-solid fa-table"></i>View TimeTable</a></li>
                           
                        
                   
            <button class="dropdown-btn"><i class="fa-solid fa-check-double"></i>Attendance 
                </i>
            </button>
            <div class="dropdown-container">
                <a href="attendance.php"><i class="fa-solid fa-arrow-right"></i> Students</a><br><br>
                <a href="teacherattendance.php"><i class="fa-solid fa-arrow-right"></i> Faculty</a>
                            </div>
        </ul>
    </div>
    <div class="main" id="main">
        <div class="cards">
            <div class="card">
                <h4> Total Students  <i class="fa-solid fa-graduation-cap"></i>
                    <hr>
                </h4>

                <?php
$conn = new mysqli("localhost", "root", "", "mydb");
$dash_student_query = "SELECT * FROM student";
$dash_student_query_run = mysqli_query($conn, $dash_student_query);

if ($dash_student_query_run) {
    $student_total = mysqli_num_rows($dash_student_query_run);

    if ($student_total > 0) {
        echo "<p>$student_total</p>";
    } else {
        echo "<p>No Data</p>";
    }
} else {
    echo "<p>Query Failed: " . mysqli_error($conn) . "</p>";
}
?>
            </div>
            <div class="card">
                <h4> Total Faculty  <i class="fa-solid fa-users"></i>
                    <hr>
                </h4>
                <?php
$conn = new mysqli("localhost", "root", "", "mydb");
$dash_student_query = "SELECT * FROM faculty";
$dash_student_query_run = mysqli_query($conn, $dash_student_query);
if ($dash_student_query_run) {
    $student_total = mysqli_num_rows($dash_student_query_run);

    if ($student_total > 0) {
        echo "<p>$student_total</p>";
    } else {
        echo "<p>No Data</p>";
    }
} else {
    echo "<p>Query Failed: " . mysqli_error($conn) . "</p>";
}
?>
            </div>
            <div class="card">
                <h4> New Login Access <i class="fa-solid fa-plus"></i>
                    <hr>
                </h4>
                <?php
$conn = new mysqli("localhost", "root", "", "mydb");
$dash_student_query = "SELECT * FROM registers";
$dash_student_query_run = mysqli_query($conn, $dash_student_query);

if ($dash_student_query_run) {
    $student_total = mysqli_num_rows($dash_student_query_run);

    if ($student_total > 0) {
        echo "<p>$student_total</p>";
    } else {
        echo "<p>No Data</p>";
    }
} else {
    echo "<p>Query Failed: " . mysqli_error($conn) . "</p>";
}
?>
            </div>
        </div>
        <div class="column">
            <div class="recent-logins">
                <h3>Faculty Details</h3>               
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>PhoneNumber</th>
                            <th>Department</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
$fetch_query = "SELECT * FROM faculty";
$fetch_query_run = mysqli_query($conn, $fetch_query);
if (mysqli_num_rows($fetch_query_run) > 0) {
    foreach ($fetch_query_run as $row) {
        ?>
                        <tr>
                            <td>
                                <?php echo $row['DepartmentID']; ?>
                            </td>
                            <td>
                                <?php echo $row['Name']; ?>
                            </td>
                            <td>
                                <?php echo $row['Email']; ?>
                            </td>
                            <td>
                                <?php echo $row['PhoneNumber']; ?>
                            </td>
                            <td>
                                <?php echo $row['Department']; ?>
                            </td>
                        </tr>
                        <?php
    }
} else 
{
    ?>
                        <tr>
                            <td colspan="5">No Record</td>
                        </tr>
                        <?php
}
?>

                    </tbody>
                </table>
            </div>
            <div class="chart">
                <h3>PIE CHART
                    <hr>
                </h3>
                <?php
$conn = new mysqli("localhost", "root", "", "mydb");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$studentCount = $conn->query("SELECT COUNT(*) as count FROM student")->fetch_assoc()['count'];
$facultyCount = $conn->query("SELECT COUNT(*) as count FROM faculty")->fetch_assoc()['count'];
$newLoginCount = $conn->query("SELECT COUNT(*) as count FROM registers")->fetch_assoc()['count'];

?>



                <canvas id="myChart" style="width:100%;max-width:600px;"></canvas>

<script>
  const xValues = ["Student", "Faculty", "New Login Access"];
  const yValues = [
    <?php echo $studentCount; ?>,
    <?php echo $facultyCount; ?>,
    <?php echo $newLoginCount; ?>
  ];
  const barColors = ["#44a4fd", "#f1bf18", "#a92ec2"];

  new Chart("myChart", {
    type: "doughnut",
    data: {
      labels: xValues,
      datasets: [{
        backgroundColor: barColors,
        data: yValues
      }]
    },
    options: {
      title: {
        display: true,
       
      }
    }
  });
</script>
            </div>
               </div>
                <div class="req-register">
                <h3>Requests</h3>
                              <table class="requests">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>PhoneNumber</th>
                            <th>DOB</th>
                            <th>Courses</th>
                            <th>Semester</th>
                            <th>Status</th>
                            <th>accept/reject</th>
                        </tr>
                    </thead>
                  <?php
$fetch_query = "SELECT * FROM registers";
$fetch_query_run = mysqli_query($conn, $fetch_query);
if (mysqli_num_rows($fetch_query_run) > 0) {
    foreach ($fetch_query_run as $row) {
        ?>
        <tr>
            <td><?php echo $row['Name']; ?></td>
            <td><?php echo $row['Email']; ?></td>
            <td><?php echo $row['PhoneNumber']; ?></td>
            <td><?php echo $row['dob']; ?></td>
            <td><?php echo $row['Courses']; ?></td>
            <td><?php echo $row['sem']; ?></td>
            <td>
                <?php echo $row['status']; ?>       
    </td>
    <td>     
                <form method="POST" action="request.php">
                    <input type="hidden" name="Email" value="<?php echo $row['Email']; ?>">
                    <button type="submit" name="accept" class="accept">Accept</button>
                    <button type="submit" name="reject" class="reject">Reject</button>
                </form>
            </td>
        </tr>
        <?php
    }
} else {
    echo "<tr><td colspan='8'>No Record Found</td></tr>";
}
?>
</table>
            </div>
            
</body>

<script src="scriptdash.js"></script>

</html>
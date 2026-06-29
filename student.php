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
    <title>Students</title>
</head>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background-color: #f2f2f2;
        display: flex;
    }

    nav {
        position: fixed;
        top: 0;
        left: 0;
        background: bisque;
        height: 60px;
        width: 100%;
        z-index: 1000;
        color: black;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 30px;
        box-shadow: 2px 0 20px rgba(0, 0, 0, 0.1);

        transform: translateY(-100%);
        opacity: 0;
        animation: slideDown 2s ease-out forwards;

    }

    @keyframes slideDown {
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    nav.scrolled {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        background-color: #ffebcd;
        transition: all 0.3s ease-in-out;
    }

    .logo {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px;
    }

    .logo img {
        height: 50px;
        width: 130px;
        margin-right: 10px;
    }

    .logo p {
        flex: 1;
        font-size: 18px;
        margin: 0;
        text-align: center;
    }

    .toggle-btn {
        font-size: 24px;
        margin: 15px;
        background: none;
        border: none;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .toggle-btn.active {
        transform: rotate(90deg);
    }

    nav ul {
        display: flex;
        gap: 30px;
        align-items: center;
        list-style: none;
    }

    nav ul li {
        font-size: 20px;
        cursor: pointer;
        color: black;
        transition: transform 1s ease-out;
    }

    nav ul li img {
        left: 150px;
        height: 60px;
        width: 60px;
    }

    nav ul li:hover {
        transform: scale(1.50);
    }

    .sidebar {
        position: fixed;
        top: 60px;
        left: 0;
        background: bisque;
        border-bottom-right-radius: 20px;
        box-shadow: 2px 0 20px rgba(0, 0, 0, 0.1);
        width: 200px;
        height: calc(1500px - 60px);
        padding-top: 20px;
        transition: transform 0.5s ease-in-out;
    }

    .sidebar.hidden {
        transform: translateX(-100%);
    }

    .sidebar ul {
        padding: 0 10px;
    }

    .sidebar li {
        margin-bottom: 15px;
        font-size: 18px;
        padding: 10px 20px;
        transition: 0.3s;
        border-radius: 20px;
    }

    .sidebar li:hover {
        background-color: rgba(255, 255, 255, 0.3);
        transform: scale(1.05);
    }

    .sidebar a {
        color: black;
        text-decoration: none;
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .dropdown-btn {
        margin-bottom: 15px;
        font-size: 18px;
        padding: 10px 20px;
        transition: 0.3s;
        border-radius: 20px;
        background: none;
        border: none;
    }

    .dropdown-container {
        display: none;
        background: bisque;
        width: 150px;
        height: 70px;
        font-size: 16px;
        font-style: italic;
        text-align: center;
    }

    .dropdown-container a {
        margin-bottom: 5px;
        margin-left: 20px;
    }

    .main-content {
        margin-left: 200px;
        margin-top: 60px;
        grid-gap: 30px;
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 2s ease forwards;
        animation-delay: 2s;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .main-content.full {
        margin-left: 0;
        width: 100%;
        transition: margin-left 1s ease;

    }

    .grid1 {

        display: grid;
        grid-template-columns: 1.5fr 1fr;
        grid-gap: 30px;
        margin: 20px;
        padding: 10px 20px;

    }

    .nested1 {
        display: flex;
        background-color: white;
        border: 1px solid rgb(230, 132, 14);
        border-radius: 20px;
        box-shadow: 1px 2px 10px rgba(0, 0, 0, 0.1);
        align-items: center;
        gap: 20px;
        height: 150px;
        padding: 10px;
    }

    .image {
        height: 130px;
        width: 130px;
        object-fit: cover;
    }

    .name {
        flex: 1;
        gap: 30px;
    }

    .nested2 {
        background-color: white;
        border: 1px solid rgb(230, 132, 14);
        border-radius: 20px;
        box-shadow: 1px 2px 10px rgba(0, 0, 0, 0.1);
        gap: 30px;
        height: 150px;
        padding: 20px 30px;
    }

    .grid2 {
        display: grid;
        grid-template-columns: 1.5fr 1.5fr 1.5fr;
        grid-gap: 20px;
        padding: 10px 20px;
        margin: 20px;
    }

    .nested3 {
        background-color: white;
        border: 1px solid rgb(230, 132, 14);
        border-radius: 20px;
        box-shadow: 1px 2px 10px rgba(0, 0, 0, 0.1);
        gap: 30px;
        height: 330px;
        padding: 20px 30px;
    }

    .nested3 h3 {
        text-align: center;
        margin-bottom: 15px;
        font-size: 22px;
    }

    .table {
        height: 250px;
        overflow-y: scroll ;
        border-collapse: collapse;
        font-size: 18px;
    }
   
    .table th {
        width: 300px;
        text-align: left;
        margin-bottom: 10px;
        border-bottom: 1px solid black;
        background-color: #eee;
    }

    .table td {
        margin-bottom: 15px;
        background: none;
        border-bottom: none;
    }

    .progress-bar {
        width: 100%;
        background-color: #eee;
        height: 10px;
        border-radius: 5px;
        margin-top: 5px;
    }

    .progress {
        height: 100%;
        background-color: #2ecc71;
        border-radius: 5px;
        transition: width 1s ease-in-out;
    }

    .nested4 {
        background-color: white;
        border: 1px solid rgb(230, 132, 14);
        border-radius: 20px;
        box-shadow: 1px 2px 10px rgba(0, 0, 0, 0.1);
        gap: 30px;
        height: 330px;
        padding: 20px 25px;
            }
    .table1 {
        margin-bottom: 20px;
        width: 100%;
        border-collapse: separate; 
         overflow-y: scroll;  
         height: 250px;    
    }

    .table1 img {
        height: 40px;
        width: 40px;
    }

    .table1 tr,
    td {
        background-color: #eeeeeeda;
        border-bottom: 1px solid black;
        padding: 5px;
    }
    .table1 tr{
        width: 80%;
        
    }
    .nested4 h3 {
        text-align: center;
        margin-bottom: 15px;
        font-size: 22px;
    }
    .nested5 {
        background-color: white;
        border: 1px solid rgb(230, 132, 14);
        border-radius: 20px;
        box-shadow: 1px 2px 10px rgba(0, 0, 0, 0.1);
        gap: 30px;
        height: 330px;
        padding: 20px 30px;
    }
    .work{
         padding-bottom: 20px;
        width: 100%;
       /* border-collapse: separate; */
         overflow-y: scroll;  
         height: 250px;
    }
    .work table{
        border-bottom: 1px solid #ccc;
        padding: 10px;
    }
    
    .nested5 h3{
         text-align: center;
        margin-bottom: 15px;
        font-size: 22px;
    }
</style>

<body>
    <header>
        <nav>
            <div class="logo">
               <img src="images/logo.jpg">
                <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
                <h1>Welcome to PreroGative</h1>
            </div>
            <ul>
                <li><i class="fa-solid fa-school-flag"></i></li>
                <li><i class="fa-solid fa-arrows-turn-to-dots"></i></li>
                <li><i class="fa-solid fa-calendar-days"></i></li>
                <li><i class="fa-solid fa-list-check"></i></li>
                <li><i class="fa-brands fa-whatsapp"></i></li>
                <li class="toggle-theme" onclick="toggleDarkMode()"><i class="fa-solid fa-moon"></i></li>
               
            </ul>
        </nav>
    </header>
    <div class="sidebar" id="sidebar">
        <ul>
            <li><a href=""><i class="fa-solid fa-house"></i> Dashboard</a></li>
            <li><a href=""><i class="fa-regular fa-address-card"></i>My Profile</a></li>
            <li><a href="fee.php"><i class="fa-solid fa-money-check-dollar"></i>Fees</a></li>
            <button class="dropdown-btn"><i class="fa-solid fa-circle-chevron-down"></i>Online class
                </i>
            </button>
            <div class="dropdown-container">
                <a href=""><i class="fa-solid fa-arrow-right"></i>Zoom</a>
                <a href=""><i class="fa-solid fa-arrow-right"></i>Google Meet</a>
            </div>
            <li><a href=""><i class="fa-solid fa-clock"></i>Time Table</a></li>
            <li><a href=""><i class="fa-solid fa-book"></i>Syllabus</a></li>
            <li><a href=""><i class="fa-solid fa-square-check"></i>Apply leave</a></li>
            <li><a href=""><i class="fa-solid fa-braille"></i>Vision Book</a></li>
        </ul>
    </div>
    <div class="main-content" id="main-content">
        <div class="grid1">
            <div class="nested1">
                <img src="images/icon.jpeg" class="image" alt="user">
                <div class="name">
                    <h3>Welcome, <?= $_SESSION['Name'] ?>! Keep Going.</h3><br>
                    <p>Your current attendance is <strong>87.86%</strong> which is above 60.00% of minimum
                        attendance mark.</p>
                </div>
            </div>
            <div class="nested2">
                <h3>Notice Board</h3><br>
                <ul>
                    <li>Student Health Check - 02/07/2025</li>
                    <li>Fees Reminder - 02/01/2025</li>
                    <li>Fees Reminder - 01/30/2025</li>
                </ul>
            </div>
        </div>
        <div class="grid2">
            <div class="nested3">
                <h3>Subject Progress</h3>
                <div class="table">
                    <?php
$conn= new mysqli("localhost","root","","mydb");


$student_Name = $_SESSION['Name'];

$stmt = $conn->prepare("SELECT subject_name, subject_code, progress_percent 
                        FROM subject_progress 
                        WHERE student_Name = ?");
$stmt->bind_param("s", $student_Name);
$stmt->execute();
$result = $stmt->get_result();


echo '<table>
        <tr>
            <th>Subject</th>
            <th>Progress</th>
        </tr>';

while ($row = $result->fetch_assoc()) {
    $subject = $row['subject_name'] . '(' . $row['subject_code'] . ')';
    $progress = $row['progress_percent'];

    echo "<tr>
            <td>$subject</td>
            <td>$progress% 
                <div class='progress-bar'>
                    <div class='progress' style='width: {$progress}%;'></div>
                </div>
            </td>
          </tr>";
}

echo '</table>';
?>

                </div>
            </div>
            <div class="nested4">
                <h3>Upcoming Classes</h3>
                <div class="table1">
                    <table>
                        <tr>
                            <td><img src="images/iicon.png"></td>
                            <td><b>Jason Shartlon(9002)</b>
                                <p>
                                    Hindi(230)</p>
                            </td>
                            <td><b>Room no.122</b>
                                <p>9:50-10:35 AM</p>
                            </td>
                        </tr>
                        <tr>
                            <td><img src="images/iconn.png"></td>
                            <td><b>Shivam </b>
                                <p>
                                    Maths(110)</p>
                            </td>
                            <td><b>Room no.123</b>
                                <p>10:40-11:25 AM</p>
                            </td>
                        </tr>
                        <tr>
                            <td><img src="images/iicon.png"></td>
                            <td><b>Jason</b>
                                <p>
                                    Science(111)</p>
                            </td>
                            <td><b>Room no.124</b>
                                <p>11:30 AM-12:25 PM</p>
                            </td>
                        </tr>
                        <tr>
                            <td><img src="images/iconn.png"></td>
                            <td><b>Shivam Verma</b>
                                <p>
                                    SST(212)</p>
                            </td>
                            <td><b>Room no.125</b>
                                <p>12:30-1:45 PM</p>
                            </td>
                        </tr>
                        <tr>
                            <td><img src="images/iicon.png"></td>
                            <td><b>Shivam Verma</b>
                                <p>
                                    French(231)</p>
                            </td>
                            <td><b>Room no.126</b>
                                <p>1:55-2:45 PM</p>
                            </td>
                        </tr>
                         <tr>
                            <td><img src="images/iicon.png"></td>
                            <td><b>Jason</b>
                                <p>
                                    Science(111)</p>
                            </td>
                            <td><b>Room no.124</b>
                                <p>11:30 AM-12:25 PM</p>
                            </td>
                        </tr>
                        <tr>
                            <td><img src="images/iconn.png"></td>
                            <td><b>Shivam Verma</b>
                                <p>
                                    SST(212)</p>
                            </td>
                            <td><b>Room no.125</b>
                                <p>12:30-1:45 PM</p>
                            </td>
                        </tr>
                         <tr>
                            <td><img src="images/iicon.png"></td>
                            <td><b>Jason</b>
                                <p>
                                    Science(111)</p>
                            </td>
                            <td><b>Room no.124</b>
                                <p>11:30 AM-12:25 PM</p>
                            </td>
                        </tr>
                        <tr>
                            <td><img src="images/iconn.png"></td>
                            <td><b>Shivam Verma</b>
                                <p>
                                    SST(212)</p>
                            </td>
                            <td><b>Room no.125</b>
                                <p>12:30-1:45 PM</p>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="nested5">
                <h3>Homework</h3>
                <div class="work">
                    <table>
                    <tr>
                      <b>English(210)</b>
                       <p><i>Homework Date:</i> 02/21/2025   <i>Submission Date:</i> 02/22/2025  <i>Status</i>   <button style="background-color: rgb(49, 231, 49); width: 70px; height: 20pxs;">   Evaluted</button></p>
                    </tr><hr><br>
                    <tr>
                      <b>Computer(00220)</b>
                       <p><i>Homework Date:</i> 02/21/2025   <i>Submission Date:</i> 02/22/2025  <i>Status</i>   <button style="background-color: rgb(245, 164, 89); width: 70px; height: 20pxs;">  Submitted</button></p>
                    </tr><hr><br>
                   <tr>
                      <b>Drawing(200)</b>
                       <p><i>Homework Date:</i> 02/21/2025   <i>Submission Date:</i> 02/22/2025  <i>Status</i>   <button style="background-color: rgb(250, 109, 203); width: 70px; height: 20pxs;">   Pending</button></p>
                    </tr><hr><br>
                    <tr>
                      <b>French(231)</b>
                       <p><i>Homework Date:</i> 02/21/2025   <i>Submission Date:</i> 02/22/2025  <i>Status</i>   <button style="background-color: rgb(49, 231, 49); width: 70px; height: 20pxs;">   Evaluted</button></p>
                    </tr><hr><br>
                    <tr>
                      <b>Science(112)</b>
                       <p><i>Homework Date:</i> 02/21/2025   <i>Submission Date:</i> 02/22/2025  <i>Status</i>   <button style="background-color: rgb(250, 109, 203);  width: 70px; height: 20pxs;">   Pending</button></p>
                    </tr><hr><br>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
</body>
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        const mainContent = document.getElementById("main-content");
        const toggleBtn = document.querySelector(".toggle-btn");
        sidebar.classList.toggle("hidden");
        mainContent.classList.toggle("full");
        toggleBtn.classList.toggle("active");
    }
    window.addEventListener('scroll', function () {
        const nav = document.querySelector('nav');
        if (window.scrollY > 10) {
            nav.classList.add('scrolled');
        } else {
            nav.classList.remove('scrolled');
        }
    });

    var dropdown = document.getElementsByClassName("dropdown-btn");
    var i;

    for (i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function () {
            this.classList.toggle("active");
            var dropdownContent = this.nextElementSibling;
            if (dropdownContent.style.display === "block") {
                dropdownContent.style.display = "none";
            } else {
                dropdownContent.style.display = "block";
            }
        });
    }

</script>

</html>
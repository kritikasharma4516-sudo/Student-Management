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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <title>Faculty</title>
</head>
<style>
  @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Ruda:wght@400;600;700&display=swap");

  :root {
    --calendar-bg-color: #e3f1f8ff;
    --calendar-font-color: black;
    --weekdays-border-bottom-color: #ac8b8bff;
    --calendar-date-hover-color: #8abbceff;
    --calendar-dummy-color: #e9e0eeff;
    --calendar-current-date-color: #32a2daff;
    --calendar-today-color: linear-gradient(to bottom, #03a9f4, #2196f3);
  }

  * {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-sizing: border-box;
  }

  body {
    background-color: #d0ced198;
    overflow-x: hidden;
  }
 .dark-mode {
    background-color: rgba(24, 18, 18, 0.89);
    color: white;
  }
.dark-mode .chart-section {
  background: rgba(37, 37, 37, 0.89);
  color: white;
}

  .dark-mode nav,
  .dark-mode .sidebar,
{
    background: rgba(37, 37, 37, 0.89);
    color: white;
  }

  .dark-mode nav ul li {
     background: rgba(37, 37, 37, 0.89);
    color: white;
  }
 .dark-mode .sidebar ul li {
   background: rgba(37, 37, 37, 0.89);
    color: white;
  }


 .dark-mode .mainContent,
.dark-mode .today-work,
.dark-mode .event-container,
.dark-mode .calendar_inner {
   background: rgba(37, 37, 37, 0.89);
  color: white;
}

.dark-mode .today-work th,
.dark-mode .today-work td {
  border-color: #999;
}

.dark-mode .event-title,
.dark-mode .event-date {
  color: #ddd;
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
 nav ul li a{
  color:black;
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
    width: 210px;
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

  .sidebar ul h5 {
    padding-left: 10px;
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

  /*Calendar*/
.mainContent {
  display: grid;
  grid-template-columns: 1fr 2fr;
  grid-gap: -10px;
  transition: all 0.5s ease;
}

.mainContent.full-width {
  margin-left: -10%;
}


.sidebar {
  transition: transform 0.5s ease-in-out;
  z-index: 100;
}

.sidebar.hidden {
  transform: translateX(-100%);
}


  .calendar {
  
    width: 350px;
    right: 20px;
    margin-left: 120px;
        
    margin-top:50px;
  }

  .calendar_inner {
    padding: 1rem;
     background-color: white;
    color: black;
    border-radius: 30px;
     box-shadow: 5px 5px 10px rgb(0, 0, 0, 0.1);
  }

  .calendar_headings {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 0;
  }

  .fa-solid.fa-arrow-left,
  .fa-solid.fa-arrow-right {
    cursor: pointer;
    font-size: 1.2rem;
  }

  .current_datetime {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: lightblue;
    padding: 0.7rem;
    margin-bottom: 1rem;
    border-radius: 5px;
  }

  .current_datetime .daytxt {
    background-color: darkblue;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    color: white;
  }

  .days_date ul {
    list-style-type: none;
  }

  .days_date .days,
  .dates {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    text-align: center;
  }

  .days_date .days {
    margin: 1rem 0;
  }

  .days_date .days li {
    border-bottom: 2px solid var(--weekdays-border-bottom-color);
    margin: 0 0.2rem;
  }

  .dates li {
    padding: 0.5rem;
    margin: 0.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border-radius: 5px;
    color: var(--calendar-font-color);
  }

  .days_date .dates li:hover {
    background-color: var(--calendar-date-hover-color);
    color: var(--calendar-bg-color);
  }

  .days_date .dates li.active {
    background: var(--calendar-today-color);
  }

  .days_date .dummy {
    color: var(--calendar-dummy-color);
  }

  .today-work {
    background-color: white;
    color: black;
    border-radius: 30px;
       right: 20px;       
   width:80%;
   height:430px;
   overflow-y:scroll;
   padding:20px;
margin-left:120px;
    border-radius: 5px;
    box-shadow: 5px 5px 10px rgb(0, 0, 0, 0.1);
     margin-top:100px;
  }
 .today-work table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
         margin-bottom: 30px;
    }
    .today-work th, .today-work td {
      padding: 12px;
      border: 1px solid #ccc;
      text-align: center;
    }
  .schedule{
  width:90%;
  margin:30px;
}
  .event-container {
    background-color: white;
    padding: 20px;
    border-radius: 15px;
    margin-left: 250px;
    width: 334px;
    margin-top: 30px;
     margin-bottom: 30px;
    height:400px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  }

  .event-container h2 {
    font-size: 18px;
    margin: 0;
    color: #333;
  }

  .event-container p {
    font-size: 14px;
    color: #888;
    margin-bottom: 20px;
  }

  .event {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 15px;
    border-left: 6px solid;
    padding-left: 10px;
    border-radius: 5px;
    box-shadow: 0 0 12px rgba(112, 112, 112, 0.842);
  }

  .event-icon {
    margin-top: 14px;
    font-size: 16px;
  }

  .event-content {
    flex: 1;
  }

  .event-title {
    font-weight: bold;
    font-size: 14px;
    color: #333;
  }

  .event-date {
    font-size: 13px;
    color: #666;
  }

  /* Custom color codes for events */
  .red {
    border-color: #e74c3c;
    color: #e74c3c;
    box-shadow: 0 0 5px rgba(105, 104, 104, 0.774);
  }

  .orange {
    border-color: #f39c12;
    color: #f39c12;
  }

  .yellow {
    border-color: #f1c40f;
    color: #f1c40f;
  }

  .green {
    border-color: #2ecc71;
    color: #2ecc71;
  }
  .pink{
    border-color: #e74bdfff;
    color:#e74bdfff;
  }
.chart-section {
  background-color: white;
  color: black;
  border-radius: 30px;
  box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.1);
  padding: 20px;
  margin-left: 120px;
  margin-top: 30px;
  margin-bottom: 50px;
  width: 80%;
  height: 430px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

</style>
<body>
  <header>
    <nav>
      <div class="logo">
        <img src="images/logo.jpg">
        <button class="toggle-btn" onclick="togglesidebar()">☰</button>
        <h3>Hello,<?= $_SESSION['Name'] ?></h3>
     

      </div>
      <ul>
    
        <li><a href="https://www.google.com/url?sa=i&url=https%3A%2F%2Fwww.whatsapp.com%2F&psig=AOvVaw2pT9Oho0QLrH-BV_lyu4Sr&ust=1753516883265000&source=images&cd=vfe&opi=89978449&ved=0CAQQn5wMahcKEwi4oMnIxdeOAxUAAAAAHQAAAAAQBA"><i class="fa-brands fa-whatsapp"></i></a></li>
        <li class="toggle-theme" onclick="toggleDarkMode()"><i class="fa-solid fa-moon"></i></li>
        <li><a href="logout.php"><i class="fa-solid fa-power-off"></i></a></li>
   
      </ul>
    </nav>
  </header>
  <div class="sidebar" id=sidebar>
    <ul>
      <li><a href="faculty.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>
      <li><a href="courses.html"><i class="fa-solid fa-book-open"></i> Courses</a></li>
            <li><a href="attendance.php"><i class="fa-solid fa-user"></i> Student Attendance</a></li>
      <li><a href="feepay.php"><i class="fa-solid fa-graduation-cap"></i> Fee Pay</a></li>
      <li><a href="teacherattendance.php"><i class="fa-solid fa-check-double"></i> Attendance</a></li>
      
    </ul>
  </div>
  <div class="mainContent" id="mainContent">
  <div class="calendar">
    <div class="calendar dark">
      <div class="calendar_inner">
        <div class="calendar_controls">
          <div class="calendar_headings">
            <i class="fa-solid fa-arrow-left" id="prev"></i>
            <h2 class="months_year"></h2>
            <i class="fa-solid fa-arrow-right" id="next"></i>
          </div>
          <div class="current_datetime">
            <p class="daytxt">Today</p>
            <p class="datetxt">Tue, 10, Oct 2023</p>
          </div>
          <div class="days_date">
            <ul class="days">
              <li>Sun</li>
              <li>Mon</li>
              <li>Tue</li>
              <li>Wed</li>
              <li>Thu</li>
              <li>Fri</li>
              <li>Sat</li>
            </ul>
            <ul class="dates">
              <!-- <li>1</li>
              <li>2</li>
              <li>3</li>
              <li>4</li>
              <li class="active">5</li>
              <li>6</li>
              <li>7</li>
              <li>8</li>
              <li>9</li>
              <li>10</li>
              <li>11</li>
              <li>12</li>
              <li>13</li>
              <li>14</li>
              <li>15</li>
              <li>17</li>
              <li>18</li>
              <li>19</li>
              <li>20</li>
              <li>21</li>
              <li>22</li>
              <li>23</li>
              <li>24</li>
              <li>25</li>
              <li class="dummy">26</li>
              <li class="dummy">27</li>
              <li class="dummy">28</li>
              <li class="dummy">29</li>
              <li class="dummy">30</li> -->
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="today-work">
    <h3 style="text-align: center; font-size: 20px; margin:10px">   Timetable </h3>
    <div class="schedule">
      <?php    
        // Check if 'Name' is set in the session
if (isset($_SESSION['Name']) && !empty($_SESSION['Name'])) {
    $teach_name = $_SESSION['Name']; 
    $_SESSION['Role']='faculty';
} 
else {  
    echo "Teacher name is not set in session.";
    exit; 
}
$conn = new mysqli("localhost", "root", "", "mydb");
$teach_name=$_SESSION ['Name'];
$sql = "SELECT * FROM timetable where teacher_name='$teach_name'";
$result = $conn->query($sql);
echo "<table border='1' cellpading:20px>
<tr>
<th>Day</th>
<th>Period 1</th>
<th>Period 2</th>
<th>Period 3</th>
<th>Period 4</th>
<th>Period 5</th>
</tr>";
while ($row = $result->fetch_assoc()) 
 {
    echo "<tr>
        <td>{$row['day']}</td>
        <td>{$row['period1']}</td>
        <td>{$row['period2']}</td>
        <td>{$row['period3']}</td>
        <td>{$row['period4']}</td>
        <td>{$row['period5']}</td>
    </tr>";
}

echo "</table>";
?>
    </div>
  </div>
 <?php

$conn = new mysqli("localhost", "root", "", "mydb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM events ORDER BY event_date ASC";
$result = $conn->query($sql);
?>

<div class="event-container">
    <h2>Upcoming Events</h2>
    <p>1st Aug  - 10th Aug </p>

    <?php while($row = $result->fetch_assoc()): ?>
        <?php
            $date = date_create($row['event_date']);
            $formatted_date = date_format($date, 'jS \o\f F - l'); 
            $start_time = date('H:i', strtotime($row['start_time']));
            $end_time = date('H:i', strtotime($row['end_time']));
        ?>
        <div class="event <?= htmlspecialchars($row['color']) ?>">
            <i class="<?= htmlspecialchars($row['icon_class']) ?> event-icon"></i>
            <div class="event-content">
                <div class="event-title"><?= htmlspecialchars($row['title']) ?></div>
                <div class="event-date">
                    <?= $formatted_date ?><br>
                    <?= $start_time ?> - <?= $end_time ?>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php $conn->close(); ?>

<div class="chart-section">
  <h3 style="text-align:center; font-size: 20px;">Student Distribution by Course</h3>
  <canvas id="courseChart" style="max-width: 100%; max-height: 320px;"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php
$conn = new mysqli("localhost", "root", "", "mydb");
$courseData = [];

$sql = "SELECT Courses, COUNT(*) as total FROM student GROUP BY Courses";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $courseData[$row['Courses']] = $row['total'];
}
$conn->close();
?>
<script>
  const courseLabels = <?= json_encode(array_keys($courseData)); ?>;
  const courseCounts = <?= json_encode(array_values($courseData)); ?>;

  const ctx = document.getElementById('courseChart').getContext('2d');

  new Chart(ctx, {
    type: 'pie',
    data: {
      labels: courseLabels,
      datasets: [{
        label: 'Students per Course',
        data: courseCounts,
        backgroundColor: [
          '#03a9f4',
          '#ff9800',
          '#8bc34a',
          '#e91e63',
          '#9c27b0',
        ],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            color: '#333',
            font: { size: 14 }
          }
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              const label = context.label || '';
              const value = context.raw;
              return `${label}: ${value} students`;
            }
          }
        }
      }
    }
  });
</script>

</div>
</body>
<script>
   function togglesidebar() {
  const sidebar = document.getElementById("sidebar");
  const mainContent = document.getElementById("mainContent");

  sidebar.classList.toggle("hidden");
  mainContent.classList.toggle("full-width");
}

  function toggleDarkMode() {
    document.body.classList.toggle("dark-mode");
  }
  const datetxtEl = document.querySelector(".datetxt");
  const datesEl = document.querySelector(".dates");
  const btnEl = document.querySelectorAll(".calendar_headings .fa-solid");
  const monthYearEl = document.querySelector(".months_year");
  let dmObj = {
    days: [
      "Sunday",
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday",
      "Saturday",
    ],
    months: [
      "January",
      "February",
      "March",
      "April",
      "May",
      "June",
      "July",
      "August",
      "September",
      "October",
      "November",
      "December",
    ],
  };
  // date object
  let dateObj = new Date();
  let dayName = dmObj.days[dateObj.getDay()]; // day
  let month = dateObj.getMonth(); // month
  let year = dateObj.getFullYear(); // year
  let date = dateObj.getDate(); // dates;
  // today date
  datetxtEl.innerHTML = `${dayName},${date}, ${dmObj.months[month]}, ${year}`;
  const displayCalendar = () => {
    let firtDayOfMonth = new Date(year, month, 1).getDay(); // first day of the month
    let lastDateofMonth = new Date(year, month + 1, 0).getDate(); // last date of the month
    let lastDayofMonth = new Date(year, month, lastDateofMonth).getDay(); // last day of month
    let lastDateofLastMonth = new Date(year, month, 0).getDate(); // last date of previous month
    let days = "";
    // previous month last days
    for (let i = firtDayOfMonth; i > 0; i--) {
      days += `<li class="dummy">${lastDateofLastMonth - i + 1}</li>`;
    }
    for (let i = 1; i <= lastDateofMonth; i++) {
      let checkToday =
        i === dateObj.getDate() &&
          month === new Date().getMonth() &&
          year === new Date().getFullYear()
          ? "active"
          : "";
      days += `<li class="${checkToday}">${i}</li>`;
    }
    //next month first days
    for (let i = lastDayofMonth; i < 6; i++) {
      days += `<li class="dummy">${i - lastDayofMonth + 1}</li>`;
    }
    // display all days inside the HTML file
    datesEl.innerHTML = days;
    // display current month & year
    monthYearEl.innerHTML = `${dmObj.months[month]}, ${year}`;
  };
  displayCalendar();
  // previous and next month
  btnEl.forEach((btns) => {
    btns.addEventListener("click", () => {
      month = btns.id === "prev" ? month - 1 : month + 1;
      if (month < 0 || month > 11) {
        date = new Date(year, month, new Date().getDate());
        year = date.getFullYear();
        month = date.getMonth();
      } else {
        date = new Date();
      }
      displayCalendar();
    });
  });
</script>

</html>
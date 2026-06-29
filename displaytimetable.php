<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Display Time Table</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #d1c4e9, #b2ebf2);
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding: 40px 20px;
      min-height: 100vh;
    }

    .container {
      background-color: #ffffff;
      padding: 30px 40px;
      border-radius: 20px;
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 1000px;
      animation: fadeIn 0.8s ease-in-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .heading {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 25px;
    }

    .heading h3 {
      font-size: 26px;
      color: #4a148c;
    }

    select {
      padding: 10px 14px;
      border-radius: 8px;
      border: 1px solid #bbb;
      font-size: 16px;
      margin-left: 10px;
      background-color: #f9f9f9;
    }

    button {
      background: #7b1fa2;
      color: white;
      border: none;
      padding: 10px 18px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    button:hover {
      background: #4a148c;
    }

    .add {
      float: right;
      margin-top: 15px;
      background: #009688;
    }

    .add:hover {
      background: #00695c;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      overflow-x: auto;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }

    th {
      background-color: #ede7f6;
      color: #4a148c;
      font-size: 18px;
    }

    td {
      font-size: 16px;
      background-color: #fefefe;
      transition: background 0.2s;
    }

    tr:hover td {
      background-color: #f1f8e9;
    }

    .no-record {
      text-align: center;
      color: #999;
      font-style: italic;
    }

    @media (max-width: 768px) {
      .heading {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }

      table {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <form method="POST">
      <div class="heading">
        <h3> Time Table Viewer</h3>
        <div>
          <label for="daySelect">Day:</label>
          <select name="day" id="daySelect" required>
            <option value="">-- Select Day --</option>
            <option value="monday">Monday</option>
            <option value="tuesday">Tuesday</option>
            <option value="wednesday">Wednesday</option>
            <option value="thursday">Thursday</option>
            <option value="friday">Friday</option>
            <option value="saturday">Saturday</option>
          </select>
          <button type="submit" name="filter">Show Timetable</button>
        </div>
      </div>
    </form>

    <table>
      <thead>
        <tr>
          <th>Teacher Name</th>
          <th>Day</th>
          <th>Period 1</th>
          <th>Period 2</th>
          <th>Period 3</th>
          <th>Period 4</th>
          <th>Period 5</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $conn = new mysqli("localhost", "root", "", "mydb");

        if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
        }

        if (isset($_POST['filter'])) {
          $selected_day = $_POST['day'];
          $query = "SELECT * FROM timetable WHERE day = '$selected_day'";
          $result = mysqli_query($conn, $query);

          if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>
                      <td>{$row['teacher_name']}</td>
                      <td>{$row['day']}</td>
                      <td>{$row['period1']}</td>
                      <td>{$row['period2']}</td>
                      <td>{$row['period3']}</td>
                      <td>{$row['period4']}</td>
                      <td>{$row['period5']}</td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='7' class='no-record'>No records found for $selected_day.</td></tr>";
          }
        }
        ?>
      </tbody>
    </table>

    <button class="add" onclick="window.location.href = 'timetable.php';">
      Add Timetable
    </button>
  </div>
</body>
</html>

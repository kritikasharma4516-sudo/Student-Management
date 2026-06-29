<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fee Portal</title>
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
        <h3>Fees Portal</h3>
        <div>
          <label for="course">Course:</label>
          <select name="course" id="course" required>
            <option value="">-- Select course --</option>
            <option value="MBA">MBA</option>
            <option value="MCA">MCA</option>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="B.tech">B.tech</option>
          </select>
          <button type="submit" name="filter">Show Students</button>
        </div>
      </div>
    </form>

    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Course</th>
          <th>Amount</th>
          <th>AdditionalCharges</th>
          <th>Status</th>
          <th>Due Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $conn = new mysqli("localhost", "root", "", "mydb");

        if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
        }

        if (isset($_POST['filter'])) {
          $selected_course = $_POST['course'];
          $query = "SELECT * FROM fee WHERE course = '$selected_course'";
          $result = mysqli_query($conn, $query);

          if (!$result) {
            die("Query Failed: " . mysqli_error($conn));
          }

          if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
              ?>
              <tr>
                <td><?php echo $row['Name']; ?></td>
                <td><?php echo $row['Course']; ?></td>
                <td><?php echo $row['Paidfee']; ?></td>
                <td><?php echo $row['AdditionalCharges']; ?></td>
                <td><?php echo $row['STATUS']; ?></td>
                <td><?php echo $row['Expirydate']; ?></td>
                <td>
                  <form method="POST" action="paid.php">
                    <input type="hidden" name="Name" value="<?php echo $row['Name']; ?>">
                    <button type="submit" name="paid" class="paid">Paid</button>
                  </form>
                </td>
              </tr>
              <?php
            }
          } else {
            echo "<tr><td colspan='7' class='no-record'>No records found for $selected_course.</td></tr>";
          }
        }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>

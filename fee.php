
 <?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Fee Payment Portal</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", sans-serif;
    }

    body, html {
      height: 100%;
      width: 100%;
      overflow: hidden;     
      background: linear-gradient(90deg, #28225fff, #8b85c9ff, #6b6b97ff);
    }

    .container {
      display: flex;
      height: 100vh;
      width: 100vw;
    }

  
    .right {
      flex: 1;
      background: Transparent;
      backdrop-filter: blur(15px);
      padding: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      animation: slideIn 1s ease forwards;
    }

    @keyframes slideIn {
      from { transform: translateX(100%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }

    .form-box {
      width: 100%;
      max-width: 500px;
      color: #fff;
    }

    .form-box h2 {
      text-align: center;
      margin-bottom: 20px;
      font-size: 2rem;
      color: cyan;
    }

    .form-group {
      position: relative;
      margin-bottom: 1.8rem;
    }

    .form-group input,
    .form-group select {
      width: 100%;
      padding: 14px 12px;
      border: none;
      border-radius: 8px;
      background: rgba(255, 255, 255, 0.77);
      color: black;
      font-size: 1rem;
    }

    .form-group label {
      position: absolute;
      top: 14px;
      left: 12px;
      color: #aaa;
      pointer-events: none;
      transition: 0.3s ease;
      background-color: transparent;
    }

    .form-group input:focus + label,
    .form-group input:not(:placeholder-shown) + label
   {
      top: -12px;
      font-size: 0.75rem;
      color: cyan;
      background: #24243e;
      padding: 0 4px;
    }

    input:focus, select:focus {
      outline: none;
      box-shadow: 0 0 0 2px cyan;
    }

    button {
      width: 100%;
      padding: 14px;
      background: cyan;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      font-size: 1.1rem;
      color: #24243e;
      cursor: pointer;
      margin:10px;
      transition: 0.3s ease;
    }

    button:hover {
      background: #00eaff;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
      }

      .left, .right {
        flex: unset;
        height: 50vh;
      }

      .left h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>


  <div class="container">
   

    <div class="right">
      <form class="form-box"  method="POST" action="fee_pay.php">
      

        <div class="form-group">
        <input type="text" value="<?= $_SESSION['Name'] ?>">
    
        </div>

        <div class="form-group">
          <select id="courseSelect" required name= "courses">
            <option value="" >--select course--</option>
            <option value="MCA">MCA</option>
            <option value="MBA">MBA</option>
            <option value="BCA">BCA</option>
            <option value="BBA">BBA</option>
            <option value="B.tech">B.tech</option>
          </select>
          
        </div>

        <div class="form-group">
          <input type="text" id="fee" readonly placeholder=" Total Fee"  name="totalfee"/>
         
        </div>

        <div class="form-group">
          <input type="number" id="paidInput" required placeholder="Amount Paid " name="paid"/>
          
        </div>

        <div class="form-group">
          <input type="text" id="remainingInput" readonly placeholder="Remaining Amount " name="remaining"/>
          
        </div>

        <div class="form-group">
          <input type="text" placeholder="Additional Charges " name="charges" />
         
        </div>

        <div class="form-group">
          <input type="date" id="expiry-date" required min="2025-07-31" placeholder=" "  name="expiry-date"/>
          <label>Expiry Date</label>
        </div>

        <button type="submit">Send to Faculty</button>
         <button class="back" type="button" onclick="window.location.href ='student.php';">Back</button>
      </form>
    </div>
  </div>

  <script>
    const courseFees = {
      "MBA": 20000,
      "MCA": 18000,
      "BCA": 15000,
      "BBA": 14000,
      "B.tech": 22000
    };

    const courseSelect = document.getElementById("courseSelect");
    const feeInput = document.getElementById("fee");
    const paidInput = document.getElementById("paidInput");
    const remainingInput = document.getElementById("remainingInput");

    function updateRemaining() {
      const totalFee = parseInt(feeInput.value) || 0;
      const paid = parseInt(paidInput.value) || 0;
      const remaining = totalFee - paid;
      remainingInput.value = remaining >= 0 ? remaining : 0;
    }

    courseSelect.addEventListener("change", () => {
      const selected = courseSelect.value;
      if (courseFees[selected]) {
        feeInput.value = courseFees[selected];
        updateRemaining();
      }
    });

    paidInput.addEventListener("input", updateRemaining);
  </script>
</body>
</html>

 <?php
    $conn= new mysqli("localhost","root","","mydb");
    $student_name = "";
$student = $conn->query("SELECT Name FROM student");
while ($row = $student->fetch_assoc()) {
    $students = $row['Name'];
    
 $student_name .= "<option value='$students' >$students</option>";
}
    ?>
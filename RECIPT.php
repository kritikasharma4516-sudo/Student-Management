<!-- receipt.php -->
<?php
// Get data from POST request
$name = $_POST['Name'] ?? '';
$course = $_POST['Course'] ?? '';
$total_fee = $_POST['Totalfee'] ?? '';

?>

<!DOCTYPE html>
<html>
<head>
  <title>Receipt</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      background: lightgrey;
      display:flex;
      justify-content:center;
      align-items:center;
    }
    .receipt-box {
      border: 1px solid #ccc;
      background:white;
      padding: 30px;
      width: 400px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .receipt-box h2 {
      text-align: center;
      margin-bottom: 20px;
    }
    .receipt-box p {
      margin: 10px 0;
    }
  </style>
</head>
<body>

<div class="receipt-box">
  <h2>Payment Receipt</h2>
  <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
  <p><strong>Course:</strong> <?php echo htmlspecialchars($course); ?></p>
  <p><strong>Total Fee:</strong> ₹<?php echo htmlspecialchars($total_fee); ?></p>
  <hr>
  <p><strong>Date:</strong> <?php echo date('d M Y'); ?></p>
</div>

</body>
</html>

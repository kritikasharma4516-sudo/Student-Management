<?php
$conn = new mysqli("localhost", "root", "", "mydb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['paid']) && isset($_POST['Name'])) {
    $Name = $_POST['Name'];

    $update_query = "UPDATE fee SET STATUS = 'Paid' WHERE Name  = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("i", $Name );
    $stmt->execute();

$select_query = "SELECT fee.* 
                 FROM fee 
                 JOIN student ON fee.Name = student.Name
                 WHERE student.Name = ?";

$stmt = $conn->prepare($select_query);

if (!$stmt) {
    die("Select prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $Name);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Now UPDATE student table using the fetched fee info
    $update_query = "UPDATE student 
                     SET Totalfee = ?, Paidfee = ?, AdditionalCharges = ?, Feestatus = ? 
                     WHERE Name = ?";

    $update_stmt = $conn->prepare($update_query);

    if (!$update_stmt) {
        die("Update prepare failed: " . $conn->error);
    }

    $update_stmt->bind_param("dddss",
        $row['Totalfee'],          
        $row['Paidfee'],             
        $row['AdditionalCharges'],   
        $row['STATUS'],           
        $row['Name'],
                    
    );

    $update_stmt->execute();

   

    $update_stmt->close();
}

$stmt->close();
}
?>
   <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee Receipt</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(95deg, #f2f5fcff, #cfdef3);
            margin: 0;
            padding: 40px;
        }

        .receipt {
            background-color: #ffffff;
            max-width: 700px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }

        .logo img {
            height: 80px;
        }

        .logo h2 {
            flex-grow: 1;
            text-align: right;
            font-size: 28px;
            color: #333;
        }

        .line {
            margin: 15px 0;
            font-size: 18px;
            color: #555;
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #eee;
        }

        .line:last-child {
            border-bottom: none;
        }

        .label {
            font-weight: bold;
            color: #222;
        }

        .status {
            font-weight: bold;
            color: green;
        }

        .print-btn {
            text-align: center;
            margin-top: 30px;
        }

        button {
            background: #007bff;
            color: #fff;
            padding: 12px 30px;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2);
            transition: background 0.3s ease;
        }

        button:hover {
            background: #0056b3;
        }

        @media print {
            button {
                display: none;
            }

            body {
                background: white;
                margin: 0;
            }

            .receipt {
                box-shadow: none;
                margin: 0;
                padding: 20px;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

<div class="receipt">
    <div class="logo">
        <img src="images/logo.jpg" alt="Logo">
        <h2>Fee Payment Receipt</h2>
    </div>
<?php 
    $paid = (float)$row['Paidfee'];
    $additional = (float)$row['AdditionalCharges'];
    $total = $paid + $additional;
?>

<div class="line"><span class="label">Student Name:</span> <span><?php echo htmlspecialchars($row['Name']); ?></span></div>
<div class="line"><span class="label">Total Fee:</span> <span>₹<?php echo number_format($total, 2); ?></span></div>
<div class="line"><span class="label">Paid Fee:</span> <span>₹<?php echo number_format($paid, 2); ?></span></div>
<div class="line"><span class="label">Additional Charges:</span> <span>₹<?php echo number_format($additional, 2); ?></span></div>
<div class="line"><span class="label">Status:</span> <span class="status"><?php echo htmlspecialchars($row['STATUS']); ?></span></div>


    <div class="print-btn">
        <button onclick="window.print()">🖨️ Print Receipt</button>
    </div>
</div>

</body>
</html>

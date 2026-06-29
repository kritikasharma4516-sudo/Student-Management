<?php
$conn =new mysqli("localhost","root","","mydb");
session_start();
 $Name=$_SESSION['Name'];

 $Course=$_POST['courses'];
 $Total=$_POST['totalfee'];
 $Paid=$_POST['paid'];
 $Remain=$_POST['remaining'];
 $Charges=$_POST['charges'];
$Expiry=$_POST['expiry-date'];
  
$insert="INSERT INTO fee (Name,Course,Totalfee,Paidfee,Remaining,Expirydate,AdditionalCharges) 
values('$Name','$Course','$Total','$Paid','$Remain','$Expiry','$Charges')";
  $insert_run= mysqli_query($conn, $insert);
 
  if($insert_run){
    echo "<div style='padding: 10px; background-color: #e6ffe6; color: #006600; border: 1px solid #00cc00; border-radius: 5px; margin-bottom: 10px; text-align:center'>Challan generated</div>";
  }
  else{
   echo"Error: " . $insert . "<br>" . mysqli_error($conn);
  }
  ?>
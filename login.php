  <?php
   
session_start(); ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/regular.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <a href="#">Home</a>
            <a href="courses.html">Course</a>
            <a href="#">Demo</a>
            <a href="#">About</a>
        </nav>
        <form class="search"> 
            <input type="text" placeholder="Search...">
            <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </header>
    <div class="page-center">
        <div class="container">
            <div class="left">
                <img src="images/logo.jpg">
                <h1>Welcome to PreroGative</h1>
                <p>An ISO Certified & Govt approved Insitute.</p>
                <span>Best Leading Insitute For Python,Graphic Designing ,Web Designing And Many More.</span>
            </div>
            <div class="right">
                <div class="tabs">
                    <button class="tab-btn active" onclick="showForm('login')">Login</button>
                    <button class="tab-btn" onclick="showForm('register')">Register</button>
                </div>

                <div id="login" class="form active">
                    <form action="connect.php" method="post" onsubmit="data()">
                       <input type="text" placeholder="Name" name="Name" id="f3"><i class="fa-solid fa-user" required></i>
                        <input type="email" placeholder="Email" name="Email" id="f1" required><i
                            class="fa-solid fa-envelope"></i><br>
                       

  <input required name="Password" type="password" id="f2"
         class="form-control" placeholder="Password" >

  <i class="fa fa-eye" aria-hidden="true" id="showHidePassword"
     style="cursor: pointer;"></i>


                                              <button type="submit">Login</button>
                    </form>
                </div>
                <div id="register" class="form">                    
                        <form action="connection.php" method="post"  onsubmit=" accept()">
                         <input type="text" placeholder="Name"  name="Name"id="g1" />                   
                          <input type="email" placeholder="Email"  name="Email"id="g2"/>                   
                          <input type="tel" placeholder="PhoneNumber" name="PhoneNumber" id="g3"/>
                          <input type="date" placeholder="DOB"  name="dob" id="g4">
                        <select  id="g5" name="Courses">                             
                            <option value="" diasabled selected>select course</option>
                            <option value="MCA">MCA</option>
                            <option value="MBA">MBA</option>
                            <option value="BCA">BCA</option>
                            <option value="BBA">BBA</option>
                            <option value="B.TECH">B.tech</option>
                        </select>
                        <select  id="g6" name="sem">                             
                            <option value="" disabled selected>Choose semester</option>
                            <option value="1">1st</option>
                            <option value="2">2nd</option>
                            <option value="3">3rd</option>
                            <option value="4">4th</option>
                            <option value="5">5th</option>
                            <option value="6">6th</option>
                             <option value="6">7th</option>
                              <option value="6">8th</option>
                        </select>                  
                    <button type="submit">Register</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
  

</body>
<script>
    function showForm(formId) {
    document.querySelectorAll('.form').forEach(f => f.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(t => t.classList.remove('active'));
    document.getElementById(formId).classList.add('active');
    event.target.classList.add('active');
}
 function data() {
    var a = document.getElementById("f3").value;
    var b = document.getElementById("f1").value;
    var c = document.getElementById("f2").value;
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (a == "" || b == "" || c == "") {
        alert("Please enter all values");
        return false;
    }
    else if (!emailPattern.test(b)) {
        alert("Invalid email address");
        return false;
    }
       else {
        return true;
    }
}
function accept() {
    var z = document.getElementById("g1").value;
    var y = document.getElementById("g2").value;
    var x = document.getElementById("g3").value;
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var w = document.getElementById("g4").value;
    var v = document.getElementById("g5").value;
    var u = document.getElementById("g6").value;
    var today = new Date();
    var dob = new Date(w);
    if (z == "" || y == "" || x == "" || w == "" ) {
        alert("Please enter all values");
        return false;
    }
    else if (!emailPattern.test(y)) {
        alert("Invalid email address");
        return false;
    }
    else if (x.length !== 10) {
        alert("Number must be exactly 10 digits");
        return false;
    }
    else if (isNaN(x)) {
        alert("Only numbers are allowed in phone number");
        return false;
    }
    else if (dob > today) {
        alert("Date cannot be in future");
        return false;
    }
    else if (v === "") {
        alert("Please select a course");
        return false;
    } else if (u === "") {
        alert("Please select a semester");
        return false;
    }

    else {
        return true;
    }

}
    const showHidePass = document.getElementById('showHidePassword');
    const userPassword = document.getElementById('f2');

    showHidePass.addEventListener('click', function () {
        const type = userPassword.getAttribute('type') === 'password' ? 'text' : 'password';
        userPassword.setAttribute('type', type);

        // Toggle icon classes
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

   </script>

</html>
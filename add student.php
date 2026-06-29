<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Creative Registration</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background: url('images/background.jpg') no-repeat center center/cover;
            color: #fff;
        }

        .left-panel {
            width: 40%;
            background: transparent;
            position: relative;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.233);
        }

        .left-panel-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
        }

        .left-panel-content h1 {
            font-size: 36px;
            color: #fff;
        }

        .left-panel-content p {
            font-size: 18px;
            margin-top: 10px;
            color: #ccc;
        }
.left-panel-content img{
    height:100px;
    width:300px;
    margin-bottom:20px;
}
        .right-panel {
            width: 90%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: transparent;
        }

        .form-container {
            background: #2c2c3e;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(90, 132, 255, 0.2);
            width: 100%;
            max-width: 500px;
            animation: fadeUp 0.8s ease-out;
        }

        @keyframes fadeUp {
            from {
                transform: translateY(40px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #a62ed6;
        }

        select,
        input {
            width: 100%;
            padding: 12px 16px;
            margin: 10px 0;
            border-radius: 10px;
            border: none;
            background: #3a3a4f;
            color: #fff;
            font-size: 16px;
            transition: 0.3s;
        }

        input:focus,
        select:focus {
            outline: none;
            box-shadow: 0 0 8px #5a84ff;
            background: #47476b;
        }

        .hidden {
            display: none;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 15px;
            border: none;
            background: #a270b6;
            color: white;
            font-size: 18px;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #a62ed6;
        }
    </style>
</head>

<body>

    <div class="left-panel">
        <div class="left-panel-content">
            <img src=images/logo.jpg>
            <h1>PreroGative</h1>
            <p>Group of Computer Institute</p>
        </div>
    </div>

    <div class="right-panel">
        <div class="form-container">
            <h2>ADD MEMBERS</h2>
            <form action="add members.php" method="post">
                <select id="roleSelect" name="role" onchange="showRoleFields()" required>
                    <option value="" disabled selected>Select Role</option>
                    <option value="student">Student</option>
                    <option value="faculty">Faculty</option>
                    <option value="admin">Admin</option>
                </select>
                <!-- Student Fields -->
                <div id="studentFields" class="hidden" >
                    <input type="text" placeholder="Name" name="s_Name" />
                    <input type="email" placeholder="Email" name="s_Email" />
                    <input type="tel" placeholder="Phone Number" name="s_PhoneNumber" />
                    <input type="date" name="DOB" />
                     <select   name="Courses">                             
                            <option value="" diasabled selected>select course</option>
                            <option value="MCA">MCA</option>
                            <option value="MBA">MBA</option>
                            <option value="BCA">BCA</option>
                            <option value="BBA">BBA</option>
                            <option value="B.TECH">B.tech</option>
                        </select>
                    <select name="Semester">
                        <option value="">Choose Semester</option>
                        <option>1st</option>
                        <option>2nd</option>
                        <option>3rd</option>
                        <option>4th</option>
                        <option>5th</option>
                        <option>6th</option>
                        <option>7th</option>
                        <option>8th</option>
                    </select>
                </div>

                <!-- Faculty Fields -->
                <div id="facultyFields" class="hidden">
                    <input type="text" placeholder="Employee ID" name="f_id">
                    <input type="text" placeholder="Name" name="f_Name" />
                    <input type="email" placeholder="Email" name="f_Email" />
                    <input type="tel" placeholder="Phone Number" name="f_PhoneNumber" />
                    <select name="department">
                        <option disabled selected>Department</option>
                        <option>Science</option>
                        <option>Finance</option>
                        <option>Hindi</option>
                        <option>English</option>
                        <option>Maths</option>
                    </select>
                    <input type="password" placeholder="Password" name="f_password" />
                </div>

                <!-- Admin Fields -->
                <div id="adminFields" class="hidden">
                    <input type="text" placeholder="Name" name="a_Name" />
                    <input type="email" placeholder="Email" name="a_Email" />
                    <input type="tel" placeholder="Phone Number" name="a_PhoneNumber" />
                    <input type="password" placeholder="Password" name="a_password" />
                </div>

                <button type="submit">Register</button>
                 <button class="back" type="button" onclick="window.location.href ='admin.php';">Back</button>
            </form>
        </div>
    </div>

    <script>
        function showRoleFields() {
            const role = document.getElementById("roleSelect").value;
            document.getElementById("studentFields").classList.add("hidden");
            document.getElementById("facultyFields").classList.add("hidden");
            document.getElementById("adminFields").classList.add("hidden");

            if (role === "student") {
                document.getElementById("studentFields").classList.remove("hidden");
            } else if (role === "faculty") {
                document.getElementById("facultyFields").classList.remove("hidden");
            } else if (role === "admin") {
                document.getElementById("adminFields").classList.remove("hidden");
            }
        }
    </script>
</body>

</html>
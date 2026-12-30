<?php
    include('db.php'); // Include database connection file

    session_start(); // Start session

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $Full_Name = $_POST['Full_Name'];
        $Username = $_POST['Username'];
        $Password = $_POST['Password'];
        $Confirm_Password = $_POST['Confirm_Password'];
        $Email_Address = $_POST['Email_Address'];
        $Phone_Number = $_POST['Phone_Number'];
        $Birth_Date = $_POST['Birth_Date'];
        $Gender = $_POST['gender'];
        $Address = $_POST['Address'];

        if (!empty($Email_Address) && !empty($Confirm_Password) && !is_numeric($Email_Address)) {
            // Use prepared statements to prevent SQL injection
            $query = "INSERT INTO form (Full_Name, Username, Password, Confirm_Password, Email_Address, Phone_Number, Birth_Date, gender, Address) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = mysqli_prepare($con, $query);
            mysqli_stmt_bind_param($stmt, "sssssssss", $Full_Name, $Username, $Password, $Confirm_Password, $Email_Address, $Phone_Number, $Birth_Date, $Gender, $Address);
            mysqli_stmt_execute($stmt);

            echo "<script type='text/javascript'> alert('Successfully Registered')</script>";
        } else {
            echo "<script type='text/javascript'> alert('Please Enter Valid Information')</script>";
        }
    }
?>






<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="Register.css" />
    <link rel="html" href="login.html"/>
  </head>
  <body>
    <section class="container">
      <header>Register</header>
      <form method="POST" class="form">
        <div class="input-box">
          <label>Full Name</label>
          <input type="text" name="Full_Name" placeholder="Enter Full Name" required />
        </div>
        <div class="input-box">
          <label>Username</label>
          <input type="text" name="Username" placeholder="Enter Username" required />
        </div>
        <div class="input-box">
          <label>Password</label>
          <input type="password" name="Password" placeholder="Create Password" required />
        </div>
        <div class="input-box">
          <label>Confirm Password</label>
          <input type="password" name="Confirm_Password" placeholder="Confirm Password" required />
        </div>
        <div class="input-box">
          <label>Email Address</label>
          <input type="text" name="Email_Address" placeholder="Enter Email Address" required />
        </div>
        <div class="column">
          <div class="input-box">
            <label>Phone Number</label>
            <input type="number" name="Phone_Number" placeholder="Enter Phone Number"  required />
          </div>
          <div class="input-box">
            <label>Birth Date</label>
            <input type="Date" name="Birth_Date" placeholder="Enter Birth Date" required />
          </div>
        </div>
        <div class="gender-box">
          <h3>Gender</h3>
          <div class="gender-option">
            <div class="gender">
              <input type="radio" id="check-male" name="gender" checked />
              <label for="check-male">Male</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-female" name="gender" />
              <label for="check-female">Female</label>
            </div>
            <div class="gender">
              <input type="radio" id="check-other" name="gender" />
              <label for="check-other">Prefer not to say</label>
            </div>
          </div>
        </div>
        <div class="input-box address">
          <label>Address</label>
          <input type="text" name="Address" placeholder="Enter street address" required />
          </div>
        <button>Submit</button>
        <div class="container login">
            <p>Already have an account?<a href="login.php">Log In</a></p>
        </div>
      </form>
    </section>
  </body>
</html>
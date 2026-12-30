<?php
    include('db.php'); // Include database connection file

    session_start(); // Start session
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = $_POST["Username"];
        $password = $_POST["Password"];
    
        // Query to fetch user from the database
        $sql = "SELECT * FROM form WHERE Username = ? LIMIT 1";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows == 1) {
             $user = $result->fetch_assoc();
    
            // Verify password
            if ($password == $user["Password"] && $username == $user["Username"]) {
                // Password is correct, create session and redirect to dashboard
                $_SESSION["ID"] = $user["ID"];
                $_SESSION["Username"] = $user["Username"];
                $_SESSION["Full_Name"] = $user["Full_Name"];
                header("Location: index1.php");
                exit();
            } else {
                // Password is incorrect
                echo '<script>     alert(" Invalid username or password.");    window.location.href = "http://localhost/Clothes%20website/userlog.php";  </script>';
            }
        } else {
            // User not found
            echo '<script>     alert(" Invalid username or password.");    window.location.href = "http://localhost/Clothes%20website/userlog.php";  </script>';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="mystyle.css">
    <link rel="html" href="Register.html"/>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>
    <div class="wrapper">
        <form method ="POST">  
            <h1>Login</h1>
            <div class="input-box">
                <input type="text" placeholder="Username" name="Username"
                required>
               
            </div>
            <div class="input-box">
                <input type="password" placeholder="Password" name="Password"
                required>
               
            </div>
            <div class="remember-forgot">
                <label><input type="checkbox"> Remember me</label>
                <a href="#">Forgot password?</a>

            </div>
            <button type="submit"class="btn">Login</button>
            <div class="register-link">
                <p>Dont have an account? <a href="Register.php">Register</a>
                </p>
                <a href="index1.php" class="btn">HOME</a>

            </div>
        </form>
    </div>
    
</body>
</html>

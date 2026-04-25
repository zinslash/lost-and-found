<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    
    $role = mysqli_real_escape_string($conn, $_POST['role']); 
    
    $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    
    $sql = "INSERT INTO users (username, email, password, role) 
            VALUES ('$username', '$email', '$hashed_password', '$role')";

    if (mysqli_query($conn, $sql)) {
        header("Location: login.php");
        exit();
    } else {
        echo "Registration Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration | Lost and Found</title>
    <link rel="stylesheet" href="register.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="registration-page"> 
    
    <div class="registration-container" style="display: flex; align-items: center; justify-content: center; min-height: 100vh;">
        
        <div class="registration-left">
            <img src="ulab.jpg" alt="Welcome Graphic" class="side-img">
        </div>

        <div class="registration-right">
            <h2>ULAB Lost and Found System</h2>
            <p class="subtitle">Welcome to Lost and Found System, please register to create an ID!</p>
            
            <form action="register.php" method="POST">
                
            <form action="register.php" method="POST">
    
    <div class="input-with-icon">
        <i class="fa fa-user"></i>
        <input type="text" name="username" placeholder="Full Name" required>
    </div>

    <div class="role-selection-group" style="margin-bottom: 20px;">
        <select name="role" id="role" required 
            style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; background-color: #fff; cursor: pointer;">
            <option value="" disabled selected>Select your role</option>
            <option value="User">Student / Regular User</option>
            <option value="Admin">System Administrator</option>
        </select>
    </div>

    <div class="input-with-icon">
        <i class="fa fa-envelope"></i>
        <input type="email" name="email" placeholder="Enter your email" required>
    </div>

    <div class="input-with-icon">
        <i class="fa fa-lock"></i>
        <input type="password" name="password" placeholder="Password" required>
    </div>

    <button type="submit" class="btn-green-signup">Sign Up</button>
</form>

            <div class="bottom-links">
                <p> <a href="login.php">Login</a></p>
                <p><a href="user.php">Back to Home!!</a></p>
            </div>
        </div>
    </div>

</body>
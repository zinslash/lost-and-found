<?php
session_start();
include 'config.php'; 

$error = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

   
    if ($user && password_verify($password, $user['password'])) {
        
       
        $_SESSION['user_id'] = $user['user_id']; 
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; 

        
        if (strtolower($_SESSION['role']) === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: user.php");
        }
        exit(); 
    } else {
       
        $error = "Invalid Email or Password!";
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | ULAB Lost & Found</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="login.css">
</head>
<body class="bg-gray">

    



<body class="bg-gray">

    <div class="main-card">
        <div class="side-form">
            <div class="logo-box">ULAB Lost and Found</div>
            


            <h1>Welcome Back</h1>
            <p class="subtitle">Log in to access your account!</p>

            <form method="POST" action="login.php">
                <div class="input-wrap">
                    <label>ULAB Email</label>
                    <input type="email" name="email" placeholder="student.name@ulab.edu.bd" required>
                </div>

                <div class="input-wrap">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="*************" required>
                </div>

                <button type="submit" class="btn-submit">Login</button>
            </form>

            <div class="bottom-nav">
                <p><a href="register.php">Sign up</a></p>
              
            </div>
        </div>

        <div class="side-visual">
            <img src="student.jpg" alt="ULAB Visual" class="login-img">
            </div>
    </div>

</body>

</body>
</html>
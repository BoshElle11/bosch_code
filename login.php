<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // For production, use password_verify() with hashed passwords
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['username'] = $row['username'];
        header("Location: trainingWEB.php");
        exit();
    } else {
        $error = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | HyperCore</title>
    <style>
    body {
        background-color: #0b0c10; /* Very dark background */
        color: #ffffff;
        font-family: 'Inter', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .login-container {
        background-color: #121212; /* Slightly lighter dark for the box */
        padding: 40px;
        border-radius: 12px;
        width: 360px;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7);
        text-align: center;
    }

    h2 {
        color: #00ffcc; /* Neon Cyan accent */
        font-size: 28px;
        margin-bottom: 30px;
    }

    input {
        width: 100%;
        padding: 14px;
        margin-bottom: 15px;
        background: #1f1f1f;
        border: 1px solid #333;
        border-radius: 6px;
        color: white;
        box-sizing: border-box;
    }

    .btn-main {
        width: 100%;
        padding: 14px;
        background: #00ffcc;
        color: #000;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
        font-size: 16px;
        transition: 0.3s;
    }

    .btn-main:hover {
        background: #00cca3;
    }

    .divider {
        margin: 20px 0;
        color: #555;
        font-size: 14px;
    }

    /* Social Button Colors from reference image */
    .social-btn {
        width: 100%;
        padding: 12px;
        margin-bottom: 10px;
        border: none;
        border-radius: 6px;
        color: white;
        font-weight: 500;
        cursor: pointer;
    }

    .google { background-color: #ea4335; }
    .facebook { background-color: #1877f2; }
    .instagram { 
        background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); 
    }

    .footer-text {
        margin-top: 20px;
        font-size: 13px;
        color: #888;
    }

    .footer-text a {
        color: #00ffcc;
        text-decoration: none;
    }
</style>
</head>
<body>

<div class="login-container">
    <h2>Login</h2>
    
    <form method="POST" action="login_process.php">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" class="btn-main">Log In</button>
    </form>

    <div class="divider">or</div>

    <button class="social-btn google">Continue with Google</button>
    <button class="social-btn facebook">Continue with Facebook</button>
    <button class="social-btn instagram">Continue with Instagram</button>

    <div class="footer-text">
        Don't have an account? <a href="register.php">Register now!</a><br><br>
        <a href="#">Forgot Password?</a>
    </div>
</div>
</body>
</html>
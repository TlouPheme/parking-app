<?php
session_start();

if(isset($_SESSION['user_id'])) 
{
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome to My App</h1>
    <nav>
        <a href="login.php">Login</a> | 
        <a href="register.php">Register</a>
    </nav>
</body>
</html>
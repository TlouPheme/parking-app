<?php
session_start();
require_once 'config.php';

if(!isset($_SESSION['user_id'])) 
{
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'] ?? 'User';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
    <p>You are now logged in.</p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>
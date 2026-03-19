<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$dbname = 'parkingapp_db'; 
$username = 'root'; 
$password = '';      

try 
{
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    $pdo->exec("USE `$dbname`");
    
    $sql = "CREATE TABLE IF NOT EXISTS users 
    (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
} 
catch(PDOException $e) 
{
    die("Database Error: " . $e->getMessage() . "<br>
         Host: $host<br>
         Username: $username<br>
         Password: " . (empty($password) ? '[empty]' : '[set]'));
}
?>
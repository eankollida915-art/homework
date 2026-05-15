<?php
$host = 'localhost';
$port = '3306';
$dbname = 'mydb';
$user = 'fred';
$password = 'zap';
$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
$pdo = new PDO($dsn, $user, $password);
// See the "errors" folder for details...
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo "Connected successfully";
// $pdo = null; // close the connection
?>
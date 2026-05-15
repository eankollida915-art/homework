<?php
// Your PHP code for handling login logic goes here
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Here you would typically check the username and password against a database
    $username = $_POST['username'];
    $password = $_POST['password'];

    // For demonstration purposes, we'll just check if the username and password are "admin"
    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['user_id'] = 1; // Set a session variable to indicate the user is logged in
        header('Location: index.php'); // Redirect to the index page
        exit();
    } else {
        echo "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head><body>
    <h2>Login</h2>  
    <form method="POST" action="login.php">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>

<?php
session_start();
include('Classes/Database.php');

// Establish database connection
$con = Database::connectDB();

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL statement to insert new user
    $stmt = $con->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
    $stmt->bindValue(':username', $username);
    $stmt->bindValue(':password', $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['success'] = 'Registration successful! You can now log in.';
        header('Location: login.php');
        exit();
    } else {
        $_SESSION['error'] = 'Registration failed, please try again.';
    }
}
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/login.css">
        <title>Register</title>
        </head>
<body>
    <section class="container">
        <div class="navbar">    
            <img src="img/logo.png" class="logo" alt="Logo">
            <nav>
                <ul>
                    <li><a href="#">Job Application Tracker</a></li>
                    <li><a href="#">Resume Builder</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Employers</a></li>
                    <li><a href="#">More</a></li>
                </ul>
            </nav>
        </div>
        <div class="content">
            <div class="leftside">
                <h2>Job Application Tracker</h2>
                <p>Keep track of all your job applications in one place. Organize, manage, and stay updated on your job search process with ease.</p>
            </div>
            <div class="rightside loginForm">
            <div class="form login">
                    <center><h2>Register</h2></center>
                    <form method="post" action="register.php">
                        <div class="f-row relative">
                            <label for="username">Username:</label>
                            <input type="text" id="username" name="username" placeholder="Enter username" required/>
                        </div>
                        <div class="f-row relative">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" placeholder="Enter password" required/>
                        </div>
                        <button type="submit" name="register">Register</button>
                    </form>
                </div>
                <div class="additional-options">
                <a href="login.php" class="forgot-password">Log In</a>
            </div>
        </div>
    </body>
    </html>

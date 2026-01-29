<?php
session_start();
include('Classes/Database.php');

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Establish database connection
    $con = Database::connectDB();

    // Prepare SQL statement to retrieve user information
    $stmt = $con->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->bindValue(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if user exists and password matches
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;
        header('Location: index.php');
        exit();
    } else {
        $_SESSION['error'] = 'Incorrect username or password. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
    <title>Login Page</title>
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
                    <center><h2>Log In</h2></center>
                    <form method="post" action="login.php">
                        <div class="f-row relative">
                            <label for="username">Username:</label>
                            <div class="icon email"></div>
                            <input type="text" id="username" name="username" placeholder="Enter username" required/>
                        </div>
                        <div class="f-row relative">
                            <label for="password">Password:</label>
                            <div class="icon lock"></div>
                            <input type="password" id="password" name="password" placeholder="Enter password" required/>
                        </div>
                        <button type="submit" name="login">LOG IN</button>
                    </form>
                    <?php
                    if (isset($_SESSION['error'])) {
                        echo '<p style="color:red;">' . $_SESSION['error'] . '</p>';
                        unset($_SESSION['error']);
                    }
                    ?>
                    <div class="additional-options">
                        <a href="register.php" class="forgot-password">Register</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>

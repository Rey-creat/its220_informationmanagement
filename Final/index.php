<?php
session_start();

// Redirect to login page if not logged in
if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <title>Dashboard</title>
</head>
<body>
    <div class="container">
        <main>
            <div class="menu-buttons">
                <button onclick="location.href = '';">DASHBOARD</button>
                <button onclick="location.href = 'companies.php';">COMPANIES</button>
                <button onclick="location.href = 'jobs.php';">JOBS</button>
                <button onclick="location.href = 'resume.php';">RESUME</button>
                <button onclick="location.href = 'application.php';">APPLICATION</button>
            </div>
            <div class="logout-button">
                <form method="post" action="logout.php">
                    <button type="submit" class="logout">LOGOUT</button>
                </form>
            </div>
        </main>
        <div class="content">
            <div class="welcome">
                <center><h1>Welcome <?php echo $_SESSION['username']; ?>!</h1></center>
                <p>Check out your top matches and saved Jobs & save Companies down below!</p>
                <p>Your Referrals: 0</p>
            </div>
            <div class="steps">
                <center><h2>Get started</h2></center>
                <center><p>Complete a few steps to land your next Job and Companies.</p></center>
                <ul>
                    <li>0/6 Complete your profile</li>
                    <li>Add more details to qualify for more jobs and companies.</li>
                    <li>View your first match</li>
                    <li>Simplify automatically generates job and companies matches personalized to you.</li>
                    <li>Apply for your first job and companies</li>
                    <li>Apply for your first job and companies on Simplify with a few clicks.</li>
                    <li>Explore job lists and companies list</li>
                    <li>Browse a curated job list and companies that matches your interests.</li>
                    <li>Update job application status</li>
                    <li>Easily keep your applications up to date.</li>
                    <li>Take match quiz</li>
                    <li>Fill out our short (< 5 min) preferences quiz to get personalized job matches and companies!</li>
                </ul>
            </div>
            <div class="saved-jobs">
                <h2>Saved Jobs & Companies</h2>
                <p>Browse the jobs and companies and list pages to find and save new exciting roles!</p>
                <button class="view" onclick="location.href = 'view_company.php';">View Company</button>
                <button class="view" onclick="location.href = 'view_job.php';">View Job</button>
            </div>
        </div>
    </div>
</body>
</html>

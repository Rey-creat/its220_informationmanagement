<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/list.css">
    <style>
        .not-hiring {
            background-color: #ffcccc; /* Light red background */
            padding: 10px;
            border: 1px solid #ff6666; /* Darker red border */
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .no-vacancies {
            background-color: #f0f0f0; /* Light grey background */
            padding: 10px;
            border: 1px solid #cccccc; /* Light grey border */
            border-radius: 5px;
            margin-bottom: 10px;
        }
    </style>
    <title>Job List</title>
</head>
<body>
    <a href="index.php" class="logout">BACK</a>
    <div class="container">
        <main>
            <div class="content">
                <div class="welcome"> 
                    <p>Check out your top matches and saved jobs down below!</p>
                    <p>Your Referrals: 0</p>
                </div>
                <div class="steps">
                    <h2>Get started</h2>
                    <p>Complete a few steps to land your next job.</p>
                </div>
                <div class="saved-jobs">
                    <h2>Saved Jobs</h2>
                    <p>Browse the jobs and job list pages to find and save new exciting roles!</p>
                </div>
                <center><h2>2k Job List</h2></center>
                <div class="job-listings">
                    <div class="job">
                        <img src="img/game1.png" alt="Game Developer">
                        <h3>Game Developer</h3>
                        <button onclick="location.href = 'jobs.php';">Apply For</button>
                    </div>
                    <div class="job">
                        <img src="img/game2.png" alt="Game Designer">
                        <h3>Game Designer</h3>
                        <button onclick="location.href = 'jobs.php';">Apply For</button>
                    </div>
                    <div class="job">
                        <img src="img/game3.png" alt="Marketing">
                        <h3>Marketing</h3>
                        <button onclick="location.href = 'jobs.php';">Apply For</button>
                    </div>
                    <div class="job">
                        <img src="img/1.png" alt="Software Engineer">
                        <h3>Software Engineer</h3>
                        <button onclick="location.href = 'jobs.php';">Apply For</button>
                    </div>
                    <div class="job">
                        <img src="img/2.png" alt="Data Scientist">
                        <h3>Data Scientist</h3>
                        <button onclick="location.href = 'jobs.php';">Apply For</button>
                    </div>
                </div>
                <!-- New section -->
                <div class="more-info">
                    <h2>3Box Labs</h2>
                    <div class="more-info-box">
                        <p class="not-hiring">"Currently not hiring"</p>
                    </div>
                    <div class="more-info-box">
                        <h2>Abarca Health</h2>
                        <p class="no-vacancies">"No Vacancies"</p>
                    </div>
                    <div class="more-info-box">
                        <h2>Abelson Taylor</h2>
                        <p class="no-vacancies">"No Vacancies"</p>
                    </div>
                    <div class="more-info-box">
                        <h2>Abnormal Security</h2>
                        <p class="no-vacancies">"No Vacancies"</p>
                    </div>
                    <div class="more-info-box">
                        <h2>Addi</h2>
                        <p class="not-hiring">"Currently not hiring"</p>
                    </div>
                    <div class="more-info-box">
                        <h2>Aeva</h2>
                        <p class="no-vacancies">"No Vacancies"</p>
                    </div>
                    <div class="more-info-box">
                        <h2>Age of Learning</h2>
                        <p class="not-hiring">"Currently not hiring"</p>
                    </div>
                    <div class="more-info-box">
                        <h2>Aifleet</h2>
                        <p class="not-hiring">"Currently not hiring"</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

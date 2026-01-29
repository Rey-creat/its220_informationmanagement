<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['loggedin'])) {
    // Redirect to the login page
    header('Location: login.php');
    exit();
}

// Include header after session check
include('partial/header.php');
include('Classes/Resume.php');

// Your remaining code...
try {
    $sql = "CREATE TABLE IF NOT EXISTS `resume` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(255) NOT NULL,
        `address` VARCHAR(255),
        `city` VARCHAR(255),
        `zip` VARCHAR(20),
        `phone` VARCHAR(20),
        `email` VARCHAR(255),   
        `education` TEXT,
        `experience` TEXT,
        `skills` TEXT,
        `projects` TEXT,
        `awards` TEXT
    )";

    $con->exec($sql);
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}

$resume = new Resume($con);

if(isset($_POST['add_resume'])){
    $resume->addResume($_POST);
}
?>
<div class="top-buttons">
    <button class="back-button" onclick="history.back();">Back</button>
</div>

<center><h1>Resumes</h1></center>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/resume.css">
<form method="post">
    <label for="name"> Full Name:</label><br>
    <input type="text" id="name" name="name" required><br>

    <label for="address">Address:</label><br>
    <input type="text" id="address" name="address"><br>

    <label for="city">City:</label><br>
    <input type="text" id="city" name="city"><br>

    <label for="zip">ZIP Code:</label><br>
    <input type="text" id="zip" name="zip"><br>

    <label for="phone">Phone Number:</label><br>
    <input type="text" id="phone" name="phone"><br>

    <label for="email">Email Address:</label><br>
    <input type="text" id="email" name="email"><br>

    <label for="education">Education:</label><br>
    <textarea id="education" name="education"></textarea><br>

    <label for="experience">Work Experience:</label><br>
    <textarea id="experience" name="experience"></textarea><br>

    <label for="skills">Skills:</label><br>
    <textarea id="skills" name="skills"></textarea><br>

    <label for="projects">Projects:</label><br>
    <textarea id="projects" name="projects"></textarea><br>

    <label for="awards">Awards:</label><br>
    <textarea id="awards" name="awards"></textarea><br>

    <button type="submit" name="add_resume">Submit</button>  
</form>

<h3>View Resumes</h3>
<table border="2">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Address</th>
        <th>City</th>
        <th>ZIP Code</th>
        <th>Phone Number</th>
        <th>Email Address</th>
        <th>Education</th>
        <th>Work Experience</th>
        <th>Skills</th>
        <th>Projects</th>
        <th>Awards</th>
        <th>Action</th>
    </tr>
    <?php
    // Display resumes
    $resumes = $resume->displayResumes();
    foreach($resumes as $res) { ?>
        <tr>
            <td><?php echo $res['id']; ?></td>
            <td><?php echo $res['name']; ?></td>
            <td><?php echo $res['address']; ?></td>
            <td><?php echo $res['city']; ?></td>
            <td><?php echo $res['zip']; ?></td>
            <td><?php echo $res['phone']; ?></td>
            <td><?php echo $res['email']; ?></td>
            <td><?php echo $res['education']; ?></td>
            <td><?php echo $res['experience']; ?></td>
            <td><?php echo $res['skills']; ?></td>
            <td><?php echo $res['projects']; ?></td>
            <td><?php echo $res['awards']; ?></td>
            <td>
            <div class="action-buttons">
                <!-- Update button -->
                <form action="update_resume.php" method="post"style="display: inline;"onsubmit="return confirm('Are you sure you want to update this application?');">
                    <input type="hidden" name="id" value="<?php echo $res['id']; ?>">
                    <button type="submit" name="update">Update</button>
                </form> 
                <!-- Delete button -->
                <form action="delete_resume.php" method="post"style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this resume?');">
                    <input type="hidden" name="id" value="<?php echo $res['id']; ?>">
                    <button type="submit" name="delete">Delete</button>
                </form>
    </div>
            </td>
        </tr>
    <?php } ?>
</table>
<?php include('partial/footer.php'); ?>
</body>
</html>

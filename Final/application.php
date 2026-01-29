<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['loggedin'])) {
    // Redirect to the login page
    header('Location: login.php');
    exit();
}

// Include necessary files
include('partial/header.php');
include('Classes/Application.php');

// Define your database connection here
try {
    // Assuming $con is your PDO database connection object
    $sql = "CREATE TABLE IF NOT EXISTS `applications` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `job_id` INT NOT NULL,
        `resume_id` INT NOT NULL,
        `salary_expectation` INT NOT NULL,
        `additional_notes` VARCHAR(100) NOT NULL,
        FOREIGN KEY (`job_id`) REFERENCES `jobs` (`id`),
        FOREIGN KEY (`resume_id`) REFERENCES `resume` (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";

    // Execute SQL query to create table if it doesn't exist
    $con->exec($sql);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    die(); // Terminate script execution on database connection error
}

// Instantiate Application object
$applicationObj = new Application($con);

// Handle form submission for adding application
if (isset($_POST['add'])) {
    $success = $applicationObj->addApplication($_POST);
    if ($success) {
        // Redirect to prevent form resubmission on page refresh
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    } else {
        echo "<script>alert('Failed to add application.');</script>";
    }
}

?>

<!-- HTML Starts Here -->
<div class="top-buttons">
    <button class="back-button" onclick="history.back();">Back</button>
</div>

<center><h1>Application Form</h1></center> 
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/application.css">

<form method="post">
    <label for="job_id">Job ID:</label><br>
    <input type="text" id="job_id" name="job_id" required><br>

    <label for="resume_id">Resume ID:</label><br>
    <input type="text" id="resume_id" name="resume_id" required><br>

    <label for="salary_expectation">Salary Expectation:</label><br>
    <input type="text" id="salary_expectation" name="salary_expectation" required><br>

    <label for="additional_notes">Additional Notes:</label><br>
    <textarea id="additional_notes" name="additional_notes"></textarea><br>

    <button type="submit" name="add">Submit</button>
</form>

<h3>View Job Applications</h3>
<table border="2">
    <tr>
        <th>ID</th>
        <th>Job ID</th>
        <th>Resume ID</th>
        <th>Salary Expectation</th>
        <th>Additional Notes</th>
        <th>Action</th>
    </tr>
    <?php
    // Display job applications
    $applications = $applicationObj->getAllApplications();
    foreach($applications as $app) { ?>
        <tr>
            <td><?php echo $app['id']; ?></td>
            <td><?php echo $app['job_id']; ?></td>
            <td><?php echo $app['resume_id']; ?></td>
            <td><?php echo $app['salary_expectation']; ?></td>
            <td><?php echo $app['additional_notes']; ?></td>
            <td>
                <!-- Update button -->
                <form action="update.php" method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to update this application?');">
                    <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                    <button type="submit" name="update">Update</button>
                </form> 
                <!-- Delete button with confirmation -->
                <form action="delete.php" method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this application?');">
                    <input type="hidden" name="id" value="<?php echo $app['id']; ?>">
                    <button type="submit" name="delete">Delete</button>
                </form>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include('partial/footer.php'); ?>
</body>
</html>

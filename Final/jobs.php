<?php
session_start();

// Check if the user is not logged in
if (!isset($_SESSION['loggedin'])) {
    // Redirect to the login page
    header('Location: login.php');
    exit();
}

include('partial/header.php');
include('Classes/Jobs.php'); // Include your Job class file

try {
    // Create the jobs table if it doesn't exist
    $sql = "CREATE TABLE IF NOT EXISTS `job` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `company_id` INT NOT NULL,
        `job_title` VARCHAR(255) NOT NULL,
        `job_description` TEXT NOT NULL,
        `application_date` DATE NOT NULL,
        `application_status` ENUM('Pending', 'In Progress', 'Completed') NOT NULL,
        KEY `company_id` (`company_id`),
        CONSTRAINT `jobs_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `companies` (`id`)
    )";
    $con->exec($sql);
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}

$job = new Job($con);

if(isset($_POST['add_job'])){
    $job->addJob($_POST);
}
?>

<div class="top-buttons">
    <button class="back-button" onclick="history.back();">Back</button>
</div>

<center><h1>Job Form</h1></center>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/jobs.css">

<form method="post">
    <label for="company_id">Company ID:</label><br>
    <input type="number" id="company_id" name="company_id" required><br><br>

    <label for="job_title">Job Title:</label><br>
    <input type="text" id="job_title" name="job_title" required><br><br>

    <label for="job_description">Job Description:</label><br>
    <textarea id="job_description" name="job_description" rows="4" required></textarea><br><br>

    <label for="application_date">Application Date:</label><br>
    <input type="date" id="application_date" name="application_date" required><br><br>

    <label for="application_status">Application Status:</label><br>
    <select id="application_status" name="application_status" class="custom-select" required>
        <option value="Pending">Pending</option>
        <option value="In Progress">In Progress</option>
        <option value="Completed">Completed</option>
    </select><br><br>

    <button type="submit" name="add_job">Submit</button>
</form>

<!-- View Jobs -->
<h3>View Jobs</h3>
<table border="2">
    <tr>
        <th>ID</th>
        <th>Company ID</th>
        <th>Job Title</th>
        <th>Job Description</th>
        <th>Application Date</th>
        <th>Application Status</th>
        <th>Action</th>
    </tr>
    <?php
    // Display jobs
    $jobs = $job->displayJobs();
    foreach($jobs as $job){ ?>
        <tr>
            <td><?php echo $job['id']; ?></td>
            <td><?php echo $job['company_id']; ?></td>
            <td><?php echo $job['job_title']; ?></td>
            <td><?php echo $job['job_description']; ?></td>
            <td><?php echo $job['application_date']; ?></td>
            <td><?php echo $job['application_status']; ?></td>
            <td>
                <div class="action-buttons">
                    <!-- Update button -->
                    <form action="update_job.php" method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to update this job?');">
                        <input type="hidden" name="id" value="<?php echo $job['id']; ?>">
                        <button type="submit" name="update">Update</button>
                    </form>
                    <!-- Delete button -->
                    <form action="delete_job.php" method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this job?');">
                        <input type="hidden" name="id" value="<?php echo $job['id']; ?>">
                        <button type="submit" name="delete">Delete</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include('partial/footer.php'); ?>

<?php
include('partial/header.php');
include('Classes/Application.php');

// Assuming $con is your database connection object
$applicationObj = new Application($con);

if (isset($_POST['update'])) {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $application = $applicationObj->getApplicationById($id); // Fetch application details

        if ($application) { // If application exists
            // Display update form with pre-filled values
            echo '<center><h1>Update Job Application</h1></center>';
            echo '<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">';
            echo '<link rel="stylesheet" href="css/application.css">';

            echo '<form method="post">';
            echo '<input type="hidden" name="id" value="' . $id . '">';

            echo '<label for="job_id">Job ID:</label><br>';
            echo '<input type="text" id="job_id" name="job_id" value="' . $application['job_id'] . '" required><br>';

            echo '<label for="resume_id">Resume ID:</label><br>';
            echo '<input type="text" id="resume_id" name="resume_id" value="' . $application['resume_id'] . '" required><br>';

            echo '<label for="salary_expectation">Salary Expectation:</label><br>';
            echo '<input type="text" id="salary_expectation" name="salary_expectation" value="' . $application['salary_expectation'] . '" required><br>';

            echo '<label for="additional_notes">Additional Notes:</label><br>';
            echo '<textarea id="additional_notes" name="additional_notes">' . $application['additional_notes'] . '</textarea><br>';

            echo '<button type="submit" name="update_application">Update Job Application</button>';
            echo '</form>';
        } else {
            echo 'Application not found.';
        }
    } else {
        echo 'ID is not set.';
    }
} elseif (isset($_POST['update_application'])) { // If form submitted for update
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $job_id = $_POST['job_id'];
        $resume_id = $_POST['resume_id'];
        $salary_expectation = $_POST['salary_expectation'];
        $additional_notes = $_POST['additional_notes'];

        // Update application
        $applicationObj->updateApplication($id, $job_id, $resume_id, $salary_expectation, $additional_notes);
        echo 'Job application updated successfully.';

        // Redirect back to application.php after update
        header('Location: application.php');
        exit();
    } else {
        echo 'ID is not set.';
    }
}

// Back button in top-left corner
echo '<button onclick="window.history.back();" class="back-button" style="position: absolute; top: 1px; left: 1px;">Back</button>';

include('partial/footer.php');
?>

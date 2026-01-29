<?php
include('partial/header.php');
include('Classes/Jobs.php');

$job = new Job($con);

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $job_data = $job->viewJob($id);

    if ($job_data) {
        // Display update form with pre-filled values
        echo '<center><h1>Update Job</h1></center>';
        echo '<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">';
        echo '<link rel="stylesheet" href="css/jobs.css">';
        echo '<h2>Update Job Information</h2>';
        echo '<form method="post">';
        echo '<input type="hidden" name="id" value="' . $id . '">';
        echo '<label for="company_id">Company ID:</label><br>';
        echo '<input type="number" id="company_id" name="company_id" value="' . $job_data['company_id'] . '" required><br>';
        echo '<label for="job_title">Job Title:</label><br>';
        echo '<input type="text" id="job_title" name="job_title" value="' . $job_data['job_title'] . '" required><br>';
        echo '<label for="job_description">Job Description:</label><br>';
        echo '<textarea id="job_description" name="job_description" required>' . $job_data['job_description'] . '</textarea><br>';
        echo '<label for="application_date">Application Date:</label><br>';
        echo '<input type="date" id="application_date" name="application_date" value="' . $job_data['application_date'] . '" required><br>';
        echo '<label for="application_status">Application Status:</label><br>';
        echo '<select id="application_status" name="application_status" required>';
        echo '<option value="Pending" ' . ($job_data['application_status'] == 'Pending' ? 'selected' : '') . '>Pending</option>';
        echo '<option value="In Progress" ' . ($job_data['application_status'] == 'In Progress' ? 'selected' : '') . '>In Progress</option>';
        echo '<option value="Completed" ' . ($job_data['application_status'] == 'Completed' ? 'selected' : '') . '>Completed</option>';
        echo '</select><br><br>';
        echo '<button type="submit" name="update_job">Update Job</button>';
        echo '</form>';
    } else {
        echo 'Job not found.';
    }
} elseif (isset($_POST['update_job'])) {
    $id = $_POST['id'];
    $company_id = $_POST['company_id'];
    $job_title = $_POST['job_title'];
    $job_description = $_POST['job_description'];
    $application_date = $_POST['application_date'];
    $application_status = $_POST['application_status'];

    // Update job
    $job->updateJob($id, $company_id, $job_title, $job_description, $application_date, $application_status);
    echo 'Job updated successfully.';

    // Redirect back to jobs.php after update
    header('Location: jobs.php');
    exit();
}
echo '<button onclick="window.history.back();" class="back-button" style="position: absolute; top: 1px; left: 1px;">Back</button>';
include('partial/footer.php');
?>

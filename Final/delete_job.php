<?php
include('partial/header.php');
include('Classes/Jobs.php');

// Assuming $con is defined somewhere above this snippet
$job = new Job($con);

if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    // Delete job
    $job->deleteJob($id);
    echo 'Job deleted successfully.';

    // Redirect back to jobs.php after deletion
    header('Location: jobs.php');
    exit();
}

include('partial/footer.php');
?>

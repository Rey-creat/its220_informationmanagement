<?php
include('partial/header.php');
include('Classes/Resume.php');

// Assuming $con is defined somewhere above this snippet
$resume = new Resume($con);

if (isset($_POST['delete'])) {
    $id = $_POST['id'];

    // Delete resume
    $resume->deleteResume($id);
    echo 'Resume deleted successfully.';

    // Redirect back to resumes.php after deletion  
    header('Location: resume.php');
    exit();
}
?>

<!-- Your HTML form and table generation code here -->

<script>
function showConfirm(button) {
    var formId = button.parentNode.id; // Get the form ID from the button's parent
    if (confirm("Are you sure you want to delete this resume?")) {
        document.getElementById(formId).submit(); // Submit the form with the matching ID
    }
}
</script>

<!-- Include footer.php -->
<?php include('partial/footer.php');?>
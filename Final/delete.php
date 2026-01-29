<?php
include('partial/header.php'); 
include('Classes/Application.php');

// Define your database connection here
// Example: $con = new PDO('mysql:host=localhost;dbname=your_database', 'username', 'password');

$profile = new Application($con);

if (isset($_POST['delete']) && isset($_POST['id'])) {
    $id = $_POST['id'];
    // Call the deleteApplication function from the Profile class
    $profile->deleteApplication($id);
    // Redirect back to application.php after deletion
    header('Location: application.php');
    exit();
}

include('partial/footer.php'); 
?>
